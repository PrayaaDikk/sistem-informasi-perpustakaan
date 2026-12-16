<div class="baris baris--antara mb-5">
  <div>
    <a class="btn btn--tautan" href="<?= url($kembali) ?>">← Kembali</a>
    <h1 class="halaman-judul mt-3">Detail Peminjaman #<?= (int) $peminjaman['id_peminjaman'] ?></h1>
    <p class="halaman-pengantar mt-2 mb-0">Ringkasan transaksi, buku, dan denda terkait.</p>
  </div>
  <?= status_badge($statusTampil) ?>
</div>

<div class="panel mb-5">
  <div class="panel__isi">
    <h3>Data Peminjaman</h3>
    <dl class="dl-data mt-4">
      <dt>ID peminjaman</dt><dd class="kode">#<?= (int) $peminjaman['id_peminjaman'] ?></dd>
      <dt>Anggota</dt><dd><?= e($peminjaman['nama_anggota']) ?> <span class="kode kecil"><?= e($peminjaman['nomor_anggota']) ?></span></dd>
      <dt>Buku</dt><dd><?= e($peminjaman['judul']) ?> <span class="kode kecil"><?= e($peminjaman['isbn']) ?></span></dd>
      <dt>Jumlah</dt><dd class="kode"><?= (int) $peminjaman['jumlah'] ?></dd>
      <dt>Lokasi rak</dt><dd class="kode"><?= e($peminjaman['lokasi_rak']) ?></dd>
      <dt>Tanggal pinjam</dt><dd class="kode"><?= e($peminjaman['tanggal_pinjam']) ?></dd>
      <dt>Jatuh tempo</dt><dd class="kode"><?= e($peminjaman['tanggal_jatuh_tempo']) ?></dd>
      <dt>Tanggal kembali</dt><dd class="kode"><?= e($peminjaman['tanggal_kembali'] ?? '—') ?></dd>
      <dt>Perpanjangan</dt><dd class="kode"><?= (int) $peminjaman['jumlah_perpanjang'] ?> dari maks <?= (int) $maksPerpanjang ?></dd>
      <dt>Petugas</dt><dd><?= e($peminjaman['nama_petugas'] ?? '—') ?></dd>
    </dl>
  </div>
</div>

<?php if ($statusTampil === 'terlambat'): ?>
  <div class="pesan pesan--warning mb-5"><span class="pesan__isi"><strong>Perhatian.</strong> Peminjaman terlambat <?= (int) $hariTerlambat ?> hari.</span></div>
<?php endif; ?>

<?php if ($peminjaman['id_denda'] !== null): ?>
  <div class="panel mb-5">
    <div class="panel__isi">
      <h3>Denda Keterlambatan</h3>
      <dl class="dl-data mt-4">
        <dt>ID denda</dt><dd class="kode">#<?= (int) $peminjaman['id_denda'] ?></dd>
        <dt>Jumlah hari</dt><dd class="kode"><?= (int) $peminjaman['jumlah_hari'] ?> hari</dd>
        <dt>Nominal</dt><dd class="kode"><?= rupiah($peminjaman['nominal']) ?></dd>
        <dt>Status bayar</dt><dd><?= status_badge($peminjaman['status_bayar']) ?></dd>
        <dt>Tanggal bayar</dt><dd class="kode"><?= e($peminjaman['tanggal_bayar'] ?? '—') ?></dd>
      </dl>
    </div>
  </div>
<?php endif; ?>

<div class="no-print">
  <div class="tabel__aksi">
    <?php if ($bisaPerpanjang): ?>
      <form method="post" action="<?= url('peminjaman/' . (int) $peminjaman['id_peminjaman'] . '/perpanjang') ?>">
        <?= csrf_field() ?>
        <button class="btn btn--utama" type="submit" data-submit>Perpanjang</button>
      </form>
    <?php endif; ?>
    <?php if ($bisaProses): ?>
      <a class="btn btn--utama" href="<?= url('pengembalian') ?>?cari=<?= (int) $peminjaman['id_peminjaman'] ?>">Proses Pengembalian</a>
      <a class="btn btn--sekunder" href="<?= url('pengembalian/' . (int) $peminjaman['id_peminjaman']) ?>">Detail Pengembalian</a>
    <?php endif; ?>
    <?php if ($bisaLihatBukti): ?>
      <a class="btn btn--sekunder" href="<?= url('pengembalian/' . (int) $peminjaman['id_peminjaman'] . '/bukti') ?>">Bukti Pengembalian</a>
    <?php endif; ?>
    <a class="btn btn--sekunder" href="<?= url($kembali) ?>">Kembali ke Daftar</a>
  </div>
</div>
