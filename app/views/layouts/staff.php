<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · Perpustakaan</title>
  <link rel="preload" href="<?= url('assets/fonts/Newsreader-Variable.woff2') ?>" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= url('assets/fonts/AtkinsonHyperlegibleNext-Regular.woff2') ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= url('assets/css/tokens.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/base.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/components.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/layout.css') ?>">
</head>
<body>
  <div class="staff-shell">
    <aside class="sidebar" id="sidebar-staf">
      <button class="menu-button" type="button" data-sidebar-menu="sidebar-staf" aria-controls="sidebar-staf" aria-expanded="false">Menu</button>
      <a class="sidebar__wordmark" href="<?= url('/') ?>">Perpustakaan</a>
      <div class="sidebar__group" id="sidebar-utama">
        <?php if (($user['role'] ?? '') === 'petugas'): ?>
          <a class="sidebar__link <?= route_is('pengembalian') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('pengembalian') ?>">Pengembalian</a>
          <a class="sidebar__link <?= route_is('buku') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('buku') ?>">Buku</a>
          <a class="sidebar__link <?= route_is('kategori') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('kategori') ?>">Kategori</a>
          <a class="sidebar__link <?= route_is('anggota') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('anggota') ?>">Anggota</a>
          <a class="sidebar__link <?= route_is('denda') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('denda') ?>">Denda</a>
          <a class="sidebar__link <?= route_is('reservasi') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('reservasi') ?>">Reservasi</a>
        <?php endif; ?>
        <a class="sidebar__link <?= route_is('laporan') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('laporan') ?>">Laporan</a>
      </div>
      <?php if (($user['role'] ?? '') === 'admin'): ?>
        <div class="sidebar__group" id="sidebar-admin">
          <span class="sidebar__label">Admin</span>
          <a class="sidebar__link <?= route_is('petugas') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('petugas') ?>">Petugas</a>
          <a class="sidebar__link <?= route_is('aturan') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('aturan') ?>">Aturan</a>
          <a class="sidebar__link <?= route_is('reservasi') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('reservasi') ?>">Reservasi</a>
          <a class="sidebar__link <?= route_is('backup') ? 'sidebar__link--aktif' : '' ?>" href="<?= url('backup') ?>">Backup</a>
        </div>
      <?php endif; ?>
      <div class="sidebar__akun">
        <div class="sidebar__nama"><?= e($user['nama'] ?? '') ?></div>
        <div class="sidebar__peran"><?= e(ucfirst($user['role'] ?? '')) ?></div>
        <form method="post" action="<?= url('keluar') ?>" class="mt-2">
          <?= csrf_field() ?>
          <button class="btn btn--tautan" type="submit">Keluar</button>
        </form>
      </div>
    </aside>
    <main class="staff-main">
      <div class="staff-main__inner">
        <?php \App\Core\View::partial('partials.flash', ['flash' => $flash]); ?>
        <?= $content ?>
      </div>
    </main>
  </div>
  <script src="<?= url('assets/js/app.js') ?>" defer></script>
</body>
</html>
