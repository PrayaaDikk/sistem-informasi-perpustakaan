<div class="staff-topbar">
  <div>
    <h1>Denda</h1>
    <p class="halaman-pengantar mt-2 mb-0">Lihat denda dan catat pembayaran yang dilakukan anggota.</p>
  </div>
</div>

<?php if ($denda === []): ?>
  <div class="panel"><div class="panel__isi text-center muted">Belum ada data denda.</div></div>
<?php else: ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">Peminjaman</th><th scope="col">Anggota</th><th scope="col">Buku</th>
      <th scope="col">Hari</th><th scope="col">Nominal</th><th scope="col">Status bayar</th>
      <th scope="col">Tgl bayar</th><th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($denda as $item): ?>
        <tr>
          <td class="kode" data-label="Peminjaman">#<?= (int) $item['id_peminjaman'] ?></td>
          <td data-label="Anggota"><?= e($item['nama_anggota']) ?></td>
          <td data-label="Buku"><?= e($item['judul']) ?></td>
          <td class="angka" data-label="Hari"><?= (int) $item['jumlah_hari'] ?></td>
          <td class="angka" data-label="Nominal"><?= rupiah($item['nominal']) ?></td>
          <td data-label="Status bayar"><?= status_badge($item['status_bayar']) ?></td>
          <td class="kode" data-label="Tgl bayar"><?= e($item['tanggal_bayar'] ?? '—') ?></td>
          <td data-label="Aksi">
            <div class="tabel__aksi">
              <?php if ($item['status_bayar'] === 'belum lunas'): ?>
                <form method="post" action="<?= url('denda/' . (int) $item['id_denda'] . '/bayar') ?>">
                  <?= csrf_field() ?>
                  <button class="btn btn--sekunder btn--kecil" type="submit" data-submit>Catat Pembayaran</button>
                </form>
              <?php else: ?>
                <span class="muted">—</span>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
