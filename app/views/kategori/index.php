<div class="staff-topbar">
  <div>
    <h1>Kategori</h1>
    <p class="halaman-pengantar mt-2 mb-0">Kelola kategori buku.</p>
  </div>
</div>

<div class="grid-2">
  <div class="panel">
    <div class="panel__isi">
      <h2>Tambah Kategori</h2>
      <?php if (isset($errors['umum'])): ?><div class="galat-ringkas mt-4" role="alert"><?= e($errors['umum']) ?></div><?php endif; ?>
      <form class="mt-4" method="post" action="<?= url('kategori') ?>">
        <?= csrf_field() ?>
        <div class="field">
          <label class="field__label" for="nama">Nama kategori (wajib)</label>
          <input id="nama" name="nama" type="text" required>
        </div>
        <button class="btn btn--utama mt-4" type="submit" data-submit>Tambah</button>
      </form>
    </div>
  </div>

  <div class="panel">
    <div class="panel__isi">
      <h2>Daftar Kategori</h2>
      <ul class="daftar-sederhana mt-4">
        <?php foreach ($kategori as $item): ?>
          <li>
            <div class="baris baris--antara">
              <div>
                <strong><?= e($item['nama']) ?></strong>
                <div class="kecil muted"><?= (int) $item['jumlah_buku'] ?> buku</div>
              </div>
              <div class="baris">
                <form class="form-inline" method="post" action="<?= url('kategori/' . (int) $item['id_kategori']) ?>">
                  <?= csrf_field() ?>
                  <label class="sr-only" for="nama-<?= (int) $item['id_kategori'] ?>">Ubah nama kategori</label>
                  <input class="input--pendek" id="nama-<?= (int) $item['id_kategori'] ?>" name="nama" type="text" value="<?= e($item['nama']) ?>">
                  <button class="btn btn--sekunder btn--kecil" type="submit" data-submit>Ubah</button>
                </form>
                <button class="btn btn--sekunder btn--kecil" type="button" data-dialog-open="dialog-kategori-<?= (int) $item['id_kategori'] ?>">Hapus</button>
              </div>
            </div>
            <dialog class="dialog" id="dialog-kategori-<?= (int) $item['id_kategori'] ?>">
              <h3>Hapus Kategori</h3>
              <p class="dialog__teks">Kategori <?= e($item['nama']) ?> akan dihapus.</p>
              <div class="dialog__aksi">
                <button class="btn btn--sekunder" type="button" data-dialog-close>Batal</button>
                <form method="post" action="<?= url('kategori/' . (int) $item['id_kategori'] . '/hapus') ?>">
                  <?= csrf_field() ?>
                  <button class="btn btn--bahaya-solid" type="submit" data-submit>Hapus</button>
                </form>
              </div>
            </dialog>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div>
