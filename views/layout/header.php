<!DOCTYPE html>
<html lang="id">
<head>
    <?php require 'views/layout/head.php'; ?>
</head>
<body>

<?php if (sudah_login()) {
    if ($_SESSION['peran'] == 'admin') {
        $tujuan_logo = 'dashboard';
    } else {
        $tujuan_logo = 'beranda';
    }
?>
<nav class="navbar" aria-label="Menu utama">
    <a href="index.php?halaman=<?= $tujuan_logo ?>" class="logo">Rental <b>PS</b></a>
    <div class="menu">
        <?php if ($_SESSION['peran'] == 'admin') { ?>
            <a href="index.php?halaman=dashboard" class="<?= kelas_menu('dashboard') ?>" <?= aria_menu('dashboard') ?>>Dashboard</a>
            <a href="index.php?halaman=ruangan" class="<?= kelas_menu('ruangan') ?>" <?= aria_menu('ruangan') ?>>Ruangan</a>
            <a href="index.php?halaman=transaksi" class="<?= kelas_menu('transaksi') ?>" <?= aria_menu('transaksi') ?>>Transaksi</a>
        <?php } else { ?>
            <a href="index.php?halaman=beranda" class="<?= kelas_menu('beranda') ?>" <?= aria_menu('beranda') ?>>Beranda</a>
            <a href="index.php?halaman=booking" class="<?= kelas_menu('booking') ?>" <?= aria_menu('booking') ?>>Booking</a>
            <a href="index.php?halaman=riwayat" class="<?= kelas_menu('riwayat') ?>" <?= aria_menu('riwayat') ?>>Riwayat</a>
        <?php } ?>
    </div>
    <a href="index.php?halaman=logout" class="keluar">Logout (<?= htmlspecialchars($_SESSION['nama_pengguna']) ?>)</a>
</nav>
<?php } ?>

<?php tampilkan_pesan(); ?>

<main>
