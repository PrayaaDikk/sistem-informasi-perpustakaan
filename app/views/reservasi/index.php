<h1 class="halaman-judul">Reservasi</h1>
<p class="halaman-pengantar">Daftar buku yang Anda pesan. Status “Siap diambil” muncul saat buku dikembalikan.</p>

<?php if ($reservasi === []): ?>
  <div class="panel"><div class="panel__isi text-center muted">Belum ada data reservasi.</div></div>
<?php else: ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">Buku</th><th scope="col">Tgl reservasi</th><th scope="col">Rak</th>
      <th scope="col">Status</th><th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($reservasi as $row): ?>
        <tr>
          <td data-label="Buku"><?= e($row['judul']) ?><br><span class="kode kecil"><?= e($row['isbn']) ?></span></td>
          <td class="kode" data-label="Tgl reservasi"><?= e($row['tanggal_reservasi']) ?></td>
          <td class="kode" data-label="Rak"><?= e($row['lokasi_rak']) ?></td>
          <td data-label="Status">
            <?= status_badge($row['status']) ?>
            <?php if ($row['status'] === 'siap'): ?>
              <div class="kecil muted mt-2">Siap diambil di rak <?= e($row['lokasi_rak']) ?>.</div>
            <?php endif; ?>
          </td>
          <td data-label="Aksi">
            <div class="tabel__aksi">
              <?php if (in_array($row['status'], ['menunggu', 'siap'], true)): ?>
                <form method="post" action="<?= url('reservasi/' . (int) $row['id_reservasi'] . '/batalkan') ?>">
                  <?= csrf_field() ?>
                  <button class="btn btn--sekunder btn--kecil" type="submit" data-submit>Batalkan</button>
                </form>
              <?php else: ?>
                <span class="muted">—</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
