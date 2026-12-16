<div class="staff-topbar">
  <div>
    <h1>Daftar Reservasi</h1>
    <p class="halaman-pengantar mt-2 mb-0">Lihat anggota yang memesan buku dan status reservasinya.</p>
  </div>
</div>

<form class="pencarian mb-5" method="get" action="<?= url('reservasi') ?>">
  <label class="sr-only" for="q">Cari reservasi</label>
  <input id="q" name="q" type="search" placeholder="Cari anggota, nomor, judul, atau ISBN" value="<?= e($cari) ?>">
  <label class="sr-only" for="status">Status reservasi</label>
  <select id="status" name="status">
    <option value="">Semua status</option>
    <option value="menunggu" <?= $status === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
    <option value="siap" <?= $status === 'siap' ? 'selected' : '' ?>>Siap diambil</option>
    <option value="selesai" <?= $status === 'selesai' ? 'selected' : '' ?>>Selesai</option>
    <option value="dibatalkan" <?= $status === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
  </select>
  <button class="btn btn--utama" type="submit">Cari</button>
</form>

<?php if ($reservasi === []): ?>
  <div class="panel"><div class="panel__isi text-center muted">Tidak ada reservasi yang cocok.</div></div>
<?php else: ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">ID</th><th scope="col">Anggota</th><th scope="col">Buku</th>
      <th scope="col">Rak</th><th scope="col">Tgl reservasi</th><th scope="col">Status</th>
    </tr></thead>
    <tbody>
      <?php foreach ($reservasi as $row): ?>
        <tr>
          <td class="kode" data-label="ID">#<?= (int) $row['id_reservasi'] ?></td>
          <td data-label="Anggota"><?= e($row['nama_anggota']) ?><br><span class="kode kecil"><?= e($row['nomor_anggota']) ?></span></td>
          <td data-label="Buku"><?= e($row['judul']) ?><br><span class="kode kecil"><?= e($row['isbn']) ?></span></td>
          <td class="kode" data-label="Rak"><?= e($row['lokasi_rak']) ?></td>
          <td class="kode" data-label="Tgl reservasi"><?= e($row['tanggal_reservasi']) ?></td>
          <td data-label="Status">
            <?= status_badge($row['status']) ?>
            <?php if ($row['status'] === 'siap'): ?>
              <div class="kecil muted mt-2">Siap diambil di rak <?= e($row['lokasi_rak']) ?>.</div>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
