<div class="staff-topbar">
  <div>
    <h1>Backup Data</h1>
    <p class="halaman-pengantar mt-2 mb-0">Unduh salinan struktur dan data database dalam berkas SQL.</p>
  </div>
</div>

<div class="panel panel--sempit">
  <div class="panel__isi">
    <p>Backup dibuat langsung dari database saat tombol ditekan. Simpan berkas di tempat yang aman.</p>
    <div class="mt-5">
      <button class="btn btn--utama" type="button" data-dialog-open="dialog-backup">Buat Backup</button>
    </div>
  </div>
</div>

<dialog class="dialog" id="dialog-backup">
  <h3>Buat Backup</h3>
  <p class="dialog__teks">Berkas SQL akan diunduh ke perangkat Anda.</p>
  <div class="dialog__aksi">
    <button class="btn btn--sekunder" type="button" data-dialog-close>Batal</button>
    <form method="post" action="<?= url('backup') ?>">
      <?= csrf_field() ?>
      <button class="btn btn--utama" type="submit" data-submit>Buat Backup</button>
    </form>
  </div>
</dialog>
