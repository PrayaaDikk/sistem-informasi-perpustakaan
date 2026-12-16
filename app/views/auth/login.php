<div class="panel">
  <div class="panel__isi">
    <h1>Masuk</h1>
    <p class="halaman-pengantar mt-3">Masuk untuk mengelola peminjaman dan reservasi Anda.</p>

    <?php if (isset($errors['login'])): ?>
      <div class="galat-ringkas mb-4" role="alert"><?= e($errors['login']) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= url('masuk') ?>">
      <?= csrf_field() ?>
      <div class="stack">
        <div class="field">
          <label class="field__label" for="username">Nama pengguna (wajib)</label>
          <input id="username" name="username" type="text" autocomplete="username" value="<?= e($username ?? '') ?>" required>
        </div>
        <div class="field">
          <label class="field__label" for="password">Kata sandi (wajib)</label>
          <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn--utama" type="submit" data-submit>Masuk</button>
      </div>
    </form>

    <p class="mt-5">Belum punya akun? <a href="<?= url('daftar') ?>">Daftar sebagai anggota</a></p>
  </div>
</div>
