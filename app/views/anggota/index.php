<div class="staff-topbar">
  <div>
    <h1>Anggota</h1>
    <p class="halaman-pengantar mt-2 mb-0">Kelola data anggota dan status keanggotaan.</p>
  </div>
  <a class="btn btn--utama" href="<?= url('anggota/tambah') ?>">Tambah Anggota</a>
</div>

<form class="pencarian mb-5" method="get" action="<?= url('anggota') ?>">
  <label class="sr-only" for="cari">Cari anggota</label>
  <input id="cari" name="q" type="search" placeholder="Cari nama, nomor anggota, atau email" value="<?= e($cari) ?>">
  <button class="btn btn--utama" type="submit">Cari</button>
</form>

<?php if ($anggota === []): ?>
  <div class="panel"><div class="panel__isi text-center muted">Belum ada data anggota.</div></div>
<?php else: ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">Nomor</th><th scope="col">Nama</th><th scope="col">Email</th>
      <th scope="col">No HP</th><th scope="col">Status</th><th scope="col">Masa berlaku</th><th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($anggota as $item): ?>
        <tr>
          <td class="kode" data-label="Nomor"><?= e($item['nomor_anggota']) ?></td>
          <td data-label="Nama"><?= e($item['nama']) ?><br><span class="kecil muted"><?= e($item['username']) ?></span></td>
          <td data-label="Email"><?= e($item['email']) ?></td>
          <td class="kode" data-label="No HP"><?= e($item['no_hp']) ?></td>
          <td data-label="Status"><?= status_badge($item['status']) ?></td>
          <td class="kode" data-label="Masa berlaku"><?= e($item['masa_berlaku']) ?></td>
          <td data-label="Aksi">
            <div class="tabel__aksi">
              <a class="btn btn--tautan" href="<?= url('anggota/' . (int) $item['id_anggota'] . '/ubah') ?>">Ubah</a>
              <button class="btn btn--sekunder btn--kecil" type="button" data-dialog-open="dialog-anggota-<?= (int) $item['id_anggota'] ?>">Hapus</button>
            </div>
          </td>
        </tr>
        <dialog class="dialog" id="dialog-anggota-<?= (int) $item['id_anggota'] ?>">
          <h3>Hapus Anggota</h3>
          <p class="dialog__teks">Anggota <?= e($item['nama']) ?> akan dihapus beserta akunnya.</p>
          <div class="dialog__aksi">
            <button class="btn btn--sekunder" type="button" data-dialog-close>Batal</button>
            <form method="post" action="<?= url('anggota/' . (int) $item['id_anggota'] . '/hapus') ?>">
              <?= csrf_field() ?>
              <button class="btn btn--bahaya-solid" type="submit" data-submit>Hapus</button>
            </form>
          </div>
        </dialog>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
