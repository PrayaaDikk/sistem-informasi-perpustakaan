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
      <a class="wordmark" href="<?= url('/') ?>">Perpustakaan</a>
      <a class="btn btn--tautan" href="<?= url('masuk') ?>">Masuk</a>
    </div>
  </header>
  <main class="auth-shell">
    <?php \App\Core\View::partial('partials.flash', ['flash' => $flash]); ?>
    <?= $content ?>
  </main>
  <script src="<?= url('assets/js/app.js') ?>" defer></script>
</body>
</html>
