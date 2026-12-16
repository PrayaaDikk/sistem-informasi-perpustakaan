<div class="panel">
  <div class="panel__isi">
    <h1>Daftar Anggota</h1>
    <p class="halaman-pengantar mt-3">Buat akun anggota untuk meminjam buku.</p>

    <?php if (isset($errors['umum'])): ?>
      <div class="galat-ringkas mb-4" role="alert"><?= e($errors['umum']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= url('daftar') ?>">
      <?= csrf_field() ?>
      <div class="stack">
        <div class="field">
          <label class="field__label" for="username">Nama pengguna (wajib)</label>
          <input id="username" name="username" type="text" autocomplete="username" value="<?= e($data['username'] ?? '') ?>" required>
          <?php if (isset($errors['username'])): ?><span class="field__galat"><?= e($errors['username']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="nama">Nama lengkap (wajib)</label>
          <input id="nama" name="nama" type="text" autocomplete="name" value="<?= e($data['nama'] ?? '') ?>" required>
          <?php if (isset($errors['nama'])): ?><span class="field__galat"><?= e($errors['nama']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="email">Email (wajib)</label>
          <input id="email" name="email" type="email" autocomplete="email" value="<?= e($data['email'] ?? '') ?>" required>
          <?php if (isset($errors['email'])): ?><span class="field__galat"><?= e($errors['email']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="no_hp">No HP (wajib)</label>
          <input id="no_hp" name="no_hp" type="tel" autocomplete="tel" value="<?= e($data['no_hp'] ?? '') ?>" required>
          <?php if (isset($errors['no_hp'])): ?><span class="field__galat"><?= e($errors['no_hp']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="password">Kata sandi (wajib)</label>
          <input id="password" name="password" type="password" autocomplete="new-password" required>
          <span class="field__bantuan">Minimal 8 karakter.</span>
          <?php if (isset($errors['password'])): ?><span class="field__galat"><?= e($errors['password']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="konfirmasi">Konfirmasi kata sandi (wajib)</label>
          <input id="konfirmasi" name="konfirmasi" type="password" autocomplete="new-password" required>
          <?php if (isset($errors['konfirmasi'])): ?><span class="field__galat"><?= e($errors['konfirmasi']) ?></span><?php endif; ?>
        </div>
        <button class="btn btn--utama" type="submit" data-submit>Daftar</button>
      </div>
    </form>

    <p class="mt-5">Sudah punya akun? <a href="<?= url('masuk') ?>">Masuk</a></p>
  </div>
</div>
