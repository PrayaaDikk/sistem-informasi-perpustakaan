<div class="panel">
  <div class="panel__isi">
    <h1>Akses ditolak</h1>
    <p class="halaman-pengantar mt-3"><?= e($pesan ?? 'Anda tidak memiliki akses ke halaman ini.') ?></p>
    <a class="btn btn--sekunder" href="<?= url('/') ?>">Kembali</a>
  </div>
</div>
