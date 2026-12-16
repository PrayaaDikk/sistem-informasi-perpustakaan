<?php $nilai = static fn(string $kunci): string => e($petugas[$kunci] ?? ''); ?>
<div class="staff-topbar">
  <div>
    <a class="btn btn--tautan" href="<?= url('petugas') ?>">← Petugas</a>
    <h1 class="mt-3"><?= $mode === 'tambah' ? 'Tambah Petugas' : 'Ubah Petugas' ?></h1>
  </div>
</div>

<div class="panel panel--sempit">
  <div class="panel__isi">
    <?php if (isset($errors['umum'])): ?><div class="galat-ringkas mb-4" role="alert"><?= e($errors['umum']) ?></div><?php endif; ?>
    <form method="post" action="<?= $mode === 'tambah' ? url('petugas') : url('petugas/' . (int) ($petugas['id_petugas'] ?? 0)) ?>">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="field">
          <label class="field__label" for="username">Nama pengguna (wajib)</label>
          <input id="username" name="username" type="text" value="<?= $nilai('username') ?>" required>
          <?php if (isset($errors['username'])): ?><span class="field__galat"><?= e($errors['username']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="password"><?= $mode === 'tambah' ? 'Kata sandi (wajib)' : 'Kata sandi baru' ?></label>
          <input id="password" name="password" type="password" <?= $mode === 'tambah' ? 'required' : '' ?>>
          <span class="field__bantuan">Kosongkan untuk mempertahankan kata sandi lama.</span>
          <?php if (isset($errors['password'])): ?><span class="field__galat"><?= e($errors['password']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="nama">Nama (wajib)</label>
          <input id="nama" name="nama" type="text" value="<?= $nilai('nama') ?>" required>
          <?php if (isset($errors['nama'])): ?><span class="field__galat"><?= e($errors['nama']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="jabatan">Jabatan (wajib)</label>
          <input id="jabatan" name="jabatan" type="text" value="<?= $nilai('jabatan') ?>" required>
          <?php if (isset($errors['jabatan'])): ?><span class="field__galat"><?= e($errors['jabatan']) ?></span><?php endif; ?>
        </div>
      </div>
      <div class="mt-6">
        <button class="btn btn--utama" type="submit" data-submit>Simpan</button>
        <a class="btn btn--sekunder" href="<?= url('petugas') ?>">Batal</a>
      </div>
    </form>
  </div>
</div>
