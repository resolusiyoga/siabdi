<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>
<?php
$labelHasil = [
   'berhasil'         => ['Berhasil', 'ok'],
   'sudah_absen'      => ['Sudah absen', 'info'],
   'sudah_ada_status' => ['Sudah ada status', 'info'],
   'belum_masuk'      => ['Belum absen masuk', 'warn'],
   'di_luar_jadwal'   => ['Di luar jadwal', 'warn'],
   'tidak_terdaftar'  => ['Belum terdaftar', 'bad'],
   'mode_daftar'      => ['Mode daftar', 'info'],
   'diproses'         => ['Diproses', 'info'],
];
$labelJenis = ['masuk' => 'Masuk', 'dzuhur' => 'Dzuhur', 'ashar' => 'Ashar', 'pulang' => 'Pulang'];
$namaKelas = fn($r) => trim(($r['kelas'] ?? '') . ' ' . ($r['jurusan'] ?? '')) ?: '-';
$jam = fn($t) => substr($t, 0, 5);
$tglJam = fn($t) => $t ? date('d/m H:i', strtotime($t)) : '-';
$totalSiswa = count($siswaTanpaKartu) + count($siswaBerkartu);
$persenKartu = $totalSiswa > 0 ? (int) round(count($siswaBerkartu) / $totalSiswa * 100) : 0;
?>
<style>
   .nfc { --hijau: #386C0B; --hijau-tua: #293F14; --hijau-muda: #eef6e7; --garis: #e4e9e0; --abu: #6b7468; --teks: #22291e; --dasar: #f7f9f5;
      color: var(--teks); font-size: 14px; }
   .nfc [hidden] { display: none !important; }
   .nfc h2, .nfc h3 { margin: 0; letter-spacing: 0; }
   .nfc h2 { font-size: 16px; font-weight: 500; color: var(--hijau-tua); line-height: 1.4; }
   .nfc h3 { font-size: 15px; font-weight: 500; color: var(--hijau-tua); }
   .nfc p { margin: 0; }
   .nfc .material-icons { font-size: 20px; vertical-align: middle; }
   .nfc-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; letter-spacing: .5px; }
   .nfc-kecil { font-size: 12px; color: var(--abu); line-height: 1.5; }

   /* Ringkasan */
   .nfc-ringkasan { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 20px; }
   .nfc-angka { display: flex; gap: 14px; align-items: flex-start; text-align: left; background: #fff; border: 1px solid var(--garis); border-radius: 14px;
      padding: 16px; cursor: pointer; font: inherit; color: inherit; transition: border-color .15s, box-shadow .15s; }
   .nfc-angka:hover { border-color: #bcd3a8; box-shadow: 0 4px 14px rgba(41, 63, 20, .08); }
   .nfc-angka-ikon { width: 40px; height: 40px; border-radius: 10px; background: var(--hijau-muda); color: var(--hijau); display: flex; align-items: center; justify-content: center; flex: none; }
   .nfc-angka-isi { display: block; min-width: 0; flex: 1; }
   .nfc-angka-judul { display: block; font-size: 12px; color: var(--abu); }
   .nfc-angka-nilai { display: block; font-size: 26px; font-weight: 500; line-height: 1.25; color: var(--hijau-tua); }
   .nfc-angka-nilai small { font-size: 14px; color: var(--abu); font-weight: 400; }
   .nfc-angka-ket { display: block; font-size: 12px; color: var(--abu); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
   .nfc-angka.perhatian .nfc-angka-ikon { background: #fff1d6; color: #9a6700; }
   .nfc-angka.bahaya { border-color: #f3b9b9; }
   .nfc-angka.bahaya .nfc-angka-ikon { background: #fde4e4; color: #b91c1c; }
   .nfc-angka.bahaya .nfc-angka-ket { color: #b91c1c; }
   .nfc-batang { display: block; height: 4px; border-radius: 4px; background: #edf0ea; margin: 4px 0; overflow: hidden; }
   .nfc-batang span { display: block; height: 100%; background: var(--hijau); }

   /* Tab */
   .nfc-tabs { display: flex; gap: 4px; border-bottom: 1px solid var(--garis); margin-bottom: 20px; overflow-x: auto; }
   .nfc-tab { display: flex; align-items: center; gap: 8px; background: none; border: 0; border-bottom: 3px solid transparent; padding: 10px 14px;
      font: inherit; color: var(--abu); cursor: pointer; white-space: nowrap; margin-bottom: -1px; }
   .nfc-tab:hover { color: var(--hijau-tua); }
   .nfc-tab.aktif { color: var(--hijau); border-bottom-color: var(--hijau); font-weight: 500; }
   .nfc-hitung { font-size: 11px; font-weight: 500; background: #edf0ea; color: var(--abu); border-radius: 10px; padding: 1px 7px; }
   .nfc-hitung.perhatian { background: #fff1d6; color: #7a5200; }

   /* Panel */
   .nfc-panel { background: #fff; border: 1px solid var(--garis); border-radius: 14px; padding: 20px; margin-bottom: 20px; }
   .nfc-panel-kepala { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap; margin-bottom: 16px; }

   /* Kontrol */
   .nfc-input, .nfc-pilih { border: 1px solid var(--garis); border-radius: 8px; background-color: #fff; font: inherit; color: var(--teks); height: 40px; padding: 0 12px; outline: none; width: 100%; }
   .nfc-pilih { -webkit-appearance: none; appearance: none; padding-right: 34px; cursor: pointer; text-overflow: ellipsis;
      background-image: linear-gradient(45deg, transparent 50%, var(--abu) 50%), linear-gradient(135deg, var(--abu) 50%, transparent 50%);
      background-position: calc(100% - 17px) 17px, calc(100% - 12px) 17px; background-size: 5px 5px; background-repeat: no-repeat; }
   .nfc-input:focus, .nfc-pilih:focus { border-color: var(--hijau); box-shadow: 0 0 0 3px rgba(56, 108, 11, .12); }
   .nfc-tombol { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 40px; padding: 0 16px; border-radius: 8px; border: 1px solid transparent;
      font: inherit; font-weight: 500; cursor: pointer; white-space: nowrap; background: var(--hijau); color: #fff; transition: background .15s; }
   .nfc-tombol:hover { background: var(--hijau-tua); }
   .nfc-tombol:disabled { background: #e6eae2; color: #98a291; cursor: not-allowed; }
   .nfc-tombol.garis { background: #fff; border-color: var(--garis); color: var(--hijau-tua); }
   .nfc-tombol.garis:hover { background: var(--hijau-muda); border-color: #bcd3a8; }
   .nfc-tombol.garis:disabled { background: #f6f8f4; color: #98a291; }
   .nfc-tombol.bahaya { background: #fff; border-color: #f0caca; color: #b91c1c; }
   .nfc-tombol.bahaya:hover { background: #fde4e4; }
   .nfc-tombol.kecil { height: 32px; padding: 0 12px; font-size: 13px; }
   .nfc-tombol.penuh { width: 100%; }
   .nfc-ikon-tombol { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border: 0; border-radius: 8px; background: transparent; color: #98a291; cursor: pointer; padding: 0; flex: none; }
   .nfc-ikon-tombol:hover { background: #fde4e4; color: #b91c1c; }
   .nfc-tautan { background: none; border: 0; padding: 0; font: inherit; font-size: 12px; color: var(--hijau); cursor: pointer; }
   .nfc-tautan:hover { text-decoration: underline; }
   .nfc-tombol:focus-visible, .nfc-tab:focus-visible, .nfc-angka:focus-visible, .nfc-siswa:focus-visible { outline: 2px solid var(--hijau); outline-offset: 1px; }

   .nfc-titik { width: 10px; height: 10px; border-radius: 50%; background: #c4c4c4; display: inline-block; flex: none; }
   .nfc-titik.siap { background: #38A700; box-shadow: 0 0 0 4px rgba(56, 167, 0, .16); }
   .nfc-titik.proses { background: #f0ad4e; }
   .nfc-titik.error { background: #e53935; }
   .nfc-badge { display: inline-block; font-size: 12px; padding: 2px 9px; border-radius: 10px; font-weight: 500; white-space: nowrap; }
   .nfc-badge.ok { background: #e3f4d8; color: #2c5a08; }
   .nfc-badge.info { background: #e8eef7; color: #2f4b73; }
   .nfc-badge.warn { background: #fff1d6; color: #7a5200; }
   .nfc-badge.bad { background: #fde4e4; color: #9b1c1c; }
   .nfc-kosong { padding: 28px 16px; text-align: center; color: var(--abu); font-size: 13px; }
   .nfc-kosong .material-icons { display: block; font-size: 32px; color: #c3cdbb; margin: 0 auto 6px; }

   /* Pendaftaran */
   .nfc-daftar-tata { display: grid; grid-template-columns: minmax(0, 1fr) 330px; gap: 20px; align-items: start; }
   .nfc-langkah-tata { display: grid; grid-template-columns: 260px minmax(0, 1fr); gap: 24px; }
   .nfc-label { display: flex; align-items: center; gap: 8px; font-weight: 500; color: var(--hijau-tua); margin: 0 0 12px; font-size: 14px; }
   .nfc-label .nfc-kecil { font-weight: 400; }
   .nfc-langkah { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 50%; background: var(--hijau); color: #fff; font-size: 12px; }
   .nfc-uid-box { border: 2px dashed #cbd8c1; border-radius: 12px; padding: 22px 14px; text-align: center; background: var(--dasar); transition: all .2s; min-height: 180px;
      display: flex; flex-direction: column; align-items: center; justify-content: center; }
   .nfc-uid-box.ada { border-style: solid; border-color: var(--hijau); background: var(--hijau-muda); }
   .nfc-uid-box.dipakai { border-style: solid; border-color: #e0a800; background: #fff8e1; }
   .nfc-uid-box .material-icons { font-size: 40px; color: #b7c4ad; }
   .nfc-uid-box.ada .material-icons { color: var(--hijau); }
   .nfc-uid-box.dipakai .material-icons { color: #e0a800; }
   .nfc-uid-nilai { font-size: 20px; font-weight: 500; color: var(--hijau-tua); margin: 8px 0 4px; word-break: break-word; }
   .nfc-uid-ket { font-size: 12px; color: var(--abu); line-height: 1.5; }
   .nfc-uid-ket.peringatan { color: #8a6100; }
   .nfc-usb { margin-top: 10px; }
   .nfc-usb-baris { display: flex; align-items: center; gap: 10px; margin-top: 10px; font-size: 12px; color: var(--abu); }
   .nfc-usb-baris .nfc-usb-status { flex: 1; }
   .nfc-catatan { margin-top: 10px; font-size: 13px; }
   .nfc-saring { display: grid; grid-template-columns: 160px minmax(0, 1fr); gap: 8px; }
   .nfc-cari { position: relative; }
   .nfc-cari > .material-icons { position: absolute; left: 11px; top: 10px; color: #9aa596; pointer-events: none; }
   .nfc-cari .nfc-input { padding-left: 38px; }
   .nfc-daftar { border: 1px solid var(--garis); border-radius: 10px; margin-top: 8px; height: 330px; overflow-y: auto; }
   .nfc-grup { position: sticky; top: 0; background: #f2f6ee; font-size: 12px; font-weight: 500; color: var(--hijau-tua); padding: 6px 12px; border-bottom: 1px solid var(--garis); z-index: 1; }
   .nfc-siswa { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 9px 12px; cursor: pointer; border-bottom: 1px solid #f1f3ef; }
   .nfc-siswa:hover { background: var(--dasar); }
   .nfc-siswa.dipilih { background: var(--hijau); color: #fff; }
   .nfc-siswa small { color: var(--abu); flex: none; font-variant-numeric: tabular-nums; }
   .nfc-siswa.dipilih small { color: #e3f0d6; }
   .nfc-simpan { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; border-top: 1px solid var(--garis); margin-top: 20px; padding-top: 16px; }
   .nfc-simpan-teks { color: var(--abu); flex: 1 1 240px; }
   .nfc-simpan-teks b { color: var(--hijau-tua); }

   /* Kartu baru */
   .nfc-baru { list-style: none; margin: 0; padding: 0; max-height: 470px; overflow-y: auto; }
   .nfc-baru li { display: flex; align-items: center; gap: 8px; border: 1px solid var(--garis); border-radius: 10px; padding: 10px 8px 10px 12px; margin-bottom: 8px; }
   .nfc-baru li.dipilih { border-color: var(--hijau); background: var(--hijau-muda); }
   .nfc-baru li.anyar { animation: nfcAnyar 2.5s ease-out; }
   @keyframes nfcAnyar { from { background: #fff3c4; border-color: #e0a800; } }
   .nfc-baru .isi { flex: 1; min-width: 0; }
   .nfc-baru b { display: block; font-weight: 600; }
   .nfc-baru form { margin: 0; display: flex; }

   /* Tabel */
   .nfc-alat { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
   .nfc-alat .nfc-cari { flex: 1 1 260px; max-width: 420px; }
   .nfc-alat .nfc-pilih { width: 200px; }
   .nfc-gulir { max-height: 560px; overflow: auto; }
   .nfc-tabel { width: 100%; border-collapse: collapse; }
   .nfc-tabel th { font-size: 12px; font-weight: 500; color: var(--abu); text-align: left; background: var(--dasar); padding: 10px 12px; position: sticky; top: 0; z-index: 1; white-space: nowrap; }
   .nfc-tabel td { padding: 10px 12px; border-bottom: 1px solid #eff2ec; vertical-align: middle; }
   .nfc-tabel tbody tr:hover { background: #fbfcfa; }
   .nfc-tabel .rapat { white-space: nowrap; width: 1%; }
   .nfc-tabel form { margin: 0; }

   /* Reader */
   .nfc-reader-daftar { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px; }
   .nfc-reader { background: #fff; border: 1px solid var(--garis); border-radius: 14px; padding: 18px; }
   .nfc-reader.offline { border-color: #f3b9b9; background: #fffafa; }
   .nfc-reader-atas { display: flex; align-items: center; gap: 12px; }
   .nfc-reader-nama { flex: 1; min-width: 0; }
   .nfc-reader-peringatan { margin-top: 12px; display: flex; gap: 6px; flex-wrap: wrap; }
   .nfc-metrik { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 1px; background: var(--garis); border: 1px solid var(--garis); border-radius: 10px; overflow: hidden; margin: 14px 0 0; }
   .nfc-metrik > div { background: #fff; padding: 9px 11px; min-width: 0; }
   .nfc-metrik > div.lebar { grid-column: 1 / -1; }
   .nfc-metrik > div.dua { grid-column: span 2; }
   .nfc-metrik dt { font-size: 11px; font-weight: 400; color: var(--abu); }
   .nfc-metrik dd { margin: 2px 0 0; font-weight: 500; overflow-wrap: anywhere; }
   .nfc-metrik dd small { display: block; font-size: 11px; color: var(--abu); font-weight: 400; }
   .nfc-broker { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
   .nfc-perintah { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; margin-bottom: 14px; }
   .nfc-perintah .nfc-pilih { width: auto; min-width: 170px; flex: 1 1 170px; }
   .nfc-perintah .nfc-tombol { flex: none; }
   .nfc-perintah-status { flex-basis: 100%; }
   .nfc-tabel tr.mqtt-baru td { background: #f3faee; }

   /* Pengaturan */
   .nfc-atur-tata { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; align-items: start; }
   .nfc-jadwal { display: grid; grid-template-columns: 70px minmax(0, 1fr) 28px minmax(0, 1fr); gap: 10px 8px; align-items: center; margin-bottom: 14px; }
   .nfc-jadwal strong { font-weight: 500; color: var(--hijau-tua); }
   .nfc-jadwal .sd { text-align: center; color: var(--abu); font-size: 12px; }
   .nfc-jadwal .batas { color: #98a291; font-size: 12px; padding-left: 12px; }
   .nfc-bidang { margin-bottom: 14px; }
   .nfc-bidang label { display: block; font-size: 12px; color: var(--abu); margin: 0 0 4px; }
   .nfc-api { display: flex; gap: 8px; align-items: center; background: var(--dasar); border: 1px solid var(--garis); border-radius: 8px; padding: 6px 6px 6px 12px; word-break: break-all; }
   .nfc-api span { flex: 1; font-size: 13px; }

   @media (max-width: 1199px) {
      .nfc-ringkasan { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .nfc-daftar-tata, .nfc-atur-tata { grid-template-columns: minmax(0, 1fr); }
   }
   @media (max-width: 767px) {
      .nfc-langkah-tata { grid-template-columns: minmax(0, 1fr); }
      .nfc-panel { padding: 16px; }
   }
   @media (max-width: 575px) {
      .nfc-ringkasan { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
      .nfc-angka { padding: 12px; }
      .nfc-angka-ikon { display: none; }
      .nfc-angka-ket { white-space: normal; }
      .nfc-saring { grid-template-columns: minmax(0, 1fr); }
      .nfc-reader-daftar { grid-template-columns: minmax(0, 1fr); }
      .nfc-alat .nfc-pilih { width: 100%; }
   }
</style>

<div class="content nfc">
   <div class="container-fluid">
      <?= view('admin/_messages'); ?>

      <?php if (!$apiAktif) : ?>
         <div class="alert alert-warning">
            <b>API reader belum aktif.</b> Tambahkan <code>READER_API_KEY = &lt;kunci acak&gt;</code> di file <code>.env</code> server,
            lalu isi kunci yang sama di Pengaturan web reader.
         </div>
      <?php endif; ?>

      <!-- ================= Ringkasan (klik untuk membuka tab) ================= -->
      <div class="nfc-ringkasan">
         <button type="button" class="nfc-angka" data-tab="reader" id="angkaReader">
            <span class="nfc-angka-ikon"><i class="material-icons">sensors</i></span>
            <span class="nfc-angka-isi">
               <span class="nfc-angka-judul">Reader online</span>
               <span class="nfc-angka-nilai" id="statReader">–</span>
               <span class="nfc-angka-ket" id="statReaderKet"><?= $tabelReaderAda ? 'Memuat...' : 'Status belum tersedia' ?></span>
            </span>
         </button>
         <button type="button" class="nfc-angka" data-tab="kartu">
            <span class="nfc-angka-ikon"><i class="material-icons">badge</i></span>
            <span class="nfc-angka-isi">
               <span class="nfc-angka-judul">Siswa berkartu</span>
               <span class="nfc-angka-nilai"><?= count($siswaBerkartu); ?> <small>dari <?= $totalSiswa; ?></small></span>
               <span class="nfc-batang"><span style="width:<?= $persenKartu; ?>%"></span></span>
               <span class="nfc-angka-ket"><?= count($siswaTanpaKartu); ?> belum punya kartu</span>
            </span>
         </button>
         <button type="button" class="nfc-angka" data-tab="daftar" id="angkaBaru">
            <span class="nfc-angka-ikon"><i class="material-icons">contactless</i></span>
            <span class="nfc-angka-isi">
               <span class="nfc-angka-judul">Kartu baru</span>
               <span class="nfc-angka-nilai" id="statBaru">0</span>
               <span class="nfc-angka-ket" id="statBaruKet">Tidak ada yang menunggu</span>
            </span>
         </button>
         <button type="button" class="nfc-angka" data-tab="log">
            <span class="nfc-angka-ikon"><i class="material-icons">today</i></span>
            <span class="nfc-angka-isi">
               <span class="nfc-angka-judul">Tap hari ini</span>
               <span class="nfc-angka-nilai" id="angkaTapHariIni"><?= (int) $tapHariIni; ?></span>
               <span class="nfc-angka-ket"><?= (int) $tapBerhasilHariIni; ?> tercatat sebagai absen</span>
            </span>
         </button>
      </div>

      <div id="pesanAksi"></div>
      <div class="nfc-tabs" role="tablist">
         <button type="button" role="tab" class="nfc-tab aktif" data-tab="daftar" aria-selected="true">Pendaftaran <span class="nfc-hitung perhatian" id="tabBaru" hidden></span></button>
         <button type="button" role="tab" class="nfc-tab" data-tab="kartu" aria-selected="false">Kartu terdaftar <span class="nfc-hitung"><?= count($siswaBerkartu); ?></span></button>
         <button type="button" role="tab" class="nfc-tab" data-tab="log" aria-selected="false">Log tap <span class="nfc-hitung"><?= (int) $jumlahLog; ?></span></button>
         <button type="button" role="tab" class="nfc-tab" data-tab="reader" aria-selected="false">Reader <span class="nfc-titik" id="tabReaderTitik"></span></button>
         <button type="button" role="tab" class="nfc-tab" data-tab="atur" aria-selected="false">Pengaturan</button>
      </div>

      <!-- ================= Pendaftaran ================= -->
      <section class="nfc-isi" id="panel-daftar" role="tabpanel">
         <div class="nfc-daftar-tata">
            <div class="nfc-panel">
               <form action="<?= base_url('admin/reader-nfc/daftar'); ?>" method="post" id="formDaftar">
                  <?= csrf_field() ?>
                  <input type="hidden" name="uid" id="uidDaftar">
                  <input type="hidden" name="id_siswa" id="idSiswa">

                  <div class="nfc-langkah-tata">
                     <!-- Langkah 1: kartu -->
                     <div>
                        <div class="nfc-label"><span class="nfc-langkah">1</span>Tap kartu</div>
                        <div class="nfc-uid-box" id="uidBox">
                           <i class="material-icons">contactless</i>
                           <div class="nfc-uid-nilai nfc-mono" id="uidTampil">— — — —</div>
                           <div class="nfc-uid-ket" id="uidKet">Tempelkan kartu ke reader USB, atau pilih dari daftar kartu baru.</div>
                        </div>
                        <div class="nfc-usb">
                           <button type="button" class="nfc-tombol garis penuh" id="btnUsb">
                              <i class="material-icons">usb</i> <span id="btnUsbTeks">Hubungkan reader USB</span>
                           </button>
                           <button type="button" class="nfc-tombol penuh mt-2" id="btnUsbDaftar" hidden>Aktifkan mode daftar</button>
                           <div class="nfc-usb-baris">
                              <span class="nfc-titik" id="usbTitik"></span>
                              <span class="nfc-usb-status" id="usbStatus">Belum terhubung</span>
                              <button type="button" class="nfc-tautan" id="lnkManual">Ketik UID manual</button>
                           </div>
                           <div id="boxManual" style="display:none" class="mt-2">
                              <input type="text" id="uidManual" class="nfc-input nfc-mono" placeholder="mis. DE AD BE EF" autocomplete="off">
                           </div>
                        </div>
                        <div id="usbInfo"></div>
                     </div>

                     <!-- Langkah 2: siswa -->
                     <div>
                        <div class="nfc-label"><span class="nfc-langkah">2</span>Pilih siswa
                           <span class="nfc-kecil"><?= count($siswaTanpaKartu); ?> belum punya kartu</span></div>
                        <div class="nfc-saring">
                           <select id="kelasSiswa" class="nfc-pilih" aria-label="Filter kelas" autocomplete="off">
                              <option value="">Semua kelas</option>
                              <?php foreach (array_count_values(array_map($namaKelas, $siswaTanpaKartu)) as $k => $n) : ?>
                                 <option value="<?= esc((string) $k); ?>"><?= esc((string) $k); ?> (<?= $n; ?>)</option>
                              <?php endforeach; ?>
                           </select>
                           <div class="nfc-cari">
                              <i class="material-icons">search</i>
                              <input type="text" id="cariSiswa" class="nfc-input" placeholder="Cari nama atau NIS..." autocomplete="off">
                           </div>
                        </div>
                        <div class="nfc-daftar" id="daftarSiswa">
                           <?php if (empty($siswaTanpaKartu)) : ?>
                              <div class="nfc-kosong">Semua siswa sudah punya kartu.</div>
                           <?php endif; ?>
                           <?php $grup = null; ?>
                           <?php foreach ($siswaTanpaKartu as $s) : ?>
                              <?php $k = $namaKelas($s); ?>
                              <?php if ($k !== $grup) : $grup = $k; ?>
                                 <div class="nfc-grup" data-grup="<?= esc($k); ?>"><?= esc($k); ?></div>
                              <?php endif; ?>
                              <div class="nfc-siswa" tabindex="0" role="button" data-id="<?= $s['id_siswa']; ?>" data-nama="<?= esc($s['nama_siswa']); ?>"
                                 data-kelas="<?= esc($k); ?>" data-cari="<?= esc(strtolower($s['nama_siswa'] . ' ' . $s['nis'] . ' ' . $k)); ?>">
                                 <span><?= esc($s['nama_siswa']); ?></span>
                                 <small><?= esc($s['nis']); ?></small>
                              </div>
                           <?php endforeach; ?>
                           <div class="nfc-kosong" id="siswaTidakAda" style="display:none">Tidak ada siswa yang cocok.</div>
                        </div>
                     </div>
                  </div>

                  <div class="nfc-simpan">
                     <span class="nfc-simpan-teks" id="ringkasan">Tap kartu dan pilih siswa untuk mendaftarkan.</span>
                     <button type="submit" class="nfc-tombol" id="btnDaftar" disabled>
                        <i class="material-icons">how_to_reg</i> Daftarkan kartu
                     </button>
                  </div>
               </form>
            </div>

            <aside class="nfc-panel">
               <div class="nfc-panel-kepala">
                  <div>
                     <h2>Kartu baru</h2>
                     <p class="nfc-kecil">Sudah di-tap di reader, belum terdaftar.</p>
                  </div>
               </div>
               <div class="nfc-kosong" id="baruKosong" hidden><i class="material-icons">done_all</i>Belum ada kartu baru.</div>
               <ul class="nfc-baru" id="daftarBaru" aria-live="polite"></ul>
               <template id="tplKartuBaru">
                  <li>
                     <div class="isi"><b class="nfc-mono"></b><span class="nfc-kecil"></span></div>
                     <button type="button" class="nfc-tombol kecil pilih-uid">Pilih</button>
                     <form action="<?= base_url('admin/reader-nfc/abaikan'); ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="uid" class="uid-abaikan">
                        <button type="submit" class="nfc-ikon-tombol" title="Abaikan kartu ini" aria-label="Abaikan kartu ini"><i class="material-icons">close</i></button>
                     </form>
                  </li>
               </template>
            </aside>
         </div>
      </section>

      <!-- ================= Kartu terdaftar ================= -->
      <section class="nfc-isi" id="panel-kartu" role="tabpanel" hidden>
         <div class="nfc-panel">
            <?php if (empty($siswaBerkartu)) : ?>
               <div class="nfc-kosong"><i class="material-icons">badge</i>Belum ada kartu yang terdaftar. Daftarkan lewat tab Pendaftaran.</div>
            <?php else : ?>
               <div class="nfc-alat">
                  <div class="nfc-cari">
                     <i class="material-icons">search</i>
                     <input type="text" id="cariBerkartu" class="nfc-input" placeholder="Cari nama, kelas, atau UID..." autocomplete="off">
                  </div>
               </div>
               <div class="nfc-gulir">
                  <table class="nfc-tabel" id="tabelBerkartu">
                     <thead><tr><th>Nama</th><th>Kelas</th><th>NIS</th><th>UID kartu</th><th></th></tr></thead>
                     <tbody>
                        <?php foreach ($siswaBerkartu as $s) : ?>
                           <tr data-cari="<?= esc(strtolower($s['nama_siswa'] . ' ' . $namaKelas($s) . ' ' . $s['nis'] . ' ' . $s['uid_kartu'])); ?>">
                              <td><?= esc($s['nama_siswa']); ?></td>
                              <td><?= esc($namaKelas($s)); ?></td>
                              <td><?= esc($s['nis']); ?></td>
                              <td class="nfc-mono"><?= esc($s['uid_kartu']); ?></td>
                              <td class="rapat">
                                 <form action="<?= base_url('admin/reader-nfc/lepas'); ?>" method="post" onsubmit="return confirm(this.dataset.konfirmasi)"
                                    data-konfirmasi="<?= esc('Lepas kartu dari ' . $s['nama_siswa'] . '? Kartu ini tidak bisa dipakai absen lagi.'); ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_siswa" value="<?= $s['id_siswa']; ?>">
                                    <button type="submit" class="nfc-tombol bahaya kecil">Lepas</button>
                                 </form>
                              </td>
                           </tr>
                        <?php endforeach; ?>
                     </tbody>
                  </table>
                  <div class="nfc-kosong" id="berkartuTidakAda" style="display:none">Tidak ada kartu yang cocok.</div>
               </div>
            <?php endif; ?>
         </div>
      </section>

      <!-- ================= Log tap ================= -->
      <section class="nfc-isi" id="panel-log" role="tabpanel" hidden>
         <div class="nfc-panel">
            <div class="nfc-panel-kepala">
               <div>
                  <h2>Log tap</h2>
                  <p class="nfc-kecil">Menampilkan <?= count($log); ?> tap terakhir dari <?= (int) $jumlahLog; ?>.</p>
               </div>
               <?php if (!empty($log)) : ?>
                  <form action="<?= base_url('admin/reader-nfc/hapus-log-semua'); ?>" method="post" class="m-0"
                     onsubmit="return confirm(this.dataset.konfirmasi)"
                     data-konfirmasi="<?= esc('Hapus semua ' . (int) $jumlahLog . ' log tap? Data presensi siswa TIDAK ikut terhapus.'); ?>">
                     <?= csrf_field() ?>
                     <button type="submit" class="nfc-tombol bahaya kecil"><i class="material-icons">delete_sweep</i> Hapus semua</button>
                  </form>
               <?php endif; ?>
            </div>
            <!-- tabel selalu dibuat (disembunyikan saat kosong) agar tap baru lewat MQTT bisa langsung masuk -->
            <div class="nfc-kosong" id="logKosong"<?= empty($log) ? '' : ' style="display:none"'; ?>><i class="material-icons">history</i>Belum ada tap dari reader.</div>
            <div id="logIsi"<?= empty($log) ? ' style="display:none"' : ''; ?>>
               <div class="nfc-alat">
                  <div class="nfc-cari">
                     <i class="material-icons">search</i>
                     <input type="text" id="cariLog" class="nfc-input" placeholder="Cari nama, UID, atau reader..." autocomplete="off">
                  </div>
                  <select id="hasilLog" class="nfc-pilih" aria-label="Filter hasil" autocomplete="off">
                     <option value="">Semua hasil</option>
                     <?php foreach (array_unique(array_column($log, 'hasil')) as $h) : ?>
                        <option value="<?= esc($h); ?>"><?= esc($labelHasil[$h][0] ?? $h); ?></option>
                     <?php endforeach; ?>
                  </select>
               </div>
               <div class="nfc-gulir">
                  <table class="nfc-tabel" id="tabelLog">
                     <thead><tr><th>Waktu</th><th>Siswa / UID</th><th>Reader</th><th>Jenis</th><th>Hasil</th><th></th></tr></thead>
                     <tbody>
                        <?php foreach ($log as $l) : ?>
                           <?php [$teks, $warna] = $labelHasil[$l['hasil']] ?? [$l['hasil'], 'info']; ?>
                           <tr data-hasil="<?= esc($l['hasil']); ?>" data-cari="<?= esc(strtolower($l['nama_siswa'] . ' ' . $l['uid'] . ' ' . $l['perangkat'])); ?>">
                              <td class="rapat"><?= esc($tglJam($l['waktu'])); ?></td>
                              <td>
                                 <?php if ($l['nama_siswa']) : ?>
                                    <?= esc($l['nama_siswa']); ?><div class="nfc-kecil nfc-mono"><?= esc($l['uid']); ?></div>
                                 <?php else : ?>
                                    <span class="nfc-mono"><?= esc($l['uid']); ?></span>
                                 <?php endif; ?>
                              </td>
                              <td><?= esc($l['perangkat']); ?><?php if ($l['mode'] !== 'otomatis') : ?><div class="nfc-kecil">mode <?= esc($l['mode']); ?></div><?php endif; ?></td>
                              <td><?= esc($labelJenis[$l['jenis']] ?? '-'); ?></td>
                              <td><span class="nfc-badge <?= $warna; ?>"><?= esc($teks); ?></span></td>
                              <td class="rapat">
                                 <form action="<?= base_url('admin/reader-nfc/hapus-log'); ?>" method="post"
                                    onsubmit="return confirm('Hapus log tap ini? Data presensi tidak berubah.')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $l['id']; ?>">
                                    <button type="submit" class="nfc-ikon-tombol" title="Hapus log ini" aria-label="Hapus log ini"><i class="material-icons">close</i></button>
                                 </form>
                              </td>
                           </tr>
                        <?php endforeach; ?>
                     </tbody>
                  </table>
                  <div class="nfc-kosong" id="logTidakAda" style="display:none">Tidak ada log yang cocok.</div>
               </div>
            </div>
         </div>
      </section>

      <!-- ================= Reader ================= -->
      <section class="nfc-isi" id="panel-reader" role="tabpanel" hidden>
         <?php if ($mqttWeb) : ?>
            <div class="nfc-broker nfc-kecil"><span class="nfc-titik proses" id="brokerTitik"></span><span id="brokerStatus">Menghubungi broker MQTT...</span></div>
            <div class="nfc-panel">
               <div class="nfc-panel-kepala">
                  <div>
                     <h2>Kirim perintah</h2>
                     <p class="nfc-kecil">Dikirim lewat broker MQTT, sampai ke reader dalam hitungan detik.</p>
                  </div>
               </div>
               <div class="nfc-perintah">
                  <select id="perintahReader" class="nfc-pilih" aria-label="Reader tujuan" autocomplete="off">
                     <option value="_semua">Semua reader</option>
                  </select>
                  <select id="perintahJenis" class="nfc-pilih" aria-label="Perintah" autocomplete="off">
                     <option value="sinkron|">Sinkron sekarang</option>
                     <option value="siswa|">Perbarui daftar siswa</option>
                     <option value="mode|masuk">Mode: Masuk</option>
                     <option value="mode|dzuhur">Mode: Dzuhur</option>
                     <option value="mode|ashar">Mode: Ashar</option>
                     <option value="mode|pulang">Mode: Pulang</option>
                     <option value="mode|otomatis">Mode: Otomatis</option>
                     <option value="daftar|1">Mode daftar kartu: aktifkan</option>
                     <option value="daftar|0">Mode daftar kartu: matikan</option>
                     <option value="jam|">Samakan jam dengan komputer ini</option>
                     <option value="restart|">Restart reader</option>
                  </select>
                  <button type="button" class="nfc-tombol" id="btnPerintah" disabled><i class="material-icons">send</i> Kirim</button>
                  <span class="nfc-kecil nfc-perintah-status" id="perintahStatus">Menunggu broker tersambung...</span>
               </div>
            </div>
         <?php endif; ?>
         <?php if ($tabelReaderAda) : ?>
            <div id="daftarReader" class="nfc-reader-daftar"><div class="nfc-kecil">Memuat...</div></div>
         <?php else : ?>
            <div class="nfc-panel">
               <p class="nfc-kecil mb-3">Status online/offline tampil setelah migrasi <code>CreateNfcReader</code> dijalankan.</p>
               <?php if (empty($perangkat)) : ?>
                  <div class="nfc-kosong">Belum ada reader yang mengirim data.</div>
               <?php else : ?>
                  <table class="nfc-tabel">
                     <tbody>
                        <?php foreach ($perangkat as $p) : ?>
                           <tr>
                              <td><b><?= esc($p['perangkat']); ?></b><div class="nfc-kecil"><?= (int) $p['jumlah']; ?> tap</div></td>
                              <td class="rapat nfc-kecil">terakhir <?= esc($tglJam($p['terakhir'])); ?></td>
                           </tr>
                        <?php endforeach; ?>
                     </tbody>
                  </table>
               <?php endif; ?>
            </div>
         <?php endif; ?>
      </section>

      <!-- ================= Pengaturan ================= -->
      <section class="nfc-isi" id="panel-atur" role="tabpanel" hidden>
         <div class="nfc-atur-tata">
            <div class="nfc-panel">
               <div class="nfc-panel-kepala">
                  <div>
                     <h2>Jadwal mode otomatis</h2>
                     <p class="nfc-kecil">Menentukan jenis absen dari jam tap.</p>
                  </div>
               </div>
               <form action="<?= base_url('admin/reader-nfc/jadwal'); ?>" method="post">
                  <?= csrf_field() ?>
                  <div class="nfc-jadwal">
                     <strong>Masuk</strong><span class="batas">awal hari</span><span class="sd">s/d</span>
                     <input type="time" class="nfc-input" name="nfc_akhir_masuk" aria-label="Akhir jam masuk" value="<?= $jam($jadwal['akhir_masuk']); ?>" required>

                     <strong>Dzuhur</strong>
                     <input type="time" class="nfc-input" name="nfc_mulai_dzuhur" aria-label="Mulai Dzuhur" value="<?= $jam($jadwal['mulai_dzuhur']); ?>" required>
                     <span class="sd">s/d</span>
                     <input type="time" class="nfc-input" name="nfc_akhir_dzuhur" aria-label="Akhir Dzuhur" value="<?= $jam($jadwal['akhir_dzuhur']); ?>" required>

                     <strong>Ashar</strong>
                     <input type="time" class="nfc-input" name="nfc_mulai_ashar" aria-label="Mulai Ashar" value="<?= $jam($jadwal['mulai_ashar']); ?>" required>
                     <span class="sd">s/d</span>
                     <input type="time" class="nfc-input" name="nfc_akhir_ashar" aria-label="Akhir Ashar" value="<?= $jam($jadwal['akhir_ashar']); ?>" required>

                     <strong>Pulang</strong>
                     <input type="time" class="nfc-input" name="nfc_mulai_pulang" aria-label="Mulai pulang" value="<?= $jam($jadwal['mulai_pulang']); ?>" required>
                     <span class="sd">s/d</span><span class="batas">akhir hari</span>
                  </div>
                  <p class="nfc-kecil mb-3">Diperiksa berurutan: masuk → dzuhur → ashar → pulang. Tap di luar semua rentang dicatat
                     "Di luar jadwal" tanpa mengubah absensi. Batas terlambat tetap mengikuti menu Pengaturan.</p>
                  <button type="submit" class="nfc-tombol">Simpan jadwal</button>
               </form>
            </div>

            <div>
               <div class="nfc-panel">
                  <div class="nfc-panel-kepala">
                     <div>
                        <h2>Kecepatan deteksi offline</h2>
                        <p class="nfc-kecil">Seberapa cepat reader yang mati ketahuan.</p>
                     </div>
                  </div>
                  <?php if ($adaPengaturanStatus) : ?>
                     <?php $lib = \App\Libraries\ReaderNfc::class; ?>
                     <form action="<?= base_url('admin/reader-nfc/pengaturan-status'); ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="nfc-bidang">
                           <label for="aturMetode">Metode status reader</label>
                           <select name="metode" id="aturMetode" class="nfc-pilih">
                              <option value="http" <?= $metodeStatus === 'http' ? 'selected' : ''; ?>>HTTP (langsung ke server MAD1NAH)</option>
                              <option value="mqtt" <?= $metodeStatus === 'mqtt' ? 'selected' : ''; ?> <?= $mqttSiap ? '' : 'disabled'; ?>>
                                 MQTT (lewat broker, lebih cepat)<?= $mqttSiap ? '' : ' - isi MQTT_* di .env'; ?></option>
                           </select>
                        </div>
                        <div class="nfc-bidang">
                           <label for="aturInterval" id="labelInterval">Interval HTTP</label>
                           <select name="interval" id="aturInterval" class="nfc-pilih">
                              <?php foreach ($lib::PILIHAN_INTERVAL as $i) : ?>
                                 <option value="<?= $i; ?>" <?= $i === $intervalStatus ? 'selected' : ''; ?>>
                                    Lapor tiap <?= $i; ?> dtk, offline setelah <?= $lib::batasOnline($i); ?> dtk</option>
                              <?php endforeach; ?>
                           </select>
                        </div>
                        <div class="nfc-bidang" id="barisKeepalive">
                           <label for="aturKeepalive">Keep-alive MQTT</label>
                           <select name="keepalive" id="aturKeepalive" class="nfc-pilih">
                              <?php foreach ($lib::PILIHAN_KEEPALIVE as $k) : ?>
                                 <option value="<?= $k; ?>" <?= $k === $keepalive ? 'selected' : ''; ?>>
                                    <?= $k; ?> dtk, offline diketahui sekitar <?= (int) ceil($k * 1.5); ?> dtk</option>
                              <?php endforeach; ?>
                           </select>
                        </div>
                        <p class="nfc-kecil mb-3">Diterapkan reader pada laporan berikutnya, tanpa menyentuh perangkat.
                           HTTP butuh firmware V1.16+, MQTT butuh V1.17+ dengan data broker terisi di web reader.
                           Firmware lama tetap lapor tiap 60 detik. Data absensi selalu dikirim lewat HTTPS.</p>
                        <button type="submit" class="nfc-tombol">Simpan</button>
                     </form>
                  <?php else : ?>
                     <p class="nfc-kecil">Pengaturan tampil setelah migrasi <code>AddMqttStatusReader</code> dijalankan.</p>
                  <?php endif; ?>
               </div>

               <div class="nfc-panel">
                  <div class="nfc-panel-kepala">
                     <div>
                        <h2>Alamat API</h2>
                        <p class="nfc-kecil">Isi di web reader.</p>
                     </div>
                     <span class="nfc-badge <?= $apiAktif ? 'ok' : 'bad'; ?>">API <?= $apiAktif ? 'aktif' : 'nonaktif'; ?></span>
                  </div>
                  <div class="nfc-api">
                     <span class="nfc-mono" id="apiUrl"><?= esc($apiUrl); ?></span>
                     <button type="button" class="nfc-tombol garis kecil" id="btnSalin" title="Salin alamat"><i class="material-icons">content_copy</i> Salin</button>
                  </div>
               </div>
            </div>
         </div>
      </section>
   </div>
</div>

<script>
   const kartuTerdaftar = <?= json_encode(array_column($siswaBerkartu, 'nama_siswa', 'uid_kartu'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
   const escHtml = (t) => $('<div>').text(t).html();
   const POLA_UID = /^[0-9A-F]{2}( [0-9A-F]{2}){3,9}$/;

   /* ---------- Form daftar: kartu + siswa ---------- */
   const pilihan = { uid: '', id: '', nama: '', kelas: '' };

   function normalisasiUid(teks) {
      const hex = String(teks).toUpperCase().replace(/[^0-9A-F]/g, '');
      return (hex.match(/.{1,2}/g) || []).join(' ');
   }

   function setUid(uid) {
      uid = normalisasiUid(uid);
      const valid = POLA_UID.test(uid);
      pilihan.uid = valid ? uid : '';
      $('#uidDaftar').val(pilihan.uid);
      const box = $('#uidBox').removeClass('ada dipakai');
      if (!valid) {
         $('#uidTampil').text('— — — —');
         $('#uidKet').removeClass('peringatan').text('Tempelkan kartu ke reader USB, atau pilih dari daftar kartu baru.');
      } else if (kartuTerdaftar[uid]) {
         box.addClass('dipakai');
         $('#uidTampil').text(uid);
         $('#uidKet').addClass('peringatan').html('Sudah terdaftar ke <b>' + escHtml(kartuTerdaftar[uid]) + '</b>. Lepas dulu jika ingin dipindahkan.');
      } else {
         box.addClass('ada');
         $('#uidTampil').text(uid);
         $('#uidKet').removeClass('peringatan').text('Kartu siap didaftarkan.');
         if (!pilihan.id) $('#cariSiswa').focus();
      }
      $('.nfc-baru li').each(function() {
         this.classList.toggle('dipilih', this.getAttribute('data-uid') === pilihan.uid);
      });
      perbaruiRingkasan();
   }

   /* ---------- Tab ---------- */
   function bukaTab(nama) {
      if (!document.getElementById('panel-' + nama)) nama = 'daftar';
      $('.nfc-tab').each(function() {
         const aktif = this.getAttribute('data-tab') === nama;
         this.classList.toggle('aktif', aktif);
         this.setAttribute('aria-selected', aktif);
      });
      $('.nfc-isi').each(function() { this.hidden = this.id !== 'panel-' + nama; });
      sessionStorage.setItem('nfcTab', nama); // tetap di tab yang sama sesudah form dikirim
   }

   function pilihSiswa(el) {
      $('.nfc-siswa').removeClass('dipilih');
      const $el = $(el).addClass('dipilih');
      pilihan.id = String($el.data('id'));
      pilihan.nama = $el.data('nama');
      pilihan.kelas = $el.data('kelas');
      $('#idSiswa').val(pilihan.id);
      perbaruiRingkasan();
   }

   /* Tampilkan siswa sesuai kelas terpilih dan kata pencarian */
   function saringSiswa() {
      const kelas = $('#kelasSiswa').val() || '';
      const q = String($('#cariSiswa').val() || '').toLowerCase().trim();
      const terlihatPerKelas = {};
      let ada = 0;
      $('.nfc-siswa').each(function() {
         const k = this.getAttribute('data-kelas');
         const cocok = (kelas === '' || k === kelas) && (q === '' || this.getAttribute('data-cari').includes(q));
         this.style.display = cocok ? '' : 'none';
         if (cocok) {
            ada++;
            terlihatPerKelas[k] = true;
         }
      });
      $('.nfc-grup').each(function() {
         this.style.display = terlihatPerKelas[this.getAttribute('data-grup')] ? '' : 'none';
      });
      $('#siswaTidakAda').toggle(ada === 0 && $('.nfc-siswa').length > 0);
   }

   /* Saring baris tabel menurut kata pencarian dan (khusus log) hasil tap */
   function saringTabel(tabel, kata, hasil, pesanKosong) {
      const q = String(kata || '').toLowerCase().trim();
      let ada = 0;
      $(tabel + ' tbody tr').each(function() {
         const cocok = (q === '' || this.getAttribute('data-cari').includes(q)) && (!hasil || this.getAttribute('data-hasil') === hasil);
         this.style.display = cocok ? '' : 'none';
         if (cocok) ada++;
      });
      $(pesanKosong).toggle(ada === 0);
   }

   /* ---------- Kartu baru ---------- */
   const dataBaru = { kunci: null, tap: {}, server: [], mqtt: {} }; // mqtt: UID -> kartu baru dari broker (belum sampai server)
   const UMUR_KARTU_MQTT = 15 * 60 * 1000; // kartu dari MQTT disimpan sementara maks 15 menit

   function tampilkanKartuBaru(listServer) {
      dataBaru.server = listServer;
      const sekarang = Date.now();
      const tambahan = Object.values(dataBaru.mqtt).filter((m) => sekarang - m.diterima < UMUR_KARTU_MQTT &&
         !kartuTerdaftar[m.uid] && !listServer.some((k) => k.uid === m.uid));
      const list = tambahan.concat(listServer);
      const kunci = JSON.stringify(list);
      if (kunci === dataBaru.kunci) return; // tidak berubah: daftar jangan digambar ulang
      const awal = dataBaru.kunci === null;
      const cetakan = document.getElementById('tplKartuBaru').content.firstElementChild;
      const daftar = $('#daftarBaru').empty();
      const tap = {};
      list.forEach((k) => {
         const li = $(cetakan.cloneNode(true)).attr('data-uid', k.uid)
            .toggleClass('dipilih', k.uid === pilihan.uid)
            .toggleClass('anyar', !awal && dataBaru.tap[k.uid] !== k.jumlah); // baru muncul / di-tap lagi
         li.find('b').text(k.uid);
         li.find('.isi span').text(k.waktu + ' · ' + k.perangkat + ' · ' + k.jumlah + '×');
         li.find('.uid-abaikan').val(k.uid);
         daftar.append(li);
         tap[k.uid] = k.jumlah;
      });
      dataBaru.kunci = kunci;
      dataBaru.tap = tap;

      const n = list.length;
      $('#baruKosong').prop('hidden', n > 0);
      $('#tabBaru').prop('hidden', n === 0).text(n);
      $('#statBaru').text(n);
      $('#statBaruKet').text(n ? 'Menunggu didaftarkan' : 'Tidak ada yang menunggu');
      $('#angkaBaru').toggleClass('perhatian', n > 0);
   }

   function perbaruiRingkasan() {
      const siap = pilihan.uid && pilihan.id && !kartuTerdaftar[pilihan.uid];
      $('#btnDaftar').prop('disabled', !siap);
      let teks;
      if (siap) teks = 'Kartu <b class="nfc-mono">' + pilihan.uid + '</b> → <b>' + escHtml(pilihan.nama) + '</b> (' + escHtml(pilihan.kelas) + ')';
      else if (!pilihan.uid && !pilihan.id) teks = 'Tap kartu dan pilih siswa untuk mendaftarkan.';
      else if (!pilihan.uid) teks = 'Siswa: <b>' + escHtml(pilihan.nama) + '</b>. Sekarang tap kartunya.';
      else if (kartuTerdaftar[pilihan.uid]) teks = 'Kartu ini sudah dipakai siswa lain. Tap kartu lain.';
      else teks = 'Kartu <b class="nfc-mono">' + pilihan.uid + '</b> terbaca. Sekarang pilih siswanya.';
      $('#ringkasan').html(teks);
   }

   /* ---------- Reader USB (Web Serial, firmware V1.4+) ----------
    * Perintah "daftar" membuat tap tidak dicatat sebagai absen dan UID dikirim
    * sebagai baris "UID:DE AD BE EF". Mode reader HANYA diubah lewat tombol di
    * halaman ini (atau tombol di reader): menyambungkan USB tidak mengubahnya.
    * Izin port diingat browser, jadi setelah form dikirim (halaman dimuat ulang)
    * reader tersambung kembali, dan mode daftar yang tadi diaktifkan lewat tombol
    * dipulihkan (membuka port bisa membuat ESP32 menyala ulang).
    */
   const usb = { port: null, reader: null, writer: null, pipa: null, aktif: false, daftar: false, menunggu: false,
      pulihkanSampai: 0, pewaktu: null, terakhir: [] };
   const JEDA_PULIH = 10000; // ms sesudah tersambung ulang; reader yang menyala ulang di luar ini dibiarkan

   function usbStatus(teks, keadaan) {
      $('#usbStatus').text(teks);
      $('#usbTitik').attr('class', 'nfc-titik' + (keadaan ? ' ' + keadaan : ''));
   }

   function usbCatatan(html, jenis) {
      $('#usbInfo').html(html ? '<div class="alert alert-' + jenis + ' nfc-catatan mb-0">' + html + '</div>' : '');
   }

   async function usbKirim(perintah) {
      if (usb.writer) await usb.writer.write(new TextEncoder().encode(perintah + '\n'));
   }

   /* ---------- Kirim form tanpa memuat ulang halaman (saat reader USB tersambung) ----------
    * Memuat ulang halaman menutup lalu membuka lagi port USB, dan sinyal DTR/RTS-nya
    * me-restart ESP32. Selama USB tersambung, daftar/lepas kartu dikirim lewat AJAX.
    */
   function tampilPesan(html, jenis) {
      const kotak = $('<div class="alert alert-' + jenis + ' nfc-catatan">').html(html);
      $('#pesanAksi').empty().append(kotak);
      if (jenis === 'success') setTimeout(() => kotak.fadeOut(400, () => kotak.remove()), 8000);
   }

   function kirimTanpaMuatUlang(form, berhasil) {
      const tombol = $(form).find('[type=submit]').prop('disabled', true);
      $.ajax({ url: form.action, method: 'POST', data: $(form).serialize(), dataType: 'json' })
         .done((r) => {
            tampilPesan(r.pesan, 'success');
            berhasil(r);
            if (mqttTersambung) kirimPerintah('_semua', 'siswa', ''); // reader langsung mengunduh daftar siswa terbaru
         })
         .fail((x) => {
            const pesan = x.responseJSON && x.responseJSON.pesan;
            tampilPesan(pesan || 'Gagal menyimpan (HTTP ' + x.status + '). Coba lagi.', 'danger');
         })
         .always(function() {
            const xhr = arguments[2] && arguments[2].getResponseHeader ? arguments[2] : arguments[0];
            const token = xhr && xhr.getResponseHeader ? xhr.getResponseHeader('X-CSRF-Refresh') : null;
            if (token) $('input[name="<?= csrf_token(); ?>"]').val(token);
            tombol.prop('disabled', false);
            perbaruiRingkasan();
         });
   }

   async function usbHubungkan(port, sambungUlang) {
      usb.port = port;
      await port.open({ baudRate: 115200 });
      // Lepas DTR/RTS supaya ESP32 tidak tertahan di mode reset. RTS dilepas lebih dulu:
      // pada rangkaian auto-reset ESP32, keadaan sesaat RTS=1 & DTR=0 menarik EN ke bawah
      // (ESP32 restart). Urutan RTS lalu DTR hanya melewati RTS=0 & DTR=1 (aman).
      try {
         await port.setSignals({ requestToSend: false });
         await port.setSignals({ dataTerminalReady: false });
      } catch (e) {}
      usb.writer = port.writable.getWriter();
      usb.aktif = true;
      usb.daftar = false;
      usb.menunggu = false;
      usb.terakhir = [];
      sessionStorage.setItem('nfcUsb', '1');
      $('#btnUsbTeks').text('Putuskan');
      usbTombolDaftar();
      usbBaca();
      if (sambungUlang && sessionStorage.getItem('nfcUsbDaftar') === '1') {
         usb.pulihkanSampai = Date.now() + JEDA_PULIH;
         usbStatus('Memulihkan mode daftar...', 'proses');
         usb.pewaktu = setTimeout(usbMintaDaftar, 1500);
      } else {
         sessionStorage.removeItem('nfcUsbDaftar');
         usb.pulihkanSampai = 0;
         usbStatus('Terhubung, mode reader tidak diubah', 'siap');
      }
   }

   function usbTombolDaftar() {
      $('#btnUsbDaftar').prop('hidden', !usb.aktif).toggleClass('garis', usb.daftar)
         .text(usb.daftar ? 'Matikan mode daftar' : 'Aktifkan mode daftar');
   }

   // Dipanggil hanya sesudah admin menekan tombol (atau memulihkan pilihan itu)
   function usbMintaDaftar() {
      if (!usb.aktif) return;
      clearTimeout(usb.pewaktu);
      usb.menunggu = true;
      usbStatus('Mengaktifkan mode daftar...', 'proses');
      usbKirim('daftar');
      usb.pewaktu = setTimeout(usbCekBalasan, 6000);
   }

   // Keadaan mode menurut balasan reader
   function usbAturMode(daftar) {
      clearTimeout(usb.pewaktu);
      usb.menunggu = false;
      usb.daftar = daftar;
      usbCatatan('');
      usbTombolDaftar();
      if (daftar) usbStatus('Mode daftar aktif, tempelkan kartu', 'siap');
      else usbStatus('Terhubung, reader dalam mode absen', 'siap');
   }

   async function usbBaca() {
      const dekoder = new TextDecoderStream();
      usb.pipa = usb.port.readable.pipeTo(dekoder.writable).catch(() => {});
      usb.reader = dekoder.readable.getReader();
      let sisa = '';
      try {
         while (usb.aktif) {
            const { value, done } = await usb.reader.read();
            if (done) break;
            sisa += value;
            let i;
            while ((i = sisa.indexOf('\n')) >= 0) {
               usbBaris(sisa.slice(0, i).trim());
               sisa = sisa.slice(i + 1);
            }
         }
      } catch (e) {
         if (usb.aktif) usbStatus('Koneksi terputus, cabut-colok kabel lalu hubungkan lagi', 'error');
      }
   }

   // Reader tidak membalas "MODE:DAFTAR": tampilkan data terakhir supaya penyebabnya terlihat
   function usbCekBalasan() {
      if (!usb.aktif || !usb.menunggu) return;
      usbKirim('daftar');
      const diterima = usb.terakhir.length
         ? '<pre class="mb-1 mt-1" style="white-space:pre-wrap;font-size:11px">' + escHtml(usb.terakhir.join('\n')) + '</pre>'
         : ' Tidak ada data dari port ini. ';
      usbCatatan('<b>Reader belum merespons.</b>' + diterima +
         'Pastikan firmware reader minimal V1.4, port yang dipilih adalah ESP32 (usbserial / CP210x / CH340), dan Serial Monitor Arduino tertutup.', 'warning');
      usbStatus('Belum ada balasan, mencoba lagi...', 'proses');
      usb.pewaktu = setTimeout(usbCekBalasan, 6000);
   }

   function usbBaris(baris) {
      if (baris) {
         usb.terakhir.push(baris);
         if (usb.terakhir.length > 8) usb.terakhir.shift();
      }
      if (baris.startsWith('STATUS:PN532_ERROR')) {
         usb.menunggu = false; // reader menjawab, masalahnya di modul PN532
         clearTimeout(usb.pewaktu);
         usbCatatan('<b>Modul PN532 tidak terdeteksi.</b> Periksa kabel & saklar DIP PN532, lalu cabut-colok daya. Detail ada di Serial Monitor.', 'danger');
         usbStatus('PN532 bermasalah', 'error');
      } else if (baris.startsWith('STATUS:SIAP')) { // reader baru menyala
         const daftar = baris.includes('MODE:DAFTAR');
         if (!daftar && Date.now() < usb.pulihkanSampai) usbMintaDaftar(); // menyala ulang karena port dibuka lagi
         else {
            if (!daftar) sessionStorage.removeItem('nfcUsbDaftar');
            usbAturMode(daftar);
         }
      } else if (baris.startsWith('MODE:DAFTAR')) {
         usbAturMode(true);
         if (baris.includes('diatur tetap')) usbCatatan('Mode daftar diatur tetap di web reader; ubah di Pengaturan reader atau tahan tombolnya 5 detik.', 'warning');
      } else if (baris.startsWith('MODE:NORMAL')) { // dimatikan dari tombol reader / web
         sessionStorage.removeItem('nfcUsbDaftar');
         usb.pulihkanSampai = 0;
         usbAturMode(false);
      } else if (baris.startsWith('UID:')) {
         if (!usb.daftar) usbAturMode(true); // UID hanya dikirim reader dalam mode daftar
         bukaTab('daftar'); // kartu di-tap saat sedang membuka tab lain
         setUid(baris.slice(4).trim());
      }
   }

   async function usbPutuskan() {
      usb.aktif = false;
      clearTimeout(usb.pewaktu);
      const diaktifkanDiSini = sessionStorage.getItem('nfcUsbDaftar') === '1';
      sessionStorage.removeItem('nfcUsb');
      sessionStorage.removeItem('nfcUsbDaftar');
      // mode daftar yang diaktifkan lewat tombol di sini dimatikan lagi; mode lain dibiarkan
      if (diaktifkanDiSini) try { await usbKirim('selesai'); } catch (e) {}
      try { await usb.reader.cancel(); } catch (e) {}
      try { await usb.pipa; } catch (e) {}
      try { usb.writer.releaseLock(); } catch (e) {}
      try { await usb.port.close(); } catch (e) {}
      usb.port = usb.reader = usb.writer = usb.pipa = null;
      usb.daftar = usb.menunggu = false;
      usbTombolDaftar();
      $('#btnUsbTeks').text('Hubungkan reader USB');
      usbStatus('Belum terhubung');
      usbCatatan('');
   }

   $(function() {
      $('.nfc [data-tab]').on('click', function() { bukaTab(this.getAttribute('data-tab')); });
      bukaTab(sessionStorage.getItem('nfcTab') || 'daftar');

      /* pilih siswa */
      $('#daftarSiswa').on('click', '.nfc-siswa', function() { pilihSiswa(this); })
         .on('keydown', '.nfc-siswa', function(e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pilihSiswa(this); }
         });

      /* filter kelas diingat, karena halaman dimuat ulang sesudah tiap pendaftaran */
      const kelasTersimpan = sessionStorage.getItem('nfcKelas');
      $('#kelasSiswa option').each(function() {
         if (this.value === kelasTersimpan) $('#kelasSiswa').val(this.value);
      });
      $('#kelasSiswa').on('change', function() {
         sessionStorage.setItem('nfcKelas', this.value);
         saringSiswa();
         $('#daftarSiswa').scrollTop(0);
      });
      saringSiswa();

      $('#cariSiswa').on('input', saringSiswa).on('keydown', function(e) {
         if (e.key === 'Enter') { // Enter = pilih hasil pertama
            e.preventDefault();
            const pertama = $('.nfc-siswa').filter(function() { return this.style.display !== 'none'; }).first();
            if (pertama.length) pilihSiswa(pertama[0]);
         }
      });

      /* kartu dari daftar "Kartu baru" (isinya diperbarui berkala) */
      tampilkanKartuBaru(<?= json_encode($kartuBaru, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
      /* kirim perintah ke reader lewat MQTT */
      $('#btnPerintah').on('click', function() {
         const tujuan = $('#perintahReader').val();
         const [perintah, nilai] = String($('#perintahJenis').val()).split('|');
         const label = $('#perintahJenis option:selected').text();
         const namaTujuan = $('#perintahReader option:selected').text();
         if (perintah === 'restart' && !confirm('Restart ' + namaTujuan + '? Reader berhenti sebentar (±10 detik).')) return;
         const terkirim = kirimPerintah(tujuan, perintah, nilai || '');
         $('#perintahStatus').text(terkirim ? '"' + label + '" dikirim ke ' + namaTujuan + '.' : 'Broker belum tersambung, perintah tidak terkirim.');
      });

      $('#daftarBaru').on('click', '.pilih-uid', function() {
         setUid($(this).closest('li').attr('data-uid'));
         const atas = $('#formDaftar').offset().top - 100;
         if ($(window).scrollTop() > atas) $('html, body').animate({ scrollTop: atas }, 200); // layar sempit
      });

      /* daftar & lepas kartu tanpa memuat ulang halaman selama reader USB tersambung */
      $('#formDaftar').on('submit', function(e) {
         if (!usb.aktif) return; // tanpa USB: kirim biasa
         e.preventDefault();
         const uid = pilihan.uid, id = pilihan.id;
         kirimTanpaMuatUlang(this, (r) => {
            kartuTerdaftar[uid] = r.nama;
            const el = $('.nfc-siswa').filter(function() { return this.getAttribute('data-id') === id; });
            const kelas = el.attr('data-kelas');
            el.remove();
            if (!$('.nfc-siswa').filter(function() { return this.getAttribute('data-kelas') === kelas; }).length) {
               $('.nfc-grup').filter(function() { return this.getAttribute('data-grup') === kelas; }).remove();
            }
            delete dataBaru.mqtt[uid];
            dataBaru.kunci = null;
            tampilkanKartuBaru(dataBaru.server.filter((k) => k.uid !== uid));
            pilihan.id = pilihan.nama = pilihan.kelas = '';
            $('#idSiswa').val('');
            setUid('');
            saringSiswa();
            const hitung = $('.nfc-tab[data-tab="kartu"] .nfc-hitung');
            hitung.text((parseInt(hitung.text(), 10) || 0) + 1);
         });
      });
      $(document).on('submit', 'form[action$="reader-nfc/lepas"]', function(e) {
         if (!usb.aktif || e.isDefaultPrevented()) return; // batal di dialog konfirmasi, atau tanpa USB
         e.preventDefault();
         const baris = $(this).closest('tr');
         kirimTanpaMuatUlang(this, () => {
            delete kartuTerdaftar[baris.find('.nfc-mono').text().trim()];
            baris.remove();
            const hitung = $('.nfc-tab[data-tab="kartu"] .nfc-hitung');
            hitung.text(Math.max(0, (parseInt(hitung.text(), 10) || 0) - 1));
         });
      });

      /* UID manual */
      $('#lnkManual').on('click', function() { $('#boxManual').toggle(); $('#uidManual').focus(); });
      $('#uidManual').on('input', function() { setUid(this.value); });

      /* salin alamat API */
      $('#btnSalin').on('click', function() {
         if (navigator.clipboard) navigator.clipboard.writeText($('#apiUrl').text().trim());
         const ikon = $(this).find('i').text('check');
         setTimeout(() => ikon.text('content_copy'), 1500);
      });

      /* filter kartu terdaftar */
      $('#cariBerkartu').on('input', function() {
         saringTabel('#tabelBerkartu', this.value, '', '#berkartuTidakAda');
      });

      /* filter log tap */
      $('#cariLog, #hasilLog').on('input change', function() {
         saringTabel('#tabelLog', $('#cariLog').val(), $('#hasilLog').val(), '#logTidakAda');
      });

      /* reader USB */
      if (!('serial' in navigator)) {
         $('#btnUsb').prop('disabled', true);
         usbStatus('Reader USB butuh Chrome/Edge di laptop/PC', 'error');
      } else {
         $('#btnUsb').on('click', async function() {
            if (usb.aktif) return usbPutuskan();
            try {
               await usbHubungkan(await navigator.serial.requestPort());
            } catch (e) {
               if (e.name !== 'NotFoundError') {
                  usbStatus('Gagal membuka port', 'error');
                  usbCatatan('Gagal membuka port: ' + escHtml(e.message) + '. Tutup Serial Monitor Arduino jika sedang terbuka.', 'danger');
               }
            }
         });
         $('#btnUsbDaftar').on('click', function() {
            if (!usb.daftar) {
               sessionStorage.setItem('nfcUsbDaftar', '1');
               usbMintaDaftar();
            } else {
               sessionStorage.removeItem('nfcUsbDaftar');
               usb.pulihkanSampai = 0;
               usbStatus('Mematikan mode daftar...', 'proses');
               usbKirim('selesai');
            }
         });
         // sambung ulang otomatis setelah halaman dimuat ulang (mis. sesudah Daftarkan)
         if (sessionStorage.getItem('nfcUsb') === '1') {
            navigator.serial.getPorts().then((ports) => {
               if (ports.length) usbHubungkan(ports[0], true).catch(() => sessionStorage.removeItem('nfcUsb'));
            });
         }
      }

      perbaruiRingkasan();

      /* pilihan keep-alive hanya relevan untuk MQTT */
      $('#aturMetode').on('change', function() {
         const mqttDipilih = this.value === 'mqtt';
         $('#barisKeepalive').toggle(mqttDipilih);
         $('#labelInterval').text(mqttDipilih ? 'Interval HTTP cadangan (bila broker putus)' : 'Interval HTTP');
      }).trigger('change');

      /* pustaka MQTT hanya dimuat bila mode MQTT dipakai */
      if (MQTT_CFG) {
         const skrip = document.createElement('script');
         skrip.src = '<?= base_url('assets/js/plugins/mqtt/mqtt.min.js'); ?>';
         skrip.onload = sambungBroker;
         skrip.onerror = () => statusBroker('Pustaka MQTT gagal dimuat, status memakai server', 'error');
         document.body.appendChild(skrip);
      }

      /* daftar reader + status online */
      if (document.getElementById('daftarReader')) {
         tampilkanReader(<?= json_encode($readers, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
         setInterval(() => tampilkanReader(dataReader.list), 1000); // perbarui "x detik lalu"
      }
      setInterval(muatStatus, 5000); // status reader & kartu baru dari server
   });

   /* ---------- Status reader ---------- */
   const MODE_LABEL = { otomatis: 'Otomatis', masuk: 'Masuk', pulang: 'Pulang', dzuhur: 'Dzuhur', ashar: 'Ashar', daftar: 'Daftar kartu' };
   const dataReader = { list: [], dimuat: Date.now() };

   function teksLalu(detik) {
      if (detik < 60) return detik + ' detik lalu';
      if (detik < 3600) return Math.floor(detik / 60) + ' menit lalu';
      if (detik < 86400) return Math.floor(detik / 3600) + ' jam lalu';
      return Math.floor(detik / 86400) + ' hari lalu';
   }

   function teksSinyal(rssi) {
      if (rssi === null || rssi === undefined || rssi === '' || +rssi === 0) return '–';
      rssi = +rssi;
      return (rssi >= -60 ? 'Kuat' : rssi >= -72 ? 'Sedang' : 'Lemah') + '<small>' + rssi + ' dBm</small>';
   }

   const RTC_LABEL = { ok: 'Normal', belum_set: 'Belum diset', tidak_ada: 'Tidak terdeteksi', nonaktif: 'Nonaktif' };
   const SUMBER_JAM = { ntp: 'Internet (NTP)', rtc: 'RTC', manual: 'Diset manual', belum: 'Belum diset' };
   const BATAS_SELISIH_RTC = 60; // detik

   // "2026-11-28 06:45:12" -> "28/11/2026 06:45:12"
   function teksWaktu(w) {
      const m = String(w).match(/^(\d{4})-(\d{2})-(\d{2}) (.+)$/);
      return m ? m[3] + '/' + m[2] + '/' + m[1] + ' ' + m[4] : w;
   }

   // Isi kotak "Jam RTC" pada kartu reader
   function isiRtc(r) {
      if (r.rtc === undefined) return '<small>Tampil setelah migrasi AddRtcNfcReader dijalankan</small>';
      if (!r.rtc) return '<small>Firmware belum mengirim info (perbarui ke V1.15+)</small>';
      const rinci = [];
      if (r.rtc_selisih !== null) {
         const s = +r.rtc_selisih;
         rinci.push(Math.abs(s) <= 2 ? 'cocok dengan server' : (s > 0 ? 'lebih cepat ' : 'terlambat ') + teksDurasi(Math.abs(s)));
      }
      if (r.sumber_jam) rinci.push('sumber jam: ' + escHtml(SUMBER_JAM[r.sumber_jam] || r.sumber_jam));
      return escHtml(RTC_LABEL[r.rtc] || r.rtc) + (r.rtc_waktu ? ' · ' + escHtml(teksWaktu(r.rtc_waktu)) : '') +
         (rinci.length ? '<small>' + rinci.join(' · ') + '</small>' : '');
   }

   /* ---------- MQTT: status dari broker, server tetap jadi cadangan ---------- */
   const MQTT_CFG = <?= json_encode($mqttWeb, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
   const MQTT_SEGAR = 90; // detik; reader mempublikasikan status tiap 30 detik
   const KUNCI_MQTT = ['versi', 'mode', 'ip', 'rssi', 'antrian', 'flash', 'siswa', 'pn532', 'jam_valid', 'rtc', 'sumber_jam', 'uptime'];

   // epoch (UTC) -> "2026-11-29 22:07:38" dalam WIB, sama dengan format rtc_waktu dari server
   function waktuWib(epoch) {
      const d = new Date((epoch + 7 * 3600) * 1000);
      const dua = (n) => String(n).padStart(2, '0');
      return d.getUTCFullYear() + '-' + dua(d.getUTCMonth() + 1) + '-' + dua(d.getUTCDate()) + ' ' +
         dua(d.getUTCHours()) + ':' + dua(d.getUTCMinutes()) + ':' + dua(d.getUTCSeconds());
   }
   const mqttData = {}; // nama reader -> { online, isi, waktu }
   let mqttTersambung = false;
   let mqttKlienWeb = null;
   const SISWA_BERUBAH = <?= $siswaBerubah ? 'true' : 'false'; ?>; // baru daftar/lepas kartu: beri tahu reader
   const HASIL_JS = {
      berhasil: ['Berhasil', 'ok'], sudah_absen: ['Sudah absen', 'info'], sudah_ada_status: ['Sudah ada status', 'info'],
      belum_masuk: ['Belum absen masuk', 'warn'], di_luar_jadwal: ['Di luar jadwal', 'warn'], tidak_terdaftar: ['Belum terdaftar', 'bad'],
      mode_daftar: ['Mode daftar', 'info'],
   };
   const JENIS_JS = { masuk: 'Masuk', dzuhur: 'Dzuhur', ashar: 'Ashar', pulang: 'Pulang' };

   function jamPendek(epoch) {
      const d = epoch > 1700000000 ? new Date(epoch * 1000) : new Date();
      const dua = (n) => String(n).padStart(2, '0');
      return dua(d.getDate()) + '/' + dua(d.getMonth() + 1) + ' ' + dua(d.getHours()) + ':' + dua(d.getMinutes());
   }

   // Pesan di topik .../tap: kejadian tap (dari reader) atau hasil olahan server (diteruskan reader)
   function terimaTap(topik, teks) {
      const reader = String(topik).split('/').slice(-2)[0];
      const isi = uraiPesan(teks);
      if (!isi.uid) return;
      const kunciTap = isi.uid + '|' + (isi.waktu || '');

      if (isi.hasil !== undefined) { // hasil dari server: perbarui baris log
         const tr = $('#tabelLog tbody tr').filter(function() { return $(this).attr('data-tap') === kunciTap; });
         const [teksHasil, warna] = HASIL_JS[isi.hasil] || [isi.hasil, 'info'];
         tr.find('.sel-hasil').html('<span class="nfc-badge ' + warna + '">' + escHtml(teksHasil) + '</span>');
         tr.find('.sel-jenis').text(JENIS_JS[isi.jenis] || '-');
         if (isi.nama) tr.find('.sel-nama').text(isi.nama);
         return;
      }

      const terdaftar = isi.terdaftar === '1';
      if (isi.daftar === '1') {
         // reader dalam mode daftar: UID langsung masuk ke form pendaftaran (tanpa kabel USB)
         setUid(isi.uid);
      }
      if (!terdaftar && !kartuTerdaftar[isi.uid]) {
         const lama = dataBaru.mqtt[isi.uid];
         dataBaru.mqtt[isi.uid] = { uid: isi.uid, waktu: jamPendek(+isi.waktu), perangkat: reader,
            jumlah: lama ? lama.jumlah + 1 : 1, diterima: Date.now() };
         tampilkanKartuBaru(dataBaru.server || []);
      }
      // duplikat tidak dikirim ke server; tap mode daftar hanya disimpan firmware V1.25+ (disimpan=1)
      if (isi.duplikat === '1' || (isi.daftar === '1' && isi.disimpan !== '1')) return;
      // tap mode daftar tidak punya balasan hasil dari reader, jadi hasilnya sudah bisa ditentukan di sini
      const hasilAwal = isi.daftar === '1' ? (terdaftar ? 'mode_daftar' : 'tidak_terdaftar') : '';
      const [teksAwal, warnaAwal] = HASIL_JS[hasilAwal] || ['Diterima (MQTT)', 'info'];

      const tbody = $('#tabelLog tbody');
      if (!tbody.length) return;
      const nama = isi.nama || '';
      const tr = $('<tr class="mqtt-baru">').attr('data-tap', kunciTap).attr('data-hasil', hasilAwal)
         .attr('data-cari', (nama + ' ' + isi.uid + ' ' + reader).toLowerCase());
      tr.append($('<td class="rapat">').text(jamPendek(+isi.waktu)));
      tr.append($('<td>').append($('<span class="sel-nama">').text(nama || isi.uid))
         .append(nama ? $('<div class="nfc-kecil nfc-mono">').text(isi.uid) : ''));
      tr.append($('<td>').text(reader).append(isi.mode && isi.mode !== 'otomatis' ? $('<div class="nfc-kecil">').text('mode ' + isi.mode) : ''));
      tr.append($('<td class="sel-jenis">').text('-'));
      tr.append($('<td class="sel-hasil">').html('<span class="nfc-badge ' + warnaAwal + '">' + teksAwal + '</span>'));
      tr.append($('<td class="rapat">'));
      tbody.prepend(tr);
      $('#logKosong').hide();
      $('#logIsi').show();
      // angka di tab "Log tap" dan kotak "Tap hari ini" ikut bertambah
      $('.nfc-tab[data-tab="log"] .nfc-hitung, #angkaTapHariIni').each(function() {
         $(this).text((parseInt($(this).text(), 10) || 0) + 1);
      });
   }

   // Isi pilihan reader tujuan perintah (hanya saat daftar nama berubah)
   let namaReaderPerintah = '';
   function isiPilihanReader(list) {
      const nama = list.map((r) => r.perangkat).sort();
      const kunci = nama.join('|');
      if (kunci === namaReaderPerintah) return;
      namaReaderPerintah = kunci;
      const pilih = $('#perintahReader');
      const sebelumnya = pilih.val();
      pilih.find('option:not([value="_semua"])').remove();
      nama.forEach((n) => pilih.append($('<option>').val(n).text(n)));
      if (sebelumnya && pilih.find('option').filter(function() { return this.value === sebelumnya; }).length) pilih.val(sebelumnya);
   }

   function kirimPerintah(tujuan, perintah, nilai) {
      if (!mqttKlienWeb || !mqttTersambung) return false;
      if (perintah === 'jam') nilai = String(Math.floor(Date.now() / 1000));
      const topik = MQTT_CFG.awal + '/' + tujuan + '/perintah';
      mqttKlienWeb.publish(topik, 'perintah=' + perintah + '\nnilai=' + nilai + '\n', { qos: 1, retain: false });
      return true;
   }

   // "kunci=nilai" per baris -> objek
   function uraiPesan(teks) {
      const isi = {};
      String(teks).split('\n').forEach((baris) => {
         const i = baris.indexOf('=');
         if (i > 0) isi[baris.slice(0, i)] = baris.slice(i + 1).trim();
      });
      return isi;
   }

   function terimaPesan(topik, teks, waktu) {
      const nama = String(topik).split('/').slice(-2)[0];
      if (!teks) delete mqttData[nama]; // dikosongkan reader saat beralih ke HTTP
      else {
         const isi = uraiPesan(teks);
         mqttData[nama] = { online: isi.online === '1', isi: isi, waktu: waktu };
      }
   }

   // Gabungkan data server (r) dengan pesan broker untuk reader tersebut
   function statusGabungan(r, lalu) {
      const server = { r: r, lalu: lalu, online: lalu <= (+r.batas), sumber: 'server' }; // batas mengikuti interval reader
      const m = mqttTersambung ? mqttData[r.perangkat] : null;
      if (!m || r.metode !== 'mqtt') return server;
      // reader sendiri melapor putus dari broker tetapi HTTP-nya jalan
      if (+r.mqtt_ok === 0 && server.online) return server;
      if (!m.online) return { r: r, lalu: lalu, online: false, sumber: 'broker' };
      const umur = Math.max(0, Math.floor((Date.now() - m.waktu) / 1000));
      if (umur > MQTT_SEGAR) return server;
      const gabung = Object.assign({}, r);
      KUNCI_MQTT.forEach((k) => { if (m.isi[k] !== undefined) gabung[k] = m.isi[k]; });
      // jam RTC dari pesan broker, dimajukan sebesar umur pesan agar terus berjalan di layar.
      // Selisih terhadap jam server tetap dari laporan HTTP (jam browser bisa saja meleset).
      const rtcEpoch = +m.isi.rtc_epoch;
      if (rtcEpoch > 1700000000 && rtcEpoch < 4102444800) gabung.rtc_waktu = waktuWib(rtcEpoch + umur);
      else if (m.isi.rtc !== undefined && m.isi.rtc !== 'ok') { gabung.rtc_waktu = null; gabung.rtc_selisih = null; }
      return { r: gabung, lalu: umur, online: true, sumber: 'mqtt' };
   }

   function statusBroker(teks, keadaan) {
      $('#brokerStatus').text(teks);
      $('#brokerTitik').attr('class', 'nfc-titik ' + keadaan);
   }

   function sambungBroker() {
      const klien = mqttKlienWeb = mqtt.connect(MQTT_CFG.url, {
         username: MQTT_CFG.username, password: MQTT_CFG.password,
         clientId: 'madinah-web-' + Math.random().toString(16).slice(2, 10),
         keepalive: 30, reconnectPeriod: 5000, clean: true,
      });
      klien.on('connect', () => {
         klien.subscribe([MQTT_CFG.topik, MQTT_CFG.topikTap], { qos: 1 }, (err, hasil) => {
            if (err || (hasil && hasil[0] && hasil[0].qos === 128)) {
               statusBroker('Broker menolak subscribe, periksa hak akses user web. Status memakai server.', 'error');
               return;
            }
            mqttTersambung = true;
            const tanpaTap = hasil && hasil[1] && hasil[1].qos === 128;
            statusBroker(tanpaTap ? 'Broker tersambung, tetapi user web belum boleh subscribe topik tap' : 'Broker MQTT tersambung', tanpaTap ? 'proses' : 'siap');
            $('#btnPerintah').prop('disabled', false);
            $('#perintahStatus').text('Pilih reader dan perintah, lalu klik Kirim.');
            if (SISWA_BERUBAH) kirimPerintah('_semua', 'siswa', ''); // reader langsung mengunduh daftar siswa terbaru
         });
      });
      klien.on('close', () => {
         mqttTersambung = false;
         $('#btnPerintah').prop('disabled', true);
         statusBroker('Broker MQTT terputus, status memakai server. Mencoba lagi...', 'error');
      });
      klien.on('error', (e) => statusBroker('Broker MQTT: ' + e.message, 'error'));
      klien.on('message', (topik, isi) => {
         if (String(topik).endsWith('/tap')) { terimaTap(topik, isi.toString()); return; }
         terimaPesan(topik, isi.toString(), Date.now());
         tampilkanReader(dataReader.list);
      });
   }

   // Lama aktif sejak reader terakhir menyala: "45 dtk", "12 mnt", "3 jam 5 mnt", "2 hari 4 jam"
   function teksDurasi(detik) {
      detik = Math.max(0, Math.floor(detik));
      if (detik < 60) return detik + ' dtk';
      if (detik < 3600) return Math.floor(detik / 60) + ' mnt';
      if (detik < 86400) return Math.floor(detik / 3600) + ' jam ' + Math.floor(detik % 3600 / 60) + ' mnt';
      return Math.floor(detik / 86400) + ' hari ' + Math.floor(detik % 86400 / 3600) + ' jam';
   }

   // Angka "Reader online" di ringkasan dan titik pada tab Reader
   function ringkasanReader(total, offline) {
      const ada = total > 0, beres = ada && !offline.length;
      $('#statReader').html(ada ? (total - offline.length) + ' <small>dari ' + total + '</small>' : '0');
      $('#statReaderKet').text(!ada ? 'Belum ada reader terhubung' : (beres ? 'Semua online' : 'Offline: ' + offline.join(', ')));
      $('#angkaReader').attr('class', 'nfc-angka' + (offline.length ? ' bahaya' : ''));
      $('#tabReaderTitik').attr('class', 'nfc-titik' + (!ada ? '' : beres ? ' siap' : ' error'));
   }

   function tampilkanReader(list) {
      if (list !== dataReader.list) { dataReader.list = list; dataReader.dimuat = Date.now(); }
      const tambahan = Math.floor((Date.now() - dataReader.dimuat) / 1000);
      const el = $('#daftarReader');
      if (!list.length) {
         el.html('<div class="nfc-panel nfc-kosong">Belum ada reader yang terhubung ke server.</div>');
         ringkasanReader(0, []);
         return;
      }
      const offline = [];
      el.html(list.map((baris) => {
         const s = statusGabungan(baris, (+baris.lalu) + tambahan);
         const r = s.r, on = s.online;
         if (!on) offline.push(r.perangkat);
         // uptime dikirim saat laporan; selama online ditambah waktu sejak laporan itu
         const aktif = (r.laporan && +r.uptime > 0) ? (+r.uptime) + (on ? Math.max(0, +s.lalu) : 0) : -1;
         const catatan = [];
         if (r.laporan && r.metode === 'mqtt' && +r.mqtt_ok === 0 && s.sumber === 'server') catatan.push('<span class="nfc-badge warn">MQTT belum tersambung, memakai HTTP</span>');
         if (on && aktif >= 0 && aktif < 600) catatan.push('<span class="nfc-badge info">Baru menyala / restart</span>');
         if (r.laporan && +r.pn532 === 0) catatan.push('<span class="nfc-badge bad">PN532 tidak terdeteksi</span>');
         if (r.laporan && +r.jam_valid === 0) catatan.push('<span class="nfc-badge warn">Jam belum diset</span>');
         if (r.laporan && r.rtc === 'tidak_ada') catatan.push('<span class="nfc-badge bad">RTC tidak terdeteksi</span>');
         if (r.laporan && r.rtc === 'belum_set') catatan.push('<span class="nfc-badge warn">RTC belum diset, cek baterai</span>');
         if (r.laporan && r.rtc === 'ok' && Math.abs(+r.rtc_selisih) > BATAS_SELISIH_RTC) catatan.push('<span class="nfc-badge warn">Jam RTC meleset</span>');
         if (r.laporan && +r.antrian > 0) catatan.push('<span class="nfc-badge warn">' + (+r.antrian) + ' data belum terkirim</span>');
         if (r.laporan && +r.flash >= 80) catatan.push('<span class="nfc-badge bad">Flash ' + (+r.flash) + '%</span>');

         const kabar = s.sumber === 'broker' ? 'Terputus dari broker' : (s.sumber === 'mqtt' ? 'MQTT · ' : 'Kabar terakhir ') + teksLalu(s.lalu);
         const kotak = (judul, isi, kelas) => '<div' + (kelas ? ' class="' + kelas + '"' : '') + '><dt>' + judul + '</dt><dd>' + isi + '</dd></div>';
         const metrik = r.laporan
            ? '<dl class="nfc-metrik">' +
               kotak('Mode', r.mode ? escHtml(MODE_LABEL[r.mode] || r.mode) : '–') +
               kotak('Sinyal WiFi', teksSinyal(r.rssi)) +
               kotak(on ? 'Aktif' : 'Sempat aktif', aktif >= 0 ? teksDurasi(aktif) : '–') +
               kotak('Belum terkirim', (+r.antrian)) +
               kotak('Siswa di reader', (+r.siswa)) +
               kotak('Flash terpakai', (+r.flash) + '%') +
               kotak('Firmware', r.versi ? 'V' + escHtml(r.versi) : '–') +
               kotak('Alamat IP', (r.ip ? escHtml(r.ip) : '–') + (+r.interval_status > 0 ? '<small>lapor tiap ' + (+r.interval_status) + ' dtk</small>' : ''), 'dua') +
               kotak('Jam RTC', isiRtc(r), 'lebar') +
               '</dl>'
            : '<p class="nfc-kecil mt-3">Firmware belum mengirim laporan status (perbarui ke V1.14+)</p>';
         return '<article class="nfc-reader' + (on ? '' : ' offline') + '">' +
            '<div class="nfc-reader-atas"><span class="nfc-titik ' + (on ? 'siap' : 'error') + '"></span>' +
            '<div class="nfc-reader-nama"><h3>' + escHtml(r.perangkat) + '</h3><span class="nfc-kecil">' + kabar + '</span></div>' +
            '<span class="nfc-badge ' + (on ? 'ok' : 'bad') + '">' + (on ? 'Online' : 'Offline') + '</span></div>' +
            (catatan.length ? '<div class="nfc-reader-peringatan">' + catatan.join('') + '</div>' : '') +
            metrik + '</article>';
      }).join(''));
      ringkasanReader(list.length, offline);
      if (document.getElementById('perintahReader')) isiPilihanReader(list);
   }

   function muatStatus() {
      fetch('<?= base_url('admin/reader-nfc/status'); ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
         .then((r) => r.ok ? r.json() : Promise.reject())
         .then((d) => {
            if (document.getElementById('daftarReader')) tampilkanReader(d.readers || []);
            if (d.kartuBaru) tampilkanKartuBaru(d.kartuBaru);
         })
         .catch(() => {});
   }
</script>
<?= $this->endSection() ?>
