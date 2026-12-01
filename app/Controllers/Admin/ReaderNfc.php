<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ReaderNfc as ReaderNfcLib;

/**
 * Pengelolaan reader kartu NFC Si-ABDI (khusus superadmin):
 * - mendaftarkan kartu yang muncul di "Kartu baru" ke siswa
 * - melepas kartu dari siswa (kartu hilang / ganti)
 * - jadwal penentuan jenis absen untuk reader mode "otomatis"
 * - metode & interval laporan status reader (kecepatan deteksi offline)
 * - log tap terbaru & status reader
 */
class ReaderNfc extends BaseController
{
    private const KE_HALAMAN = 'admin/reader-nfc';

    private function tolakNonSuperadmin()
    {
        $this->session->setFlashdata('error', 'Halaman ini khusus untuk superadmin');
        return redirect()->to('admin/dashboard');
    }

    public function index()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $db = db_connect();
        $reader = new ReaderNfcLib($this->generalSettings);

        $siswaSelect = 'tb_siswa.id_siswa, tb_siswa.nama_siswa, tb_siswa.nis, tb_siswa.uid_kartu, tb_kelas.kelas, tb_jurusan.jurusan';

        $data = [
            'title'     => 'Reader NFC',
            'ctx'       => 'reader-nfc',
            'apiAktif'  => (string) env('READER_API_KEY', '') !== '',
            'apiUrl'    => rtrim(base_url('api/reader'), '/'),
            'jadwal'    => $reader->jadwal(),
            'kartuBaru' => $this->daftarKartuBaru(),
            'siswaTanpaKartu' => $db->table('tb_siswa')->select($siswaSelect)
                ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left')
                ->join('tb_jurusan', 'tb_jurusan.id = tb_kelas.id_jurusan', 'left')
                ->groupStart()->where('tb_siswa.uid_kartu IS NULL')->orWhere('tb_siswa.uid_kartu', '')->groupEnd()
                ->orderBy('tb_kelas.kelas, tb_jurusan.jurusan, tb_siswa.nama_siswa')
                ->get()->getResultArray(),
            'siswaBerkartu' => $db->table('tb_siswa')->select($siswaSelect)
                ->join('tb_kelas', 'tb_kelas.id_kelas = tb_siswa.id_kelas', 'left')
                ->join('tb_jurusan', 'tb_jurusan.id = tb_kelas.id_jurusan', 'left')
                ->where('tb_siswa.uid_kartu IS NOT NULL')->where('tb_siswa.uid_kartu !=', '')
                ->orderBy('tb_kelas.kelas, tb_jurusan.jurusan, tb_siswa.nama_siswa')
                ->get()->getResultArray(),
            'log' => $db->table('tb_nfc_log')
                ->select('tb_nfc_log.*, tb_siswa.nama_siswa')
                ->join('tb_siswa', 'tb_siswa.id_siswa = tb_nfc_log.id_siswa', 'left')
                ->orderBy('tb_nfc_log.id', 'DESC')->limit(100)
                ->get()->getResultArray(),
            'jumlahLog' => $db->table('tb_nfc_log')->countAllResults(),
            'tapHariIni' => $db->table('tb_nfc_log')->where('waktu >=', date('Y-m-d 00:00:00'))->countAllResults(),
            'tapBerhasilHariIni' => $db->table('tb_nfc_log')->where('waktu >=', date('Y-m-d 00:00:00'))
                ->where('hasil', 'berhasil')->countAllResults(),
            'perangkat' => $db->table('tb_nfc_log')
                ->select('perangkat, MAX(diterima) AS terakhir, COUNT(*) AS jumlah')
                ->groupBy('perangkat')->orderBy('terakhir', 'DESC')
                ->get()->getResultArray(),
            'tabelReaderAda' => ReaderNfcLib::adaTabelReader(),
            'readers'        => ReaderNfcLib::daftarReader(),
            'adaPengaturanStatus' => $db->fieldExists('nfc_metode_status', 'general_settings'),
            'intervalStatus' => ReaderNfcLib::intervalStatus($this->generalSettings),
            'metodeStatus'   => ReaderNfcLib::metodeStatus($this->generalSettings),
            'keepalive'      => ReaderNfcLib::keepaliveMqtt($this->generalSettings),
            'mqttSiap'       => ReaderNfcLib::mqttWeb() !== null,
            // kredensial broker hanya dikirim ke halaman bila mode MQTT dipakai
            'mqttWeb'        => ReaderNfcLib::metodeStatus($this->generalSettings) === 'mqtt' ? ReaderNfcLib::mqttWeb() : null,
            'siswaBerubah'   => (bool) $this->session->getFlashdata('nfcSiswaBerubah'),
        ];

