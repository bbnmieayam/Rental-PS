<div class="isi_halaman">
    <h2>Daftar Ruangan</h2>
    <p>Pilih ruangan PS yang ingin kamu booking.</p>

    <div class="kotak_ruangan">
        <?php foreach ($daftar_ruangan as $ruangan) {
            if ($ruangan['status'] != 'tersedia') {
                $kelas_status = 'tidak_tersedia';
                $label_status = 'tidak tersedia (perawatan)';
            } elseif ($ruangan['pemakaian']) {
                $kelas_status = 'tidak_tersedia';
                $label_status = 'sedang dipakai sampai ' . date('H:i', strtotime($ruangan['pemakaian']['waktu_selesai']));
            } else {
                $kelas_status = 'tersedia';
                $label_status = 'tersedia';
            }
        ?>
        <div class="kartu_ruangan">
            <h3><?= htmlspecialchars($ruangan['nama_ruangan']) ?></h3>
            <p><?= htmlspecialchars($ruangan['jenis_konsol']) ?></p>
            <p class="harga">Rp <?= number_format($ruangan['harga_per_jam'], 0, ',', '.') ?> / jam</p>
            <p><span class="status <?= $kelas_status ?>"><?= htmlspecialchars($label_status) ?></span></p>

            <?php if ($ruangan['status'] == 'tersedia' && count($ruangan['jadwal']) > 0) { ?>
                <p class="catatan_card">Jam terisi:<br>
                <?php foreach ($ruangan['jadwal'] as $j) { ?>
                <?= date('d/m H:i', strtotime($j['waktu_mulai'])) ?> - <?= date('H:i', strtotime($j['waktu_selesai'])) ?><br>
                <?php } ?>
                </p>
            <?php } ?>

            <?php if ($_SESSION['peran'] == 'user' && $ruangan['status'] == 'tersedia') { ?>
                <a href="index.php?halaman=booking&id_ruangan=<?= $ruangan['id_ruangan'] ?>"
                   class="tombol tombol_utama">Booking</a>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</div>