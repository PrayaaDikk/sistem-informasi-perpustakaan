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
    <?php if (($user['role'] ?? '') === 'anggota' && !empty($user['id_anggota'])): ?>
      <?php $notifikasiBelumDibaca = \App\Services\NotifikasiService::terbaruBelumDibaca((int) $user['id_anggota']); ?>
      <?php $jumlahNotifikasi = \App\Services\NotifikasiService::jumlahBelumDibaca((int) $user['id_anggota']); ?>
      <?php if ($jumlahNotifikasi > 0): ?>
        <section class="panel mb-5" aria-label="Notifikasi">
          <div class="panel__isi">
            <div class="baris baris--antara mb-4">
              <div>
                <h2 class="mt-0 mb-1">Notifikasi</h2>
                <p class="muted mt-0 mb-0"><?= (int) $jumlahNotifikasi ?> belum dibaca.</p>
              </div>
              <form method="post" action="<?= url('notifikasi/baca') ?>">
                <?= csrf_field() ?>
                <button class="btn btn--sekunder btn--kecil" type="submit">Tandai sudah dibaca</button>
              </form>
            </div>
            <ul class="mt-0 mb-0">
              <?php foreach ($notifikasiBelumDibaca as $notif): ?>
                <li class="mb-2">
                  <strong><?= e($notif['judul']) ?></strong><br>
                  <span><?= e($notif['pesan']) ?></span>
                  <div class="kecil muted"><?= e($notif['dibuat_pada']) ?></div>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </section>
      <?php endif; ?>
    <?php endif; ?>
    <?= $content ?>
  </main>
  <script src="<?= url('assets/js/app.js') ?>" defer></script>
</body>
</html>
