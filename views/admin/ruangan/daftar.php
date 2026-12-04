<div class="isi_halaman">
    <div class="kepala_halaman">
        <h2>Kelola ruangan</h2>
        <a href="index.php?halaman=ruangan_tambah" class="tombol tombol_utama">Tambah ruangan</a>
    </div>

    <div class="bungkus_tabel">
    <table class="tabel">
        <tr>
            <th>No</th>
            <th>Nama ruangan</th>
            <th>Konsol</th>
            <th class="angka">Harga / jam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; ?>
        <?php foreach ($daftar_ruangan as $r) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($r['nama_ruangan']) ?></td>
            <td><?= htmlspecialchars($r['jenis_konsol']) ?></td>
            <td class="angka">Rp <?= number_format($r['harga_per_jam'], 0, ',', '.') ?></td>
            <td>
                <?php if ($r['status'] != 'tersedia') { ?>
                    <span class="status tidak_tersedia">Tidak tersedia (perawatan)</span>
                <?php } elseif ($r['pemakaian']) { ?>
                    <span class="status tidak_tersedia">Sedang dipakai sampai <?= date('H:i', strtotime($r['pemakaian']['waktu_selesai'])) ?></span>
                <?php } else { ?>
                    <span class="status tersedia">Tersedia</span>
                <?php } ?>
            </td>
            <td>
                <div class="baris_aksi">
                    <a href="index.php?halaman=ruangan_edit&id=<?= $r['id_ruangan'] ?>" class="tombol">Edit</a>
                    <form method="POST" action="index.php?halaman=ruangan_hapus"
                          onsubmit="return confirm('Yakin hapus ruangan ini?')">
                        <input type="hidden" name="id_ruangan" value="<?= $r['id_ruangan'] ?>">
                        <button type="submit" class="tombol tombol_bahaya">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
</div>
