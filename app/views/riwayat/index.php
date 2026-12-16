<h1 class="halaman-judul">Riwayat &amp; Denda</h1>
<p class="halaman-pengantar">Lihat peminjaman Anda dan denda yang tercatat.</p>

<nav class="tab" aria-label="Jenis riwayat">
  <a class="tab__item <?= $tab === 'peminjaman' ? 'tab__item--aktif' : '' ?>" href="<?= url('riwayat') ?>?tab=peminjaman">Peminjaman</a>
  <a class="tab__item <?= $tab === 'denda' ? 'tab__item--aktif' : '' ?>" href="<?= url('riwayat') ?>?tab=denda">Denda</a>
</nav>

<?php if ($tab === 'peminjaman'): ?>
  <?php if ($peminjaman === []): ?>
    <div class="panel"><div class="panel__isi text-center muted">Belum ada data peminjaman.</div></div>
  <?php else: ?>
    <div class="tabel-wrap"><table class="tabel">
      <thead><tr>
        <th scope="col">ID</th><th scope="col">Buku</th><th scope="col">Jumlah</th><th scope="col">Tgl pinjam</th>
        <th scope="col">Jatuh tempo</th><th scope="col">Tgl kembali</th><th scope="col">Status</th>
        <th scope="col">Perpanjangan</th><th scope="col">Denda</th><th scope="col">Aksi</th>
      </tr></thead>
      <tbody>
        <?php foreach ($peminjaman as $row): ?>
          <?php
          $statusTampil = ($row['status'] === 'dipinjam' && $row['tanggal_jatuh_tempo'] < date('Y-m-d'))
              ? 'terlambat'
              : $row['status'];
          ?>
          <tr>
            <td class="kode" data-label="ID"><a class="btn btn--tautan" href="<?= url('peminjaman/' . (int) $row['id_peminjaman']) ?>">#<?= (int) $row['id_peminjaman'] ?></a></td>
            <td data-label="Buku"><?= e($row['judul']) ?><br><span class="kode kecil"><?= e($row['isbn']) ?></span></td>
            <td class="angka" data-label="Jumlah"><?= (int) $row['jumlah'] ?></td>
            <td class="kode" data-label="Tgl pinjam"><?= e($row['tanggal_pinjam']) ?></td>
            <td class="kode" data-label="Jatuh tempo"><?= e($row['tanggal_jatuh_tempo']) ?></td>
            <td class="kode" data-label="Tgl kembali"><?= e($row['tanggal_kembali'] ?? '—') ?></td>
            <td data-label="Status"><?= status_badge($statusTampil) ?></td>
            <td data-label="Perpanjangan"><?= (int) $row['jumlah_perpanjang'] ?> dari maks <?= (int) $maksPerpanjang ?></td>
            <td data-label="Denda"><?= $row['id_denda'] !== null ? rupiah($row['nominal']) . ' · ' . status_badge($row['status_bayar']) : '—' ?></td>
            <td data-label="Aksi">
              <div class="tabel__aksi">
                <?php if ($row['status'] === 'dipinjam'): ?>
                  <form method="post" action="<?= url('peminjaman/' . (int) $row['id_peminjaman'] . '/perpanjang') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn--sekunder btn--kecil" type="submit" data-submit>Perpanjang</button>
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
<?php else: ?>
  <?php if ($denda === []): ?>
    <div class="panel"><div class="panel__isi text-center muted">Belum ada data denda.</div></div>
  <?php else: ?>
    <div class="tabel-wrap"><table class="tabel">
      <thead><tr>
        <th scope="col">Peminjaman</th><th scope="col">Buku</th><th scope="col">Hari</th>
        <th scope="col">Nominal</th><th scope="col">Status bayar</th><th scope="col">Tgl bayar</th>
      </tr></thead>
      <tbody>
        <?php foreach ($denda as $row): ?>
          <tr>
            <td class="kode" data-label="Peminjaman"><a class="btn btn--tautan" href="<?= url('peminjaman/' . (int) $row['id_peminjaman']) ?>">#<?= (int) $row['id_peminjaman'] ?></a></td>
            <td data-label="Buku"><?= e($row['judul']) ?></td>
            <td class="angka" data-label="Hari"><?= (int) $row['jumlah_hari'] ?></td>
            <td class="angka" data-label="Nominal"><?= rupiah($row['nominal']) ?></td>
            <td data-label="Status bayar"><?= status_badge($row['status_bayar']) ?></td>
            <td class="kode" data-label="Tgl bayar"><?= e($row['tanggal_bayar'] ?? '—') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
<?php endif; ?>
