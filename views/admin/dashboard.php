<div class="isi_halaman">
    <div class="kepala_halaman">
        <div>
            <h2>Dashboard</h2>
            <p>Halo, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>.</p>
        </div>
        <div class="aksi_cepat">
            <a href="index.php?halaman=transaksi_tambah" class="tombol tombol_utama">Tambah transaksi</a>
            <a href="index.php?halaman=ruangan_tambah" class="tombol tombol_garis">Tambah ruangan</a>
        </div>
    </div>

    <div class="kotak_statistik">
        <div class="kartu_statistik kartu_utama">
            <span>Pendapatan (lunas)</span>
            <strong>Rp <?= number_format($pendapatan, 0, ',', '.') ?></strong>
        </div>
        <div class="kartu_statistik">
            <span>Total ruangan</span>
            <strong><?= $total_ruangan ?></strong>
        </div>
        <div class="kartu_statistik">
            <span>Ruangan tersedia</span>
            <strong><?= $ruangan_tersedia ?></strong>
        </div>
        <div class="kartu_statistik">
            <span>Total transaksi</span>
            <strong><?= $total_transaksi ?></strong>
        </div>
        <div class="kartu_statistik">
            <span>Menunggu (dipesan)</span>
            <strong><?= $jumlah_dipesan ?></strong>
        </div>
    </div>

    <div class="bagian_dashboard">
        <div class="kepala_halaman">
            <h3>Transaksi terbaru</h3>
            <a href="index.php?halaman=transaksi" class="tombol tombol_garis">Lihat semua</a>
        </div>

        <?php if (count($transaksi_terbaru) == 0) { ?>
            <p class="kosong">Belum ada transaksi.</p>
        <?php } else { ?>
            <div class="bungkus_tabel">
            <table class="tabel">
                <tr>
                    <th>Pelanggan</th>
                    <th>Ruangan</th>
                    <th>Waktu mulai</th>
                    <th class="angka">Total</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($transaksi_terbaru as $baris) { ?>
                <tr>
                    <td><?= htmlspecialchars($baris['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($baris['nama_ruangan']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($baris['waktu_mulai'])) ?></td>
                    <td class="angka">Rp <?= number_format($baris['total_biaya'], 0, ',', '.') ?></td>
                    <td><span class="status <?= $baris['status'] ?>"><?= htmlspecialchars(ucfirst($baris['status'])) ?></span></td>
                </tr>
                <?php } ?>
            </table>
            </div>
        <?php } ?>
    </div>
</div>
