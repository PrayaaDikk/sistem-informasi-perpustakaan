<?php $nilai = static fn(string $kunci): string => e($buku[$kunci] ?? ''); ?>
<div class="staff-topbar">
  <div>
    <a class="btn btn--tautan" href="<?= url('buku') ?>">← Buku</a>
    <h1 class="mt-3"><?= $mode === 'tambah' ? 'Tambah Buku' : 'Ubah Buku' ?></h1>
  </div>
</div>

<div class="panel panel--sempit">
  <div class="panel__isi">
    <?php if (isset($errors['umum'])): ?><div class="galat-ringkas mb-4" role="alert"><?= e($errors['umum']) ?></div><?php endif; ?>
    <form method="post" action="<?= $mode === 'tambah' ? url('buku') : url('buku/' . (int) ($buku['id_buku'] ?? 0)) ?>">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="field form-grid__penuh">
          <label class="field__label" for="judul">Judul (wajib)</label>
          <input id="judul" name="judul" type="text" value="<?= $nilai('judul') ?>" required>
          <?php if (isset($errors['judul'])): ?><span class="field__galat"><?= e($errors['judul']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="isbn">ISBN (wajib)</label>
          <input id="isbn" name="isbn" type="text" class="kode" value="<?= $nilai('isbn') ?>" required>
          <?php if (isset($errors['isbn'])): ?><span class="field__galat"><?= e($errors['isbn']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="id_kategori">Kategori (wajib)</label>
          <select id="id_kategori" name="id_kategori" required>
            <option value="">Pilih kategori</option>
            <?php foreach ($kategori as $item): ?>
              <option value="<?= (int) $item['id_kategori'] ?>" <?= (int) ($buku['id_kategori'] ?? 0) === (int) $item['id_kategori'] ? 'selected' : '' ?>><?= e($item['nama']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['id_kategori'])): ?><span class="field__galat"><?= e($errors['id_kategori']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="pengarang">Pengarang (wajib)</label>
          <input id="pengarang" name="pengarang" type="text" value="<?= $nilai('pengarang') ?>" required>
          <?php if (isset($errors['pengarang'])): ?><span class="field__galat"><?= e($errors['pengarang']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="penerbit">Penerbit (wajib)</label>
          <input id="penerbit" name="penerbit" type="text" value="<?= $nilai('penerbit') ?>" required>
          <?php if (isset($errors['penerbit'])): ?><span class="field__galat"><?= e($errors['penerbit']) ?></span><?php endif; ?>
        </div>
        <div class="field field--pendek">
          <label class="field__label" for="tahun_terbit">Tahun terbit (wajib)</label>
          <input id="tahun_terbit" name="tahun_terbit" type="number" min="1000" max="<?= (int) date('Y') + 1 ?>" value="<?= e((string) ($buku['tahun_terbit'] ?? '')) ?>" required>
          <?php if (isset($errors['tahun_terbit'])): ?><span class="field__galat"><?= e($errors['tahun_terbit']) ?></span><?php endif; ?>
        </div>
        <div class="field field--pendek">
          <label class="field__label" for="stok">Stok (wajib)</label>
          <input id="stok" name="stok" type="number" min="0" value="<?= e((string) ($buku['stok'] ?? 0)) ?>" required>
          <?php if (isset($errors['stok'])): ?><span class="field__galat"><?= e($errors['stok']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="lokasi_rak">Lokasi rak (wajib)</label>
          <input id="lokasi_rak" name="lokasi_rak" type="text" class="kode" value="<?= $nilai('lokasi_rak') ?>" required>
          <?php if (isset($errors['lokasi_rak'])): ?><span class="field__galat"><?= e($errors['lokasi_rak']) ?></span><?php endif; ?>
        </div>
      </div>
      <div class="mt-6">
        <button class="btn btn--utama" type="submit" data-submit>Simpan</button>
        <a class="btn btn--sekunder" href="<?= url('buku') ?>">Batal</a>
      </div>
    </form>
  </div>
</div>
