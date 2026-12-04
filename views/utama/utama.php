<?php
// Tarif terendah per jenis konsol, diambil dari data ruangan (bukan angka tetap).
$tarif_terendah = [];
foreach ($daftar_ruangan as $ruangan) {
    $jenis = $ruangan['jenis_konsol'];
    if (!isset($tarif_terendah[$jenis]) || $ruangan['harga_per_jam'] < $tarif_terendah[$jenis]) {
        $tarif_terendah[$jenis] = $ruangan['harga_per_jam'];
    }
}
$harga_mulai = 0;
foreach ($tarif_terendah as $tarif) {
    if ($harga_mulai == 0 || $tarif < $harga_mulai) {
        $harga_mulai = $tarif;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php require 'views/layout/head.php'; ?>
</head>
<body>

<nav class="navbar navbar_utama" aria-label="Menu utama">
    <a href="index.php" class="logo">Rental <b>PS</b></a>
    <div class="menu">
        <a href="#layanan">Layanan</a>
        <a href="#ruangan">Ruangan</a>
        <a href="index.php?halaman=login" class="tombol tombol_utama" data-buka-login>Login</a>
    </div>
</nav>

<?php if (!$buka_login && !$buka_daftar) { tampilkan_pesan(); } ?>

<main>
<header class="hero">
    <div class="hero_teks">
        <h1>Main PS di ruangan sendiri, bayar per jam.</h1>
        <p>Sewa ruangan PS4 atau PS5 per jam. Lihat ruangan yang tersedia, booking secara online,
           dan total biaya dihitung otomatis.</p>
        <div class="hero_tombol">
            <a href="#ruangan" class="tombol tombol_utama">Lihat ruangan</a>
            <a href="index.php?halaman=daftar" class="tombol tombol_garis" data-buka-daftar>Daftar akun</a>
        </div>
    </div>
    <div class="hero_foto">
        <img src="assets/img/Ruangan.jpg" width="736" height="552"
             alt="Ruangan rental dengan layar TV dan sofa di bawah lampu LED biru">
    </div>
</header>

<section class="bagian" id="layanan">
    <div class="pembungkus layanan">
        <figure class="plat">
            <img src="assets/img/PS.jpg" width="736" height="414" alt="PS5 dan PS4 beserta stiknya">
            <?php if (isset($tarif_terendah['PS5']) || isset($tarif_terendah['PS4'])) { ?>
            <figcaption class="plat_tarif">
                <?php if (isset($tarif_terendah['PS5'])) { ?>
                <div>
                    <strong>PS5</strong>
                    <span>mulai Rp <?= number_format($tarif_terendah['PS5'], 0, ',', '.') ?> / jam</span>
                </div>
                <?php } ?>
                <?php if (isset($tarif_terendah['PS4'])) { ?>
                <div>
                    <strong>PS4</strong>
                    <span>mulai Rp <?= number_format($tarif_terendah['PS4'], 0, ',', '.') ?> / jam</span>
                </div>
                <?php } ?>
            </figcaption>
            <?php } ?>
        </figure>

        <div>
            <h2>Layanan kami</h2>
            <p class="sub">Yang bisa kamu dapatkan di Rental PS.</p>
            <dl class="daftar_layanan">
                <div>
                    <dt>Ruangan nyaman</dt>
                    <dd>Pilih konsol, lalu gaskan main sepuasnya.</dd>
                </div>
                <div>
                    <dt>PS4 dan PS5</dt>
                    <dd>Dua pilihan konsol dengan banyak game yang tersedia.</dd>
                </div>
                <div>
                    <dt>Harga terjangkau</dt>
                    <dd><?php if ($harga_mulai > 0) { ?>Mulai Rp <?= number_format($harga_mulai, 0, ',', '.') ?> per jam. <?php } ?>Total biaya dihitung otomatis saat booking.</dd>
                </div>
                <div>
                    <dt>Pesan makan</dt>
                    <dd>Main sepuasnya, makan sekenyangnya.</dd>
                </div>
            </dl>
        </div>
    </div>
</section>

<section class="bagian" id="ruangan">
    <div class="pembungkus">
        <h2>Ruangan kami</h2>
        <p class="sub">Login terlebih dahulu untuk melakukan booking.</p>

        <?php if (count($daftar_ruangan) == 0) { ?>
            <p class="kosong">Belum ada ruangan.</p>
        <?php } else { ?>
        <div class="kotak_ruangan">
            <?php foreach ($daftar_ruangan as $ruangan) {
                if ($ruangan['status'] == 'tersedia') {
                    $kelas_status = 'tersedia';
                } else {
                    $kelas_status = 'tidak_tersedia';
                }
            ?>
            <div class="kartu_ruangan" data-konsol="<?= htmlspecialchars($ruangan['jenis_konsol']) ?>">
                <div class="ruangan_nama">
                    <h3><?= htmlspecialchars($ruangan['nama_ruangan']) ?></h3>
                    <p class="konsol"><?= htmlspecialchars($ruangan['jenis_konsol']) ?></p>
                </div>
                <p class="harga">Rp <?= number_format($ruangan['harga_per_jam'], 0, ',', '.') ?> <span>/ jam</span></p>
                <p class="ruangan_status"><span class="status <?= $kelas_status ?>"><?= htmlspecialchars(ucfirst($ruangan['status'])) ?></span></p>
                <div class="ruangan_aksi">
                    <a href="index.php?halaman=login" class="tombol tombol_garis tombol_kecil" data-buka-login>Login untuk booking</a>
                </div>
            </div>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</section>
</main>

<footer class="footer_utama">
    <div class="pembungkus">&copy; <?= date('Y') ?> Rental PS</div>
</footer>


<div class="modal_latar <?php if ($buka_login || $buka_daftar) { echo 'terbuka'; } ?>" id="modal_auth"
     data-isi="<?php if ($buka_daftar) { echo 'daftar'; } else { echo 'login'; } ?>">
    <div class="modal_isi" role="dialog" aria-modal="true" aria-labelledby="judul_modal">
        <button type="button" class="modal_tutup" id="tutup_modal" aria-label="Tutup">&times;</button>
        <?php if ($buka_login || $buka_daftar) { tampilkan_pesan(); } ?>
        <?php if ($buka_daftar) { ?>
            <?php require 'views/autentikasi/daftar.php'; ?>
        <?php } else { ?>
            <?php require 'views/autentikasi/login.php'; ?>
        <?php } ?>
    </div>
</div>

<script src="assets/js/script.js"></script>
<script>
(function () {
    var modal = document.getElementById('modal_auth');
    var isi   = modal.getAttribute('data-isi');
    var pemicu = null;

    function buka() {
        pemicu = document.activeElement;
        modal.classList.add('terbuka');
        document.body.classList.add('modal_aktif');
        var kolom = modal.querySelector('input');
        if (kolom) { kolom.focus(); }
    }

    function tutup() {
        modal.classList.remove('terbuka');
        document.body.classList.remove('modal_aktif');
        if (pemicu && pemicu.focus) { pemicu.focus(); }
    }

    function pasang(pemilih, jenis) {
        var daftarTombol = document.querySelectorAll(pemilih);
        for (var i = 0; i < daftarTombol.length; i++) {
            daftarTombol[i].addEventListener('click', function (e) {
                if (isi === jenis) {
                    e.preventDefault();
                    buka();
                }
            });
        }
    }

    pasang('[data-buka-login]', 'login');
    pasang('[data-buka-daftar]', 'daftar');

    document.getElementById('tutup_modal').addEventListener('click', tutup);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) { tutup(); }
    });

    document.addEventListener('keydown', function (e) {
        if (!modal.classList.contains('terbuka')) { return; }

        if (e.key === 'Escape') {
            tutup();
            return;
        }

        // Fokus tetap berada di dalam dialog saat menekan Tab
        if (e.key === 'Tab') {
            var bisaFokus = modal.querySelectorAll('button, a[href], input, select');
            var pertama = bisaFokus[0];
            var terakhir = bisaFokus[bisaFokus.length - 1];

            if (e.shiftKey && document.activeElement === pertama) {
                e.preventDefault();
                terakhir.focus();
            } else if (!e.shiftKey && document.activeElement === terakhir) {
                e.preventDefault();
                pertama.focus();
            }
        }
    });

    if (modal.classList.contains('terbuka')) {
        document.body.classList.add('modal_aktif');
    }
})();
</script>
</body>
</html>
