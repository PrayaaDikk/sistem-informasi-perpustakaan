<div class="staff-topbar">
  <div>
    <h1>Petugas</h1>
    <p class="halaman-pengantar mt-2 mb-0">Kelola akun dan profil petugas.</p>
  </div>
  <a class="btn btn--utama" href="<?= url('petugas/tambah') ?>">Tambah Petugas</a>
</div>

<?php if ($petugas === []): ?>
  <div class="panel"><div class="panel__isi text-center muted">Belum ada data petugas.</div></div>
<?php else: ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">Nama</th><th scope="col">Jabatan</th><th scope="col">Akun</th><th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($petugas as $item): ?>
        <tr>
          <td data-label="Nama"><?= e($item['nama']) ?></td>
          <td data-label="Jabatan"><?= e($item['jabatan']) ?></td>
          <td class="kode" data-label="Akun"><?= e($item['username']) ?></td>
          <td data-label="Aksi">
            <div class="tabel__aksi">
              <a class="btn btn--tautan" href="<?= url('petugas/' . (int) $item['id_petugas'] . '/ubah') ?>">Ubah</a>
              <button class="btn btn--sekunder btn--kecil" type="button" data-dialog-open="dialog-petugas-<?= (int) $item['id_petugas'] ?>">Hapus</button>
            </div>
          </td>
        </tr>
        <dialog class="dialog" id="dialog-petugas-<?= (int) $item['id_petugas'] ?>">
          <h3>Hapus Petugas</h3>
          <p class="dialog__teks">Petugas <?= e($item['nama']) ?> akan dihapus beserta akunnya.</p>
          <div class="dialog__aksi">
            <button class="btn btn--sekunder" type="button" data-dialog-close>Batal</button>
            <form method="post" action="<?= url('petugas/' . (int) $item['id_petugas'] . '/hapus') ?>">
              <?= csrf_field() ?>
              <button class="btn btn--bahaya-solid" type="submit" data-submit>Hapus</button>
            </form>
          </div>
        </dialog>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
