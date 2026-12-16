<?php $nilai = static fn(string $kunci): string => e($anggota[$kunci] ?? ''); ?>
<div class="staff-topbar">
  <div>
    <a class="btn btn--tautan" href="<?= url('anggota') ?>">← Anggota</a>
    <h1 class="mt-3"><?= $mode === 'tambah' ? 'Tambah Anggota' : 'Ubah Anggota' ?></h1>
  </div>
</div>

<div class="panel" style="max-width: 760px">
  <div class="panel__isi">
    <?php if (isset($errors['umum'])): ?><div class="galat-ringkas mb-4" role="alert"><?= e($errors['umum']) ?></div><?php endif; ?>
    <form method="post" action="<?= $mode === 'tambah' ? url('anggota') : url('anggota/' . (int) ($anggota['id_anggota'] ?? 0)) ?>">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="field">
          <label class="field__label" for="username">Nama pengguna (wajib)</label>
          <input id="username" name="username" type="text" value="<?= $nilai('username') ?>" required>
          <?php if (isset($errors['username'])): ?><span class="field__galat"><?= e($errors['username']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="nomor_anggota">Nomor anggota (wajib)</label>
          <input id="nomor_anggota" name="nomor_anggota" type="text" class="kode" value="<?= $nilai('nomor_anggota') ?>" required>
          <?php if (isset($errors['nomor_anggota'])): ?><span class="field__galat"><?= e($errors['nomor_anggota']) ?></span><?php endif; ?>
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
          <label class="field__label" for="email">Email (wajib)</label>
          <input id="email" name="email" type="email" value="<?= $nilai('email') ?>" required>
          <?php if (isset($errors['email'])): ?><span class="field__galat"><?= e($errors['email']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="no_hp">No HP (wajib)</label>
          <input id="no_hp" name="no_hp" type="tel" value="<?= $nilai('no_hp') ?>" required>
          <?php if (isset($errors['no_hp'])): ?><span class="field__galat"><?= e($errors['no_hp']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="status">Status (wajib)</label>
          <select id="status" name="status" required>
            <?php foreach ($status as $opsi): ?>
              <option value="<?= e($opsi) ?>" <?= ($anggota['status'] ?? 'aktif') === $opsi ? 'selected' : '' ?>><?= e(ucfirst($opsi)) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['status'])): ?><span class="field__galat"><?= e($errors['status']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="masa_berlaku">Masa berlaku (wajib)</label>
          <input id="masa_berlaku" name="masa_berlaku" type="date" value="<?= $nilai('masa_berlaku') ?>" required>
          <?php if (isset($errors['masa_berlaku'])): ?><span class="field__galat"><?= e($errors['masa_berlaku']) ?></span><?php endif; ?>
        </div>
      </div>
      <div class="mt-6">
        <button class="btn btn--utama" type="submit" data-submit>Simpan</button>
        <a class="btn btn--sekunder" href="<?= url('anggota') ?>">Batal</a>
      </div>
    </form>
  </div>
</div>
