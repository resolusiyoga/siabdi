<?php

namespace App\Controllers\Api;

use App\Libraries\ReaderNfc;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\School;
use Psr\Log\LoggerInterface;

/**
 * API untuk reader kartu NFC Si-ABDI (ESP32).
 *
 * Autentikasi lewat header X-API-KEY yang harus sama dengan READER_API_KEY
 * di .env (bukan login sesi), sehingga route api/reader/* dikecualikan dari
 * filter login global di Config\Filters. Jika READER_API_KEY kosong, API
 * nonaktif (503).
 *
 * Format sengaja teks polos agar ringan diproses ESP32:
 *   GET  api/reader/siswa  -> "#SISWA <n>\n" lalu "UID|Nama\n" per siswa
 *   POST api/reader/absen  -> body "UID,epoch_utc[,mode]\n" per tap,
 *                             balasan "OK <jumlah_baris_diproses>"
 *   POST api/reader/status -> body "kunci=nilai\n" (heartbeat), balasan
 *                             "OK\ninterval=<detik>\nmetode=<http|mqtt>\nkeepalive=<detik>\n"
 *                             (pengaturan reader dari menu Reader NFC)
 * Header X-DEVICE berisi nama reader (mis. READER-01).
 */
class Reader extends Controller
{
    private ?object $generalSettings = null;

    /**
     * Sengaja tidak mewarisi BaseController: BaseController membuka sesi,
     * sehingga tiap panggilan reader (tiap beberapa detik) membuat satu berkas
     * sesi baru di server.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->generalSettings = (new School())::$generalSettings;
    }

    /** Batas baris per permintaan (firmware mengirim 200 per batch) */
    private const MAKS_BARIS = 500;

    private function teks(string $isi, int $kode = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($kode)
            ->setContentType('text/plain', 'utf-8')
            ->setBody($isi);
    }

    private function cekKunci(): ?ResponseInterface
    {
        $kunci = (string) env('READER_API_KEY', '');
        $diberikan = $this->request->getHeaderLine('X-API-KEY');

        if ($kunci === '') {
            return $this->teks('READER API NONAKTIF', 503);
        }
        if (!hash_equals($kunci, $diberikan)) {
            return $this->teks('UNAUTHORIZED', 401);
        }
        return null;
    }

    private function perangkat(): string
    {
        $nama = preg_replace('/[^A-Za-z0-9_\-]/', '', $this->request->getHeaderLine('X-DEVICE'));
        return substr($nama ?: 'READER', 0, 30);
    }

    public function siswa()
    {
        if ($tolak = $this->cekKunci()) return $tolak;
        ReaderNfc::catatReader($this->perangkat());

        $rows = db_connect()->table('tb_siswa')
            ->select('uid_kartu, nama_siswa')
            ->where('uid_kartu IS NOT NULL')
            ->where('uid_kartu !=', '')
            ->orderBy('nama_siswa')
            ->get()->getResultArray();

        $isi = '#SISWA ' . count($rows) . "\n";
        foreach ($rows as $r) {
            $isi .= $r['uid_kartu'] . '|' . str_replace(['|', "\r", "\n"], ' ', $r['nama_siswa']) . "\n";
        }

        return $this->teks($isi);
    }

