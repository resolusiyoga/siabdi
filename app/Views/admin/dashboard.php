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
    @media (prefers-reduced-motion: reduce) {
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
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="material-icons" style="font-size:16px; vertical-align:text-bottom;">check</i> Terapkan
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
                <div class="card card-chart">
                    <div class="card-header card-header-primary">
                        <div class="ct-chart" id="kehadiranSiswa"></div>
                    </div>
                    <div class="card-body">
                        <h4 class="card-title">Tingkat kehadiran siswa</h4>
                        <p class="card-category">Jumlah kehadiran siswa dalam 7 hari terakhir</p>
                    </div>
                    <div class="card-footer">
                        <div class="stats">
                            <i class="material-icons text-primary">checklist</i> <a class="text-primary" href="<?= base_url('admin/absen-siswa'); ?>">Lihat data</a>
                        </div>
                    </div>
                </div>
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

        if ($('#kehadiranSiswa').length != 0) {
            /* ----------==========     Chart tingkat kehadiran siswa    ==========---------- */
            const dataKehadiranSiswa = [<?php foreach ($grafikKehadiranSiswa as $value) echo "$value,"; ?>];

            const chartKehadiranSiswa = {
                labels: [
                    <?php
                    foreach ($dateRange as  $value) {
                        echo "'$value',";
                    }
                    ?>
                ],
                series: [dataKehadiranSiswa]
            };

            var highestData = 0;

            dataKehadiranSiswa.forEach(e => {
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

            var kehadiranSiswaChart = new Chartist.Line('#kehadiranSiswa', chartKehadiranSiswa, optionsChart);

            md.startAnimationForLineChart(kehadiranSiswaChart);
        }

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