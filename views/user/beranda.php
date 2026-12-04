<div class="isi_halaman">
    <div class="kepala_halaman">
        <div>
            <h2>Daftar ruangan</h2>
            <p>Pilih ruangan PS yang ingin kamu booking.</p>
        </div>
    </div>

    <div class="kotak_ruangan">
        <?php foreach ($daftar_ruangan as $ruangan) {
            if ($ruangan['status'] != 'tersedia') {
                $kelas_status = 'tidak_tersedia';
                $label_status = 'Tidak tersedia (perawatan)';
            } elseif ($ruangan['pemakaian']) {
                $kelas_status = 'tidak_tersedia';
                $label_status = 'Sedang dipakai sampai ' . date('H:i', strtotime($ruangan['pemakaian']['waktu_selesai']));
            } else {
                $kelas_status = 'tersedia';
                $label_status = 'Tersedia';
            }
        ?>
        <div class="kartu_ruangan" data-konsol="<?= htmlspecialchars($ruangan['jenis_konsol']) ?>">
            <div class="ruangan_nama">
                <h3><?= htmlspecialchars($ruangan['nama_ruangan']) ?></h3>
                <p class="konsol"><?= htmlspecialchars($ruangan['jenis_konsol']) ?></p>
            </div>
            <p class="harga">Rp <?= number_format($ruangan['harga_per_jam'], 0, ',', '.') ?> <span>/ jam</span></p>
            <p class="ruangan_status"><span class="status <?= $kelas_status ?>"><?= htmlspecialchars($label_status) ?></span></p>

            <div class="ruangan_aksi">
                <?php if ($_SESSION['peran'] == 'user' && $ruangan['status'] == 'tersedia') { ?>
                    <a href="index.php?halaman=booking&id_ruangan=<?= $ruangan['id_ruangan'] ?>"
                       class="tombol tombol_utama tombol_kecil">Booking</a>
                <?php } ?>
            </div>

            <?php if ($ruangan['status'] == 'tersedia' && count($ruangan['jadwal']) > 0) { ?>
                <p class="ruangan_jadwal">Jam terisi:
                <?php foreach ($ruangan['jadwal'] as $j) { ?>
                    <span><?= date('d/m H:i', strtotime($j['waktu_mulai'])) ?> - <?= date('H:i', strtotime($j['waktu_selesai'])) ?></span>
                <?php } ?>
                </p>
            <?php } ?>
        </div>
        <?php } ?>
    </div>
</div>
