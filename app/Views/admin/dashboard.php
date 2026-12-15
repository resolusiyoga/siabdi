<?= $this->extend('templates/admin_page_layout') ?>
<?= $this->section('content') ?>
<style>
    /* Dashboard lebih compact -- tema Material Dashboard default memberi
       margin-top & margin-bottom 30px ke setiap .card, jadi antar-card
       bisa berjarak sampai 60px. Dipersempit khusus di halaman ini saja
       lewat scope #dashboardPage, tema/halaman lain tidak terdampak. */
    #dashboardPage .row {
        margin-bottom: 4px;
    }

    #dashboardPage .card {
        margin-top: 0;
        margin-bottom: 20px;
    }

    /* Tema aslinya menarik header berwarna (card-header-primary/success/
       danger dkk, yang bukan tipe icon) naik -20px supaya "melayang" di
       atas kartu. Setelah margin antar-card dipersempit, tarikan ini
       jadi lebih besar dari sisa jarak yang ada sehingga kartu terlihat
       menabrak kartu di atasnya. Matikan efek melayang itu supaya
       jaraknya konsisten dengan kartu Jumlah Siswa/Kelas (tipe icon,
       yang memang tidak kena efek ini). */
    #dashboardPage .card [class*="card-header-"]:not(.card-header-icon):not(.card-header-text):not(.card-header-image) {
        margin-top: 0;
    }

    #dashboardPage .card-header {
        padding: 0.6rem 1rem;
    }

    #dashboardPage .card-body {
        padding: 1rem;
    }

    #dashboardPage .card-footer {
        padding: 0.6rem 1rem;
    }

    #dashboardPage .card-stats .card-header .card-category {
        margin-bottom: 0.15rem;
    }

    #dashboardPage .card-title {
        margin-bottom: 0.25rem;
    }

    #dashboardPage .row.text-center h4 {
        margin-bottom: 0.25rem;
    }

    #dashboardPage .row.text-center h3 {
        margin-bottom: 0;
    }

    /* Tombol Terapkan: gaya tema menggeser ikon ke bawah teks */
    #dashboardPage .tf-terapkan { display: inline-flex !important; align-items: center; justify-content: center; gap: 6px; margin: 0; }
    #dashboardPage .tf-terapkan .material-icons { position: static; margin: 0; font-size: 17px; line-height: 1; }

    /* ---------- Panel Absensi Siswa ---------- */
    .ab-panel { --hijau: #386C0B; --hijau-tua: #293F14; --jalur: #e4efd9; --teks: #1f2a18; --abu: #66705f; --garis: #e6ebe1;
        background: #fff; border-radius: 16px; box-shadow: 0 2px 14px rgba(41, 63, 20, .10); overflow: hidden; margin-bottom: 20px; color: var(--teks); }
    .ab-panel h4, .ab-panel p { margin: 0; }
    .ab-kepala { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px; padding: 20px 24px;
        background: linear-gradient(115deg, #46860f 0%, #386C0B 45%, #293F14 100%); color: #fff; }
    .ab-kepala h4 { font-size: 22px; font-weight: 600; line-height: 1.25; }
    .ab-kepala p { display: flex; align-items: center; gap: 6px; margin-top: 4px; font-size: 14px; opacity: .88; }
    .ab-kepala p .material-icons { font-size: 17px; }
    .ab-hadir { display: flex; align-items: center; gap: 14px; }
    .ab-cincin { width: 76px; height: 76px; border-radius: 50%; flex: none; display: flex; align-items: center; justify-content: center;
        background: radial-gradient(closest-side, #33600c 76%, transparent 78%), conic-gradient(#b8f07c calc(var(--persen) * 1%), rgba(255, 255, 255, .22) 0); }
    .ab-cincin span { font-size: 21px; font-weight: 700; }
    .ab-cincin small { font-size: 12px; font-weight: 500; }
    .ab-hadir-angka { font-size: 30px; font-weight: 700; line-height: 1.1; }
    .ab-hadir-angka small { font-size: 14px; font-weight: 400; opacity: .85; }
    .ab-hadir-ket { font-size: 13px; opacity: .88; }

    .ab-sesi { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; padding: 20px 24px; }
    .ab-kotak { border: 1px solid var(--garis); border-radius: 14px; padding: 14px 16px; background: linear-gradient(180deg, #fbfdf9, #fff);
        transition: transform .15s, box-shadow .15s; min-width: 0; }
    .ab-kotak:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(41, 63, 20, .10); }
    .ab-kotak-atas { display: flex; align-items: center; gap: 10px; }
    .ab-ikon { width: 38px; height: 38px; border-radius: 11px; display: flex; align-items: center; justify-content: center; flex: none; background: var(--hijau); color: #fff; }
    .ab-ikon .material-icons { font-size: 21px; }
    .ab-nama { font-size: 15px; font-weight: 600; flex: 1; min-width: 0; }
    .ab-persen { font-size: 12px; font-weight: 700; color: var(--hijau-tua); background: var(--jalur); border-radius: 20px; padding: 2px 9px; }
    .ab-angka { font-size: 38px; font-weight: 700; line-height: 1.15; margin: 10px 0 8px; }
    .ab-angka small { font-size: 13px; font-weight: 400; color: var(--abu); white-space: nowrap; }
    .ab-batang { height: 8px; border-radius: 8px; background: var(--jalur); overflow: hidden; }
    .ab-batang span { display: block; height: 100%; border-radius: 8px; background: var(--hijau); animation: abIsi .8s ease-out; }
    @keyframes abIsi { from { width: 0; } }
    .ab-ket { display: flex; align-items: center; gap: 4px; margin-top: 8px; font-size: 13px; color: var(--abu); }
    .ab-ket.sisa { color: var(--teks); font-weight: 500; }
    .ab-ket.lengkap { color: #006c10; font-weight: 600; }
    .ab-ket .material-icons { font-size: 17px; }
    .ab-kotak.kosong { background: #fafbf9; }
    .ab-kotak.kosong .ab-ikon { background: var(--jalur); color: var(--hijau); }
    .ab-kotak.kosong .ab-angka { color: #9aa393; }

    .ab-status { display: flex; flex-wrap: wrap; gap: 10px; padding: 14px 24px 18px; border-top: 1px solid var(--garis); }
    .ab-chip { display: flex; align-items: center; gap: 8px; border: 1px solid var(--garis); border-radius: 30px; padding: 7px 16px 7px 12px; font-size: 14px; }
    .ab-chip .material-icons { font-size: 20px; }
    .ab-chip b { font-size: 17px; font-weight: 700; }
    .ab-terlambat { margin-left: auto; color: var(--teks); padding-right: 8px; transition: background .15s, border-color .15s; }
    .ab-terlambat > .material-icons:first-child { color: #d9622b; }
    .ab-terlambat.ada { background: #fff3ec; border-color: #f6c3a8; }
    .ab-terlambat:hover, .ab-terlambat:focus { color: var(--teks); background: #ffe8db; border-color: #f18a59; text-decoration: none; }
    .ab-terlambat .ab-panah { color: var(--abu); }

    @media (max-width: 1199px) {
        .ab-sesi { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 575px) {
        .ab-kepala, .ab-sesi, .ab-status { padding-left: 14px; padding-right: 14px; }
        .ab-sesi { gap: 10px; }
        .ab-kotak { padding: 12px; }
        .ab-ikon { width: 32px; height: 32px; border-radius: 9px; }
        .ab-ikon .material-icons { font-size: 18px; }
        .ab-persen { display: none; }
        .ab-angka { font-size: 30px; }
        .ab-angka small { display: block; }
        .ab-status { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ab-chip b { margin-left: auto; }
        .ab-terlambat { grid-column: 1 / -1; margin-left: 0; }
    }
    /* ---------- Grafik kehadiran harian ---------- */
    .gr-panel { background: #fff; border-radius: 16px; box-shadow: 0 2px 14px rgba(41, 63, 20, .10); padding: 20px 24px 14px; margin-bottom: 20px; color: #1f2a18; }
    .gr-panel h4, .gr-panel p { margin: 0; }
    .gr-kepala { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 12px; }
    .gr-kepala h4 { font-size: 19px; font-weight: 600; }
    .gr-kepala p { font-size: 13px; color: #66705f; margin-top: 2px; }
    .gr-rata { text-align: right; }
    .gr-rata b { display: block; font-size: 28px; font-weight: 700; line-height: 1.1; }
    .gr-rata span { font-size: 12px; color: #66705f; }
    .gr-legenda { display: flex; gap: 18px; margin: 14px 0 4px; font-size: 13px; color: #4b5545; }
    .gr-legenda i { display: inline-block; width: 12px; height: 12px; border-radius: 3px; margin-right: 6px; vertical-align: -1px; }
    .gr-legenda .hadir { background: #386C0B; }
    .gr-legenda .tidak { background: #e4efd9; }
    .gr-legenda .garis { width: 18px; height: 3px; border-radius: 3px; background: #eb6834; vertical-align: 3px; }
    .gr-legenda .material-icons { width: auto; height: auto; font-size: 16px; margin-right: 4px; vertical-align: -3px; }
    .gr-batang { --jarak: 6px; display: flex; align-items: flex-end; gap: var(--jarak); list-style: none; margin: 0; padding: 0; }
    .gr-batang li { position: relative; flex: 1 1 0; min-width: 0; }
    .gr-batang a { display: flex; flex-direction: column; align-items: center; padding: 6px 0; border-radius: 10px; color: #1f2a18; text-decoration: none; }
    .gr-batang a:hover, .gr-batang a:focus-visible { background: #f5f8f2; color: #1f2a18; text-decoration: none; }
    .gr-batang a:focus-visible { outline: 2px solid #386C0B; }
    .gr-nilai { font-size: 18px; font-weight: 700; line-height: 1.2; margin-bottom: 10px; }
    .gr-area { position: relative; display: flex; justify-content: center; width: 100%; height: 200px; }
    .gr-jalur { display: flex; flex-direction: column; justify-content: flex-end; width: 100%; max-width: 52px; height: 100%; background: #e4efd9; border-radius: 6px 6px 2px 2px; overflow: hidden; }
    .gr-isi { display: block; width: 100%; background: #386C0B; border-radius: 4px 4px 0 0; animation: grNaik .7s ease-out; }
    @keyframes grNaik { from { height: 0; } }
    /* persentase di dalam batang, sedikit di bawah puncak agar tidak tertutup titik garis */
    .gr-persen { position: absolute; left: 50%; transform: translate(-50%, calc(100% + 7px)); color: #fff; font-size: 12px; font-weight: 700; line-height: 1; white-space: nowrap; }
    .gr-persen.luar { transform: translate(-50%, -9px); color: #1f2a18; }
    /* garis dari puncak batang ini ke puncak batang berikutnya: selebar satu kolom + jaraknya */
    .gr-garis { position: absolute; top: 0; left: 50%; width: calc(100% + var(--jarak)); height: 100%; overflow: visible; z-index: 2; pointer-events: none; animation: grMuncul .4s ease-out .6s backwards; }
    .gr-garis line { stroke: #eb6834; stroke-width: 2.5; stroke-linecap: round; }
    .gr-simpul { position: absolute; left: 50%; width: 11px; height: 11px; border-radius: 50%; background: #eb6834; border: 2px solid #fff; transform: translate(-50%, 50%); z-index: 3; animation: grMuncul .4s ease-out .6s backwards; }
    @keyframes grMuncul { from { opacity: 0; } }
    .gr-hari { margin-top: 8px; font-size: 13px; font-weight: 600; white-space: nowrap; }
    .gr-tanggal { font-size: 12px; color: #66705f; white-space: nowrap; }
    .gr-tidak .material-icons { font-size: 14px; margin-right: 2px; vertical-align: -2px; }
    .gr-tidak { margin-top: 4px; font-size: 13px; font-weight: 600; color: #4b5545; background: #f1f3ee; border-radius: 20px; padding: 1px 8px; white-space: nowrap; }
    .gr-batang li.hari-ini a { background: #f5f8f2; }
    .gr-batang li.kosong .gr-nilai, .gr-batang li.kosong .gr-tidak { color: #9aa393; font-weight: 500; }
    .gr-tip { position: absolute; left: 50%; top: 40px; transform: translateX(-50%); z-index: 5; width: 178px; padding: 10px 12px; border-radius: 10px;
        background: #1f2a18; color: #fff; font-size: 12px; box-shadow: 0 8px 22px rgba(0, 0, 0, .22); pointer-events: none; display: none; }
    .gr-tip b { display: block; margin-bottom: 4px; }
    .gr-tip span { display: flex; justify-content: space-between; gap: 8px; }
    .gr-tip em { font-style: normal; font-weight: 700; }
    .gr-batang li:hover .gr-tip, .gr-batang li:focus-within .gr-tip { display: block; }
    /* tooltip kolom paling tepi tidak keluar dari kartu */
    .gr-batang li:nth-child(-n+3) .gr-tip { left: 0; right: auto; transform: none; }
    .gr-batang li:nth-last-child(-n+3) .gr-tip { left: auto; right: 0; transform: none; }
    .gr-alat { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; margin: 14px 0 4px; }
    .gr-alat .gr-legenda { margin: 0; flex-wrap: wrap; }
    .gr-pilihan { display: flex; border: 1px solid #cfdcc3; border-radius: 30px; overflow: hidden; }
    .gr-pilihan a { padding: 5px 14px; font-size: 13px; font-weight: 600; color: #386C0B; text-decoration: none; }
    .gr-pilihan a + a { border-left: 1px solid #cfdcc3; }
    .gr-pilihan a:hover { background: #f1f6ec; color: #293F14; text-decoration: none; }
    .gr-pilihan a.aktif { background: #386C0B; color: #fff; }
    .gr-info { display: flex; align-items: flex-start; gap: 8px; margin-top: 12px; padding: 8px 12px; border-radius: 10px; background: #eef4fd; color: #1f3a66; font-size: 13px; }
    .gr-info .material-icons { font-size: 18px; color: #2a6fdb; flex: none; }
    .gr-nihil { text-align: center; color: #66705f; padding: 30px 0; }
    .gr-gulir { overflow-x: auto; }
    /* banyak hari: kolom dirapatkan, digulir bila tidak muat */
    .gr-batang.padat { --jarak: 2px; }
    .gr-batang.padat li { flex: 1 0 40px; }
    .gr-batang.padat .gr-nilai { font-size: 13px; }
    .gr-batang.padat .gr-persen { font-size: 10px; }
    .gr-batang.padat .gr-simpul { width: 9px; height: 9px; }
    .gr-batang.padat .gr-hari, .gr-batang.padat .gr-tanggal, .gr-batang.padat .gr-tidak { font-size: 10px; }
    .gr-batang.padat .gr-tidak { padding: 1px 4px; }
    .gr-batang.padat .gr-tidak .material-icons { display: none; }
    .gr-kaki { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #e6ebe1; font-size: 13px; color: #66705f; }
    .gr-kaki a { font-weight: 600; }
    .gr-kaki .material-icons { font-size: 17px; vertical-align: text-bottom; }
    @media (max-width: 575px) {
        .gr-panel { padding-left: 10px; padding-right: 10px; }
        .gr-rata { text-align: left; }
        .gr-rata b, .gr-rata span { display: inline; }
        .gr-rata b { margin-right: 6px; }
        .gr-tidak .material-icons { font-size: 11px; margin-right: 1px; }
        .gr-batang { --jarak: 2px; }
        .gr-persen { font-size: 9px; }
        .gr-area { height: 160px; }
        .gr-nilai { font-size: 14px; }
        .gr-jalur { max-width: 34px; }
        .gr-hari, .gr-tanggal, .gr-tidak { font-size: 10px; }
        .gr-tidak { padding: 1px 4px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .gr-isi, .gr-garis, .gr-simpul { animation: none; }
        .ab-batang span { animation: none; }
        .ab-kotak { transition: none; }
    }
</style>
<div class="content" id="dashboardPage">
    <div class="container-fluid">
        <!-- REKAP JUMLAH DATA -->
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-header card-header-primary card-header-icon">
                        <div class="card-icon">
                            <a href="<?= base_url('admin/siswa'); ?>" class="text-white">
                                <i class="material-icons">person</i>
                            </a>
                        </div>
                        <p class="card-category">Jumlah siswa</p>
                        <h3 class="card-title"><?= count($siswa); ?></h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="material-icons text-primary">check</i>
                            Terdaftar
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-header card-header-success card-header-icon">
                        <div class="card-icon">
                            <a href="<?= base_url('admin/guru'); ?>" class="text-white">
                                <i class="material-icons">person_4</i>
                            </a>
                        </div>
                        <p class="card-category">Jumlah guru</p>
                        <h3 class="card-title"><?= count($guru); ?></h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="material-icons text-success">check</i>
                            Terdaftar
                        </div>
                    </div>
                </div>
            </div> -->
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-header card-header-info card-header-icon">
                        <div class="card-icon">
                            <a href="<?= base_url('admin/kelas'); ?>" class="text-white">
                                <i class="material-icons">home</i>
                            </a>
                        </div>
                        <p class="card-category">Jumlah kelas</p>
                        <h3 class="card-title"><?= count($kelas); ?></h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="material-icons">home</i>
                            <?= $generalSettings->school_name; ?>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card card-stats">
                    <div class="card-header card-header-danger card-header-icon">
                        <div class="card-icon">
                            <a href="<?= base_url('admin/petugas'); ?>" class="text-white">
                                <i class="material-icons">settings</i>
                            </a>
                        </div>
                        <p class="card-category">Jumlah petugas</p>
                        <h3 class="card-title"><?= count($petugas); ?></h3>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="material-icons">person</i>
                            Petugas dan Administrator
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
        <!-- TIMEFRAME: kontrol tanggal/rentang data yang ditampilkan -->
        <div class="row">
            <div class="col-md-12">
                <div class="card" style="border-left:4px solid #4caf50;">
                    <div class="card-body" style="display:flex !important; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:16px; padding:16px 24px;">
                        <div style="display:flex !important; align-items:center; gap:10px; flex-shrink:0;">
                            <i class="material-icons text-success">event</i>
                            <div>
                                <div class="small text-muted" style="line-height:1.1;">Menampilkan data untuk</div>
                                <b><?= esc($labelPeriode); ?></b>
                            </div>
                        </div>

                        <form id="formTimeframe" method="get" style="display:flex !important; flex-wrap:wrap; align-items:center; gap:10px; margin:0;">
                            <input type="hidden" name="mode" id="inputMode" value="<?= esc($timeframeMode); ?>">
                            <input type="hidden" name="grafik" value="<?= (int) $grafikHari; ?>">

                            <div class="btn-group" role="group" style="display:flex !important;">
                                <button type="button" class="btn btn-sm <?= $timeframeMode === 'single' ? 'btn-success' : 'btn-outline-success'; ?>" onclick="pilihModeTimeframe('single')">Tanggal</button>
                                <button type="button" class="btn btn-sm <?= $timeframeMode === 'range' ? 'btn-success' : 'btn-outline-success'; ?>" onclick="pilihModeTimeframe('range')">Rentang</button>
                            </div>

                            <div id="blokTanggalTunggal" style="display:<?= $timeframeMode === 'single' ? 'flex' : 'none'; ?> !important; align-items:center; gap:6px;">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="geserTanggal(-1)" title="Hari sebelumnya" aria-label="Hari sebelumnya">
                                    <i class="material-icons">chevron_left</i>
                                </button>
                                <input type="date" class="form-control form-control-sm" name="tanggal" id="inputTanggal"
                                    value="<?= esc($tanggalPilihan); ?>" max="<?= esc($hariIni); ?>"
                                    onchange="document.getElementById('formTimeframe').submit()">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="geserTanggal(1)" title="Hari berikutnya" aria-label="Hari berikutnya"
                                    <?= $tanggalPilihan >= $hariIni ? 'disabled' : ''; ?>>
                                    <i class="material-icons">chevron_right</i>
                                </button>
                                <?php if ($tanggalPilihan !== $hariIni) : ?>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="kembaliHariIni()">Hari ini</button>
                                <?php endif; ?>
                            </div>

                            <div id="blokRentang" style="display:<?= $timeframeMode === 'range' ? 'flex' : 'none'; ?> !important; align-items:center; gap:6px;">
                                <label class="mb-0 small text-muted">Dari</label>
                                <input type="date" class="form-control form-control-sm" name="mulai" value="<?= esc($mulaiPilihan); ?>" max="<?= esc($hariIni); ?>">
                                <label class="mb-0 small text-muted">Sampai</label>
                                <input type="date" class="form-control form-control-sm" name="akhir" value="<?= esc($akhirPilihan); ?>" max="<?= esc($hariIni); ?>">
                                <button type="submit" class="btn btn-sm btn-success tf-terapkan">
                                    <i class="material-icons">check</i> Terapkan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <?php
                $hadir = $jumlahKehadiranSiswa['hadir'];
                // rentang tanggal: angka dihitung per catatan (siswa x hari), bukan per siswa
                $totalAbsen = $timeframeRentang ? array_sum($jumlahKehadiranSiswa) : count($siswa);
                $satuan = $timeframeRentang ? 'catatan' : 'siswa';
                // dibulatkan ke bawah: 100% hanya bila benar-benar semua
                $persen = fn($n, $dari) => $dari > 0 ? min(100, (int) floor($n / $dari * 100)) : 0;
                $sesi = [
                    ['Masuk', 'login', $jumlahSudahAbsen['masuk'], $totalAbsen, $satuan, 'masuk'],
                    ['Dzuhur', 'wb_sunny', $jumlahSudahAbsen['dzuhur'], $hadir, 'hadir', 'absen'],
                    ['Ashar', 'wb_twilight', $jumlahSudahAbsen['ashar'], $hadir, 'hadir', 'absen'],
                    ['Pulang', 'logout', $jumlahSudahAbsen['pulang'], $hadir, 'hadir', 'pulang'],
                ];
                $status = [
                    ['Hadir', 'check_circle', $hadir, '#0aac23'],
                    ['Sakit', 'healing', $jumlahKehadiranSiswa['sakit'], '#e39b00'],
                    ['Izin', 'event_note', $jumlahKehadiranSiswa['izin'], '#2a6fdb'],
                    ['Alfa', 'cancel', $jumlahKehadiranSiswa['alfa'], '#dc3c3d'],
                ];
                $persenHadir = $persen($hadir, $totalAbsen);
                ?>
                <section class="ab-panel" aria-labelledby="abJudul">
                    <header class="ab-kepala">
                        <div>
                            <h4 id="abJudul">Absensi Siswa</h4>
                            <p><i class="material-icons">event</i> <?= esc($labelPeriode); ?></p>
                        </div>
                        <div class="ab-hadir">
                            <div class="ab-cincin" style="--persen:<?= $persenHadir; ?>" role="img" aria-label="Kehadiran <?= $persenHadir; ?> persen">
                                <span><?= $persenHadir; ?><small>%</small></span>
                            </div>
                            <div>
                                <div class="ab-hadir-angka"><?= $hadir; ?> <small>dari <?= $totalAbsen; ?> <?= $satuan; ?></small></div>
                                <div class="ab-hadir-ket">hadir</div>
                            </div>
                        </div>
                    </header>

                    <div class="ab-sesi">
                        <?php foreach ($sesi as [$nama, $ikon, $jumlah, $dari, $dasar, $kata]) : ?>
                            <?php
                            $p = $persen($jumlah, $dari);
                            $sisa = max(0, $dari - $jumlah);
                            if ($dari === 0) [$ket, $jenis] = ['Belum ada data', 'netral'];
                            elseif ($sisa === 0) [$ket, $jenis] = ['Semua sudah ' . $kata, 'lengkap'];
                            elseif ($jumlah === 0) [$ket, $jenis] = ['Belum ada yang ' . $kata, 'netral'];
                            else [$ket, $jenis] = [$sisa . ' belum ' . $kata, 'sisa'];
                            ?>
                            <article class="ab-kotak <?= $jumlah === 0 ? 'kosong' : ''; ?>">
                                <div class="ab-kotak-atas">
                                    <span class="ab-ikon"><i class="material-icons"><?= $ikon; ?></i></span>
                                    <span class="ab-nama"><?= $nama; ?></span>
                                    <span class="ab-persen"><?= $p; ?>%</span>
                                </div>
                                <div class="ab-angka"><?= $jumlah; ?> <small>/ <?= $dari; ?> <?= $dasar; ?></small></div>
                                <div class="ab-batang" role="progressbar" aria-label="Absen <?= $nama; ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $p; ?>">
                                    <span style="width:<?= $p; ?>%"></span>
                                </div>
                                <div class="ab-ket <?= $jenis; ?>">
                                    <?php if ($jenis === 'lengkap') : ?><i class="material-icons">done_all</i><?php endif; ?>
                                    <?= $ket; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <footer class="ab-status">
                        <?php foreach ($status as [$nama, $ikon, $jumlah, $warna]) : ?>
                            <div class="ab-chip">
                                <i class="material-icons" style="color:<?= $warna; ?>"><?= $ikon; ?></i>
                                <span><?= $nama; ?></span>
                                <b><?= $jumlah; ?></b>
                            </div>
                        <?php endforeach; ?>
                        <a class="ab-chip ab-terlambat <?= $jumlahTerlambatSiswa > 0 ? 'ada' : ''; ?>" href="<?= base_url('admin/absen-siswa/terlambat'); ?>" title="Lihat daftar siswa terlambat">
                            <i class="material-icons">alarm</i>
                            <span>Terlambat</span>
                            <b><?= $jumlahTerlambatSiswa; ?></b>
                            <i class="material-icons ab-panah">chevron_right</i>
                        </a>
                    </footer>
                </section>
            </div>
            <!-- <div class="col-md-6">
                <div class="card">
                    <div class="card-header card-header-success">
                        <h4 class="card-title"><b>Absensi Guru Hari Ini</b></h4>
                        <p class="card-category"><?= $dateNow; ?></p>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <h4 class="text-success"><b>Hadir</b></h4>
                                <h3><?= $jumlahKehadiranGuru['hadir']; ?></h3>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-warning"><b>Sakit</b></h4>
                                <h3><?= $jumlahKehadiranGuru['sakit']; ?></h3>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-info"><b>Izin</b></h4>
                                <h3><?= $jumlahKehadiranGuru['izin']; ?></h3>
                            </div>
                            <div class="col-md-3">
                                <h4 class="text-danger"><b>Alfa</b></h4>
                                <h3><?= $jumlahKehadiranGuru['alfa']; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
        <!-- 10 SISWA DATANG TERCEPAT & TERLAMBAT -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header card-header-success">
                        <h4 class="card-title" style="display:flex !important; align-items:center; gap:8px;">
                            <i class="material-icons">bolt</i> <b>Siswa Datang Tercepat</b>
                        </h4>
                        <p class="card-category"><?= esc($labelPeriode); ?></p>
                    </div>
                    <div class="card-body p-0" style="height:360px; overflow-y:auto;">
                        <?php if (!empty($siswaTercepat)) : ?>
                            <ul class="list-group list-group-flush" style="display:block !important;">
                                <?php foreach ($siswaTercepat as $i => $s) : ?>
                                    <li class="list-group-item" style="display:flex !important; align-items:center !important; width:100% !important; gap:14px;">
                                        <span style="flex:0 0 20px; color:#9a9a9a; font-weight:600; text-align:right;"><?= $i + 1; ?></span>
                                        <?php if (!empty($s['foto'])) : ?>
                                            <img src="<?= esc($s['foto']); ?>" alt="" style="flex:0 0 44px; width:44px; height:44px; border-radius:50%; object-fit:cover;">
                                        <?php else : ?>
                                            <span style="flex:0 0 44px; width:44px; height:44px; border-radius:50%; background:#f1f1f1; display:flex !important; align-items:center; justify-content:center;">
                                                <i class="material-icons text-muted">person</i>
                                            </span>
                                        <?php endif; ?>
                                        <div style="flex:1 1 auto; min-width:0;">
                                            <div style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><b><?= esc($s['nama_siswa']); ?></b></div>
                                            <small class="text-muted">
                                                <?= labelKelas($s['kelas'] ?? null, $s['jurusan'] ?? null); ?>
                                                <?php if ($timeframeRentang && !empty($s['tanggal'])) : ?>
                                                    &middot; <?= date('d/m', strtotime($s['tanggal'])); ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <div class="text-success" style="flex:0 0 110px; display:flex !important; align-items:center; justify-content:flex-end; gap:4px; white-space:nowrap; font-weight:700;">
                                            <i class="material-icons" style="font-size:16px;">schedule</i>
                                            <?= esc($s['jam_masuk']); ?>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <div style="display:flex !important; align-items:center; justify-content:center; height:100%; text-align:center; padding:0 24px;">
                                <div class="text-muted">
                                    <i class="material-icons" style="font-size:40px; opacity:.5;">schedule</i>
                                    <p class="mb-0 mt-2">Belum ada siswa yang absen masuk pada periode ini</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header card-header-danger" style="display:flex !important; align-items:flex-start; justify-content:space-between; gap:12px;">
                        <div>
                            <h4 class="card-title" style="display:flex !important; align-items:center; gap:8px;">
                                <i class="material-icons">warning</i> <b>Siswa Terlambat</b>
                            </h4>
                            <p class="card-category"><?= esc($labelPeriode); ?></p>
                        </div>
                        <a href="<?= base_url('admin/absen-siswa/terlambat'); ?>" class="btn btn-danger btn-sm" style="margin-top:2px; white-space:nowrap;">
                            Lihat Semua<?= $jumlahTerlambatSiswa > 10 ? " ({$jumlahTerlambatSiswa})" : ''; ?>
                        </a>
                    </div>
                    <div class="card-body p-0" style="height:360px; overflow-y:auto;">
                        <?php if (!empty($siswaTerlambat)) : ?>
                            <ul class="list-group list-group-flush" style="display:block !important;">
                                <?php foreach ($siswaTerlambat as $i => $s) : ?>
                                    <li class="list-group-item" style="display:flex !important; align-items:center !important; width:100% !important; gap:14px;">
                                        <span style="flex:0 0 20px; color:#9a9a9a; font-weight:600; text-align:right;"><?= $i + 1; ?></span>
                                        <?php if (!empty($s['foto'])) : ?>
                                            <img src="<?= esc($s['foto']); ?>" alt="" style="flex:0 0 44px; width:44px; height:44px; border-radius:50%; object-fit:cover;">
                                        <?php else : ?>
                                            <span style="flex:0 0 44px; width:44px; height:44px; border-radius:50%; background:#f1f1f1; display:flex !important; align-items:center; justify-content:center;">
                                                <i class="material-icons text-muted">person</i>
                                            </span>
                                        <?php endif; ?>
                                        <div style="flex:1 1 auto; min-width:0;">
                                            <div style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><b><?= esc($s['nama_siswa']); ?></b></div>
                                            <small class="text-muted">
                                                <?= labelKelas($s['kelas'] ?? null, $s['jurusan'] ?? null); ?>
                                                <?php if ($timeframeRentang && !empty($s['tanggal'])) : ?>
                                                    &middot; <?= date('d/m', strtotime($s['tanggal'])); ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <div style="flex:0 0 130px; display:flex !important; flex-direction:column; align-items:flex-end; white-space:nowrap;">
                                            <div class="text-danger" style="display:flex !important; align-items:center; gap:4px; font-weight:700;">
                                                <i class="material-icons" style="font-size:16px;">schedule</i>
                                                <?= esc($s['jam_masuk']); ?>
                                            </div>
                                            <span class="badge badge-danger" style="margin-top:4px;"><?= formatDurasiTerlambat($s['jam_masuk'], $batasAbsenMasuk); ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <div style="display:flex !important; align-items:center; justify-content:center; height:100%; text-align:center; padding:0 24px;">
                                <div class="text-success">
                                    <i class="material-icons" style="font-size:40px;">check_circle</i>
                                    <p class="mb-0 mt-2 text-muted">Tidak ada siswa yang terlambat pada periode ini</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- GRAFIK CHART -->
        <div class="row">
            <div class="col-md-12">
                <?php
                $totalSiswa = count($siswa);
                $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
                $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                $hariBerdata = array_filter($rekapHarian, static fn($r) => $r['tanggal'] !== $hariIni && $r['hadir'] > 0);
                $rataHadir = ($totalSiswa > 0 && $hariBerdata)
                    ? (int) floor(array_sum(array_column($hariBerdata, 'hadir')) / count($hariBerdata) / $totalSiswa * 100) : null;
                ?>
                <?php
                // alamat dashboard dengan pilihan tanggal yang sedang dipakai dipertahankan
                $alamat = static fn(array $param) => base_url('admin/dashboard') . '?' . http_build_query($param + ['grafik' => $grafikHari]);
                ?>
                <section class="gr-panel" id="grafik" aria-labelledby="grJudul">
                    <header class="gr-kepala">
                        <div>
                            <h4 id="grJudul">Kehadiran siswa</h4>
                            <p><?= count($rekapHarian); ?> hari sekolah <?= $timeframeRentang ? 'dalam rentang ' . esc($labelPeriode) : 'terakhir'; ?>, dari <?= $totalSiswa; ?> siswa. Hari libur tidak ditampilkan.</p>
                        </div>
                        <?php if ($rataHadir !== null) : ?>
                            <div class="gr-rata"><b><?= $rataHadir; ?>%</b><span>rata-rata hadir sebelum hari ini</span></div>
                        <?php endif; ?>
                    </header>

                    <?php if (!$timeframeRentang && count($rekapHarian) < $grafikHari) : ?>
                        <?php $awalData = strtotime($rekapHarian[0]['tanggal']); ?>
                        <div class="gr-info" role="status">
                            <i class="material-icons">info</i>
                            Anda memilih <?= (int) $grafikHari; ?> hari, tetapi baru ada <?= count($rekapHarian); ?> hari sekolah:
                            absensi tercatat sejak <?= date('j', $awalData) . ' ' . $namaBulan[(int) date('n', $awalData)] . ' ' . date('Y', $awalData); ?>.
                        </div>
                    <?php endif; ?>

                    <div class="gr-alat">
                        <div class="gr-legenda">
                            <span><i class="hadir"></i>Hadir</span>
                            <span><i class="tidak"></i>Tidak hadir</span>
                            <span><i class="garis"></i>Tren hadir</span>
                            <?php if (count($rekapHarian) > 10) : ?>
                                <span>angka bawah: tidak hadir</span>
                            <?php else : ?>
                                <span><i class="material-icons">person_off</i>jumlah tidak hadir</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!$timeframeRentang) : ?>
                            <nav class="gr-pilihan" aria-label="Rentang grafik">
                                <?php foreach ([7, 14, 30] as $n) : ?>
                                    <a href="<?= esc($alamat(['mode' => 'single', 'tanggal' => $tanggalPilihan, 'grafik' => $n])); ?>#grafik"
                                        class="<?= $grafikHari === $n ? 'aktif' : ''; ?>" <?= $grafikHari === $n ? 'aria-current="true"' : ''; ?>><?= $n; ?> hari</a>
                                <?php endforeach; ?>
                            </nav>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($rekapHarian)) : ?>
                        <p class="gr-nihil">Tidak ada absensi pada rentang ini.</p>
                    <?php endif; ?>
                    <?php
                    $puncak = array_map(static fn($r) => $r['hadir'] + $r['sakit'] + $r['izin'] === 0 || $totalSiswa === 0
                        ? null : min(100, round($r['hadir'] / $totalSiswa * 100, 1)), $rekapHarian);
                    ?>
                    <div class="gr-gulir">
                    <ol class="gr-batang <?= count($rekapHarian) > 10 ? 'padat' : ''; ?>">
                        <?php foreach ($rekapHarian as $i => $r) : ?>
                            <?php
                            $waktu = strtotime($r['tanggal']);
                            $hari = $namaHari[(int) date('w', $waktu)];
                            $tanggalPendek = date('j', $waktu) . ' ' . $namaBulan[(int) date('n', $waktu)];
                            $iniHariIni = $r['tanggal'] === $hariIni;
                            $kosong = $r['hadir'] + $r['sakit'] + $r['izin'] === 0;
                            $tidak = max(0, $totalSiswa - $r['hadir']);
                            $tanpa = max(0, $tidak - $r['sakit'] - $r['izin']);
                            $tinggi = $totalSiswa > 0 ? min(100, round($r['hadir'] / $totalSiswa * 100, 1)) : 0;
                            $ringkas = $kosong ? 'belum ada absensi' : $r['hadir'] . ' hadir, ' . $tidak . ' tidak hadir (sakit ' . $r['sakit'] . ', izin ' . $r['izin'] . ', tanpa keterangan ' . $tanpa . ')';
                            ?>
                            <li class="<?= $iniHariIni ? 'hari-ini' : ''; ?> <?= $kosong ? 'kosong' : ''; ?>">
                                <a href="<?= esc($alamat(['mode' => 'single', 'tanggal' => $r['tanggal']])); ?>" aria-label="<?= esc($hari . ' ' . $tanggalPendek . ': ' . $ringkas); ?>">
                                    <span class="gr-nilai"><?= $kosong ? '–' : $r['hadir']; ?></span>
                                    <span class="gr-area">
                                        <span class="gr-jalur"><span class="gr-isi" style="height:<?= $tinggi; ?>%"></span></span>
                                        <?php if ($puncak[$i] !== null) : ?>
                                            <?php $persenHari = (int) floor($r['hadir'] / $totalSiswa * 100); ?>
                                            <span class="gr-persen <?= $puncak[$i] < 20 ? 'luar' : ''; ?>" style="bottom:<?= $puncak[$i]; ?>%"><?= $persenHari; ?>%</span>
                                            <?php if (isset($puncak[$i + 1])) : ?>
                                                <svg class="gr-garis" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                                                    <line x1="0" y1="<?= 100 - $puncak[$i]; ?>" x2="100" y2="<?= 100 - $puncak[$i + 1]; ?>" vector-effect="non-scaling-stroke" />
                                                </svg>
                                            <?php endif; ?>
                                            <span class="gr-simpul" style="bottom:<?= $puncak[$i]; ?>%"></span>
                                        <?php endif; ?>
                                    </span>
                                    <span class="gr-hari"><?= $iniHariIni ? 'Hari ini' : $hari; ?></span>
                                    <span class="gr-tanggal"><?= $tanggalPendek; ?></span>
                                    <?php if ($kosong) : ?>
                                        <span class="gr-tidak">belum</span>
                                    <?php elseif ($tidak === 0) : ?>
                                        <span class="gr-tidak">lengkap</span>
                                    <?php else : ?>
                                        <span class="gr-tidak"><i class="material-icons">person_off</i><?= $tidak; ?></span>
                                    <?php endif; ?>
                                </a>
                                <div class="gr-tip" aria-hidden="true">
                                    <b><?= $hari . ', ' . $tanggalPendek; ?></b>
                                    <?php if ($kosong) : ?>
                                        <span>Belum ada absensi</span>
                                    <?php else : ?>
                                        <span>Hadir <em><?= $r['hadir']; ?> (<?= $totalSiswa > 0 ? (int) floor($r['hadir'] / $totalSiswa * 100) : 0; ?>%)</em></span>
                                        <span>Sakit <em><?= $r['sakit']; ?></em></span>
                                        <span>Izin <em><?= $r['izin']; ?></em></span>
                                        <span>Tanpa keterangan <em><?= $tanpa; ?></em></span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                    </div>
                    <script>
                        // bila batang tidak muat, mulai dari hari terbaru (paling kanan)
                        (function (g) { g.scrollLeft = g.scrollWidth; })(document.querySelector('#grafik .gr-gulir'));
                    </script>

                    <footer class="gr-kaki">
                        <span>Klik batang untuk melihat rincian hari itu.<?= count($rekapHarian) > 10 ? ' Geser ke samping bila tidak semua hari terlihat.' : ''; ?></span>
                        <a href="<?= base_url('admin/absen-siswa'); ?>"><i class="material-icons">checklist</i> Lihat data</a>
                    </footer>
                </section>
            </div>
            <!-- <div class="col-md-6">
                <div class="card card-chart">
                    <div class="card-header card-header-success">
                        <div class="ct-chart" id="kehadiranGuru"></div>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title">Tingkat kehadiran guru</h4>
                        <p class="card-category">Jumlah kehadiran guru dalam 7 hari terakhir</p>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="material-icons text-success">checklist</i> <a class="text-success" href="<?= base_url('admin/absen-guru'); ?>">Lihat data</a>
                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </div>
</div>
<!-- Chartist JS -->
<script src="<?= base_url('assets/js/plugins/chartist.min.js') ?>"></script>
<script>
    $(document).ready(function() {
        initDashboardPageCharts();
    });

    function pilihModeTimeframe(mode) {
        document.getElementById('inputMode').value = mode;
        document.getElementById('blokTanggalTunggal').style.display = mode === 'single' ? 'flex' : 'none';
        document.getElementById('blokRentang').style.display = mode === 'range' ? 'flex' : 'none';

        if (mode === 'single') {
            document.getElementById('formTimeframe').submit();
        }
    }

    function geserTanggal(delta) {
        var input = document.getElementById('inputTanggal');
        var bagian = input.value.split('-');
        // tanggal dibentuk & diformat ulang di waktu lokal supaya tidak
        // mundur satu hari akibat konversi ke UTC (toISOString)
        var tanggal = new Date(parseInt(bagian[0], 10), parseInt(bagian[1], 10) - 1, parseInt(bagian[2], 10));
        tanggal.setDate(tanggal.getDate() + delta);

        var tahun = tanggal.getFullYear();
        var bulan = String(tanggal.getMonth() + 1).padStart(2, '0');
        var hari = String(tanggal.getDate()).padStart(2, '0');

        input.value = tahun + '-' + bulan + '-' + hari;
        document.getElementById('formTimeframe').submit();
    }

    function kembaliHariIni() {
        document.getElementById('inputTanggal').value = '<?= esc($hariIni); ?>';
        document.getElementById('formTimeframe').submit();
    }

    function initDashboardPageCharts() {

        if ($('#kehadiranGuru').length != 0) {
            /* ----------==========     Chart tingkat kehadiran guru    ==========---------- */
            const dataKehadiranGuru = [<?php foreach ($grafikkKehadiranGuru as $value) echo "$value,"; ?>];

            const chartKehadiranGuru = {
                labels: [
                    <?php
                    foreach ($dateRange as  $value) {
                        echo "'$value',";
                    }
                    ?>
                ],
                series: [dataKehadiranGuru]
            };

            var highestData = 0;

            dataKehadiranGuru.forEach(e => {
                if (e >= highestData) {
                    highestData = e;
                }
            })

            const optionsChart = {
                lineSmooth: Chartist.Interpolation.cardinal({
                    tension: 0
                }),
                low: 0,
                high: highestData + (highestData / 4),
                chartPadding: {
                    top: 0,
                    right: 0,
                    bottom: 0,
                    left: 0
                }
            }

            var kehadiranGuruChart = new Chartist.Line('#kehadiranGuru', chartKehadiranGuru, optionsChart);

            md.startAnimationForLineChart(kehadiranGuruChart);
        }
    }
</script>
<?= $this->endSection() ?>