    public function absen()
    {
        if ($tolak = $this->cekKunci()) return $tolak;

        $baris = preg_split('/\r?\n/', trim((string) $this->request->getBody()));
        if (count($baris) > self::MAKS_BARIS) {
            return $this->teks('TERLALU BANYAK DATA', 413);
        }

        $reader = new ReaderNfc($this->generalSettings);
        $perangkat = $this->perangkat();
        ReaderNfc::catatReader($perangkat);
        $diproses = 0;
        $hasilTap = [];   // dikirim balik ke reader: hasil tiap tap (firmware V1.24+ menampilkannya di OLED)
        $namaSiswa = [];  // cache id_siswa -> nama

        try {
            foreach ($baris as $l) {
                $kolom = explode(',', trim($l));
                $uid = ReaderNfc::normalisasiUid($kolom[0] ?? '');
                if (!ReaderNfc::uidValid($uid)) continue; // baris rusak dilewati

                $epoch = (int) ($kolom[1] ?? 0);
                $mode = strtolower(trim($kolom[2] ?? 'otomatis'));
                if (!in_array($mode, ReaderNfc::MODE, true)) $mode = 'otomatis';

                $hasil = $reader->terimaTap($uid, $epoch, $mode, $perangkat);
                $diproses++;

                $idSiswa = $reader->tapTerakhir['id_siswa'];
                if ($idSiswa && !isset($namaSiswa[$idSiswa])) {
                    $row = db_connect()->table('tb_siswa')->select('nama_siswa')->where('id_siswa', $idSiswa)->get()->getRowArray();
                    $namaSiswa[$idSiswa] = $row['nama_siswa'] ?? '';
                }
                // epoch dikembalikan apa adanya agar reader bisa mencocokkan dengan tap miliknya
                $hasilTap[] = 'H ' . $uid . '|' . $epoch . '|' . $hasil . '|' . ($reader->tapTerakhir['jenis'] ?? '') . '|'
                    . str_replace(['|', "\r", "\n"], ' ', $idSiswa ? $namaSiswa[$idSiswa] : '');
            }
        } catch (\Throwable $e) {
            // Reader akan mengirim ulang batch ini; baris yang sudah tercatat
            // tidak dobel karena kunci unik (uid, waktu) di tb_nfc_log.
            log_message('error', 'Reader NFC: ' . $e->getMessage());
            return $this->teks('ERROR', 500);
        }

        // Baris pertama tetap "OK n" (firmware lama hanya membaca baris ini)
        return $this->teks("OK $diproses" . ($hasilTap ? "\n" . implode("\n", $hasilTap) : ''));
    }

    /**
     * Laporan kondisi reader (heartbeat tiap beberapa detik).
     * Body teks "kunci=nilai" per baris: versi, mode, ip, rssi, antrian,
     * flash, siswa, pn532, jam_valid, uptime, rtc, sumber_jam, rtc_epoch
     * (jam RTC, epoch UTC), interval, metode, mqtt. Kunci lain diabaikan.
     */
    public function status()
    {
        if ($tolak = $this->cekKunci()) return $tolak;

        $angka = ['rssi', 'antrian', 'flash', 'siswa', 'pn532', 'jam_valid', 'uptime'];
        $teks  = ['versi' => 10, 'mode' => 10, 'ip' => 45, 'rtc' => 10, 'sumber_jam' => 6, 'metode' => 4];
        $laporan = [];
        $rtcEpoch = 0;

        foreach (preg_split('/\r?\n/', trim((string) $this->request->getBody())) as $baris) {
            [$k, $v] = array_pad(explode('=', $baris, 2), 2, '');
            $k = strtolower(trim($k));
            $v = trim($v);
            if ($k === 'rtc_epoch') {
                $rtcEpoch = (int) $v;
            } elseif ($k === 'interval') {
                $laporan['interval_status'] = max(0, min(300, (int) $v));
            } elseif ($k === 'mqtt') {
                $laporan['mqtt_ok'] = (int) $v === 1 ? 1 : 0;
            } elseif (in_array($k, $angka, true)) {
                $laporan[$k] = (int) $v;
            } elseif (isset($teks[$k])) {
                $laporan[$k] = substr(preg_replace('/[^A-Za-z0-9.:_\-]/', '', $v), 0, $teks[$k]);
            }
        }
        if (isset($laporan['flash'])) $laporan['flash'] = max(0, min(100, $laporan['flash']));

        if (!empty($laporan)) {
            // selalu ditulis, agar info lama tidak tertinggal bila firmware tidak mengirimnya
            $laporan += ['rtc' => '', 'sumber_jam' => '', 'interval_status' => 0, 'metode' => '', 'mqtt_ok' => 0];
            $rtcSah = $rtcEpoch > 0 && $rtcEpoch < 4102444800; // sebelum tahun 2100
            $laporan['rtc_waktu'] = $rtcSah ? date('Y-m-d H:i:s', $rtcEpoch) : null;
            $laporan['rtc_selisih'] = $rtcSah ? max(-2147483647, min(2147483647, $rtcEpoch - time())) : null;
        }

        ReaderNfc::catatReader($this->perangkat(), $laporan);
        return $this->teks("OK\n"
            . 'interval=' . ReaderNfc::intervalStatus($this->generalSettings) . "\n"
            . 'metode=' . ReaderNfc::metodeStatus($this->generalSettings) . "\n"
            . 'keepalive=' . ReaderNfc::keepaliveMqtt($this->generalSettings) . "\n");
    }
}