        return view('admin/reader-nfc/index', $data);
    }

    /** Kartu yang sudah di-tap tetapi belum terdaftar, terbaru di atas */
    private function daftarKartuBaru(): array
    {
        $rows = db_connect()->table('tb_nfc_kartu_baru')->orderBy('terakhir', 'DESC')->get()->getResultArray();

        return array_map(static fn($k) => [
            'uid'       => $k['uid'],
            'waktu'     => date('d/m H:i', strtotime($k['terakhir'])),
            'perangkat' => $k['perangkat'],
            'jumlah'    => (int) $k['jumlah'],
        ], $rows);
    }

    /** Status reader & kartu baru (JSON) untuk penyegaran berkala di halaman */
    public function statusReader()
    {
        if (!isSuperadmin()) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'khusus superadmin']);
        }
        return $this->response->setJSON([
            'readers'   => ReaderNfcLib::daftarReader(),
            'kartuBaru' => $this->daftarKartuBaru(),
        ]);
    }

    /** Metode & interval laporan status; reader mengambilnya dari balasan heartbeat */
    public function pengaturanStatus()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $metode = (string) $this->request->getPost('metode');
        $interval = (int) $this->request->getPost('interval');
        $keepalive = (int) $this->request->getPost('keepalive');
        $db = db_connect();

        if (!in_array($metode, ReaderNfcLib::METODE_STATUS, true)
            || !in_array($interval, ReaderNfcLib::PILIHAN_INTERVAL, true)
            || !in_array($keepalive, ReaderNfcLib::PILIHAN_KEEPALIVE, true)
            || !$db->fieldExists('nfc_metode_status', 'general_settings')) {
            $this->session->setFlashdata('error', 'Pengaturan status reader tidak bisa disimpan');
            return redirect()->to(self::KE_HALAMAN);
        }
        if ($metode === 'mqtt' && ReaderNfcLib::mqttWeb() === null) {
            $this->session->setFlashdata('error', 'Isi MQTT_HOST, MQTT_WEB_USER, dan MQTT_WEB_PASS di file .env server terlebih dahulu');
            return redirect()->to(self::KE_HALAMAN);
        }

        $db->table('general_settings')->where('id', 1)->update([
            'nfc_metode_status'   => $metode,
            'nfc_interval_status' => $interval,
            'nfc_mqtt_keepalive'  => $keepalive,
        ]);

        $this->session->setFlashdata('success', $metode === 'mqtt'
            ? "Metode MQTT dipakai (keep-alive $keepalive detik). Reader beralih pada laporan berikutnya."
            : "Metode HTTP dipakai: reader lapor tiap $interval detik, offline setelah "
                . ReaderNfcLib::batasOnline($interval) . ' detik tanpa kabar.');
        return redirect()->to(self::KE_HALAMAN);
    }

    /**
     * Balasan aksi daftar/lepas. Saat reader USB tersambung, halaman mengirim
     * form lewat AJAX supaya tidak dimuat ulang: memuat ulang halaman menutup
     * dan membuka lagi port USB, dan sinyal DTR/RTS-nya me-restart ESP32.
     */
    private function hasilAksi(bool $berhasil, string $pesan, array $data = [])
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode($berhasil ? 200 : 422)
                ->setJSON(['ok' => $berhasil, 'pesan' => $pesan] + $data);
        }
        $this->session->setFlashdata($berhasil ? 'success' : 'error', $pesan);
        if ($berhasil) {
            $this->session->setFlashdata('nfcSiswaBerubah', 1);  // halaman memberi tahu reader lewat MQTT
        }
        return redirect()->to(self::KE_HALAMAN);
    }

    public function daftar()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $uid = ReaderNfcLib::normalisasiUid((string) $this->request->getPost('uid'));
        $idSiswa = (int) $this->request->getPost('id_siswa');

        if (!ReaderNfcLib::uidValid($uid)) {
            return $this->hasilAksi(false, 'UID kartu tidak valid');
        }

        $db = db_connect();
        $siswa = $db->table('tb_siswa')->where('id_siswa', $idSiswa)->get()->getRowArray();
        if (empty($siswa)) {
            return $this->hasilAksi(false, 'Pilih siswa terlebih dahulu');
        }

        $pemilik = $db->table('tb_siswa')->select('nama_siswa')->where('uid_kartu', $uid)->get()->getRowArray();
        if (!empty($pemilik)) {
            return $this->hasilAksi(false, "Kartu $uid sudah dipakai oleh " . esc($pemilik['nama_siswa']));
        }

        $db->table('tb_siswa')->where('id_siswa', $idSiswa)->update(['uid_kartu' => $uid]);
        $db->table('tb_nfc_kartu_baru')->where('uid', $uid)->delete();

        // tap hari ini sebelum kartu didaftarkan ikut dihitung sebagai absen
        $tercatat = (new ReaderNfcLib($this->generalSettings))->prosesUlangTidakTerdaftar($uid);

        $pesan = 'Kartu ' . $uid . ' didaftarkan ke ' . esc($siswa['nama_siswa']) . '.';
        if (!empty($siswa['uid_kartu'])) {
            $pesan .= ' Kartu lama (' . esc($siswa['uid_kartu']) . ') tidak berlaku lagi.';
        }
        if ($tercatat > 0) {
            $pesan .= " $tercatat tap hari ini ikut dicatat sebagai absen.";
        }
        $pesan .= ' Reader memperbarui daftar siswa dalam ±10 menit.';

        return $this->hasilAksi(true, $pesan, ['uid' => $uid, 'id_siswa' => $idSiswa, 'nama' => $siswa['nama_siswa']]);
    }

    public function lepas()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $idSiswa = (int) $this->request->getPost('id_siswa');
        db_connect()->table('tb_siswa')->where('id_siswa', $idSiswa)->update(['uid_kartu' => null]);

        return $this->hasilAksi(true, 'Kartu dilepas dari siswa. Kartu tersebut tidak bisa dipakai absen lagi.', ['id_siswa' => $idSiswa]);
    }

    /**
     * Hapus satu baris log tap. Hanya log yang dihapus: data presensi yang
     * sudah tercatat dari tap tersebut tidak ikut berubah.
     */
    public function hapusLog()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $id = (int) $this->request->getPost('id');
        db_connect()->table('tb_nfc_log')->where('id', $id)->delete();

        $this->session->setFlashdata('success', 'Log tap dihapus. Data presensi tidak berubah.');
        return redirect()->to(self::KE_HALAMAN);
    }

    /** Hapus seluruh log tap (data presensi tidak berubah) */
    public function hapusLogSemua()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $db = db_connect();
        $jumlah = $db->table('tb_nfc_log')->countAllResults();
        $db->table('tb_nfc_log')->emptyTable();

        $this->session->setFlashdata('success', "$jumlah log tap dihapus. Data presensi tidak berubah.");
        return redirect()->to(self::KE_HALAMAN);
    }

    public function abaikan()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $uid = ReaderNfcLib::normalisasiUid((string) $this->request->getPost('uid'));
        db_connect()->table('tb_nfc_kartu_baru')->where('uid', $uid)->delete();

        return redirect()->to(self::KE_HALAMAN);
    }

    public function jadwal()
    {
        if (!isSuperadmin()) return $this->tolakNonSuperadmin();

        $kolom = ['nfc_akhir_masuk', 'nfc_mulai_dzuhur', 'nfc_akhir_dzuhur', 'nfc_mulai_ashar', 'nfc_akhir_ashar', 'nfc_mulai_pulang'];
        $data = [];
        foreach ($kolom as $k) {
            $nilai = (string) $this->request->getPost($k);
            if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $nilai)) {
                $this->session->setFlashdata('error', 'Format jam tidak valid');
                return redirect()->to(self::KE_HALAMAN);
            }
            $data[$k] = $nilai . ':00';
        }

        if ($data['nfc_mulai_dzuhur'] > $data['nfc_akhir_dzuhur'] || $data['nfc_mulai_ashar'] > $data['nfc_akhir_ashar']) {
            $this->session->setFlashdata('error', 'Jam mulai tidak boleh melewati jam akhir');
            return redirect()->to(self::KE_HALAMAN);
        }

        db_connect()->table('general_settings')->where('id', 1)->update($data);

        $this->session->setFlashdata('success', 'Jadwal absen otomatis disimpan');
        return redirect()->to(self::KE_HALAMAN);
    }
}
