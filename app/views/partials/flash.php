<?php if (!empty($flash)): ?>
  <?php
  $jenis = $flash['type'] ?? 'info';
  $penanda = ['success' => 'Berhasil.', 'danger' => 'Ditolak.', 'warning' => 'Perhatian.', 'info' => 'Info.'][$jenis] ?? 'Info.';
  $peran = in_array($jenis, ['danger', 'warning'], true) ? 'alert' : 'status';
  ?>
  <div class="pesan pesan--<?= e($jenis) ?>" role="<?= $peran ?>">
    <div class="pesan__isi"><strong><?= e($penanda) ?></strong> <?= e($flash['message'] ?? '') ?></div>
    <button class="pesan__tutup" type="button" data-flash-close>Tutup</button>
  </div>
<?php endif; ?>
