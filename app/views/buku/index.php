<div class="staff-topbar">
  <div>
    <h1>Buku</h1>
    <p class="halaman-pengantar mt-2 mb-0">Kelola katalog dan stok buku.</p>
  </div>
  <a class="btn btn--utama" href="<?= url('buku/tambah') ?>">Tambah Buku</a>
</div>

<form class="pencarian mb-5" method="get" action="<?= url('buku') ?>">
  <label class="sr-only" for="cari">Cari buku</label>
  <input id="cari" name="q" type="search" placeholder="Cari judul, pengarang, atau ISBN" value="<?= e($cari) ?>">
  <button class="btn btn--utama" type="submit">Cari</button>
</form>

<?php if ($buku === []): ?>
  <div class="panel"><div class="panel__isi text-center muted">Belum ada data buku.</div></div>
<?php else: ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">ISBN</th><th scope="col">Judul</th><th scope="col">Pengarang</th>
      <th scope="col">Kategori</th><th scope="col">Stok</th><th scope="col">Rak</th><th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($buku as $item): ?>
        <tr>
          <td class="kode" data-label="ISBN"><?= e($item['isbn']) ?></td>
          <td data-label="Judul"><?= e($item['judul']) ?></td>
          <td data-label="Pengarang"><?= e($item['pengarang']) ?></td>
          <td data-label="Kategori"><?= e($item['kategori']) ?></td>
          <td class="angka" data-label="Stok"><?= (int) $item['stok'] ?></td>
          <td class="kode" data-label="Rak"><?= e($item['lokasi_rak']) ?></td>
          <td data-label="Aksi">
            <div class="tabel__aksi">
              <a class="btn btn--tautan" href="<?= url('buku/' . (int) $item['id_buku'] . '/ubah') ?>">Ubah</a>
              <button class="btn btn--sekunder btn--kecil" type="button" data-dialog-open="dialog-buku-<?= (int) $item['id_buku'] ?>">Hapus</button>
            </div>
          </td>
        </tr>
        <dialog class="dialog" id="dialog-buku-<?= (int) $item['id_buku'] ?>">
          <h3>Hapus Buku</h3>
          <p class="dialog__teks">Buku <?= e($item['judul']) ?> akan dihapus dari katalog.</p>
          <div class="dialog__aksi">
            <button class="btn btn--sekunder" type="button" data-dialog-close>Batal</button>
            <form method="post" action="<?= url('buku/' . (int) $item['id_buku'] . '/hapus') ?>">
              <?= csrf_field() ?>
              <button class="btn btn--bahaya-solid" type="submit" data-submit>Hapus</button>
            </form>
          </div>
        </dialog>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
