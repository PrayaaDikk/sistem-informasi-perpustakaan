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
  <header class="site-header">
    <div class="site-header__inner">
      <a class="wordmark" href="<?= url('katalog') ?>">Perpustakaan</a>
      <button class="menu-button" type="button" data-menu="nav-anggota" aria-controls="nav-anggota" aria-expanded="false">Menu</button>
      <nav class="nav-member" id="nav-anggota" aria-label="Navigasi anggota">
        <a class="nav-member__link <?= route_is('katalog') ? 'nav-member__link--aktif' : '' ?>" href="<?= url('katalog') ?>">Katalog</a>
        <a class="nav-member__link <?= route_is('riwayat') ? 'nav-member__link--aktif' : '' ?>" href="<?= url('riwayat') ?>">Riwayat &amp; Denda</a>
        <a class="nav-member__link <?= route_is('reservasi') ? 'nav-member__link--aktif' : '' ?>" href="<?= url('reservasi') ?>">Reservasi</a>
      </nav>
      <div class="header-user" id="user-anggota">
        <span><?= e($user['nama'] ?? '') ?></span>
        <span class="header-user__peran">Anggota</span>
        <form method="post" action="<?= url('keluar') ?>">
          <?= csrf_field() ?>
          <button class="btn btn--tautan" type="submit">Keluar</button>
        </form>
      </div>
    </div>
  </header>
  <main class="member-shell">
    <?php \App\Core\View::partial('partials.flash', ['flash' => $flash]); ?>
    <?= $content ?>
  </main>
  <script src="<?= url('assets/js/app.js') ?>" defer></script>
</body>
</html>
