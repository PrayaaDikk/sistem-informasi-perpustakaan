<div class="baris baris--antara mb-5">
  <div>
    <a class="btn btn--tautan" href="<?= url('pengembalian') ?>">← Kembali</a>
    <h1 class="halaman-judul mt-3">Detail Pengembalian #<?= (int) $data['id_peminjaman'] ?></h1>
    <p class="halaman-pengantar mt-2 mb-0">Ringkasan peminjaman, pengembalian, dan denda terkait.</p>
  </div>
  <?= status_badge($data['status_peminjaman']) ?>
</div>

<div class="panel mb-5">
  <div class="panel__isi">
    <dl class="dl-data">
      <dt>ID peminjaman</dt><dd class="kode">#<?= (int) $data['id_peminjaman'] ?></dd>
      <dt>Status</dt><dd><?= status_badge($data['status_peminjaman']) ?></dd>
      <dt>Anggota</dt><dd><?= e($data['nama_anggota']) ?> <span class="kode kecil"><?= e($data['nomor_anggota']) ?></span></dd>
      <dt>Buku</dt><dd><?= e($data['judul']) ?> <span class="kode kecil"><?= e($data['isbn']) ?></span></dd>
      <dt>Jumlah</dt><dd class="kode"><?= (int) $data['jumlah'] ?></dd>
      <dt>Lokasi rak</dt><dd class="kode"><?= e($data['lokasi_rak']) ?></dd>
      <dt>Tanggal pinjam</dt><dd class="kode"><?= e($data['tanggal_pinjam']) ?></dd>
      <dt>Jatuh tempo</dt><dd class="kode"><?= e($data['tanggal_jatuh_tempo']) ?></dd>
      <dt>Tanggal kembali</dt><dd class="kode"><?= e($data['tanggal_kembali'] ?? '—') ?></dd>
      <dt>Hari terlambat</dt><dd class="kode"><?= (int) $data['hari_terlambat'] ?></dd>
      <dt>Perpanjangan</dt><dd class="kode"><?= (int) $data['jumlah_perpanjang'] ?></dd>
      <dt>Petugas</dt><dd><?= e($data['nama_petugas'] ?? '—') ?></dd>
    </dl>
  </div>
</div>

<?php if ($data['id_denda'] !== null): ?>
  <div class="panel mb-5">
    <div class="panel__isi">
      <h3>Denda Keterlambatan</h3>
      <dl class="dl-data mt-4">
        <dt>ID denda</dt><dd class="kode">#<?= (int) $data['id_denda'] ?></dd>
        <dt>Jumlah hari</dt><dd class="kode"><?= (int) $data['jumlah_hari'] ?> hari</dd>
        <dt>Nominal</dt><dd class="kode"><?= rupiah($data['nominal']) ?></dd>
        <dt>Status bayar</dt><dd><?= status_badge($data['status_bayar']) ?></dd>
        <dt>Tanggal bayar</dt><dd class="kode"><?= e($data['tanggal_bayar'] ?? '—') ?></dd>
      </dl>
    </div>
  </div>
<?php endif; ?>

<div class="no-print">
  <div class="tabel__aksi">
    <?php if (in_array($data['status_peminjaman'], ['dipinjam', 'terlambat'], true) && $data['tanggal_kembali'] === null): ?>
      <a class="btn btn--utama" href="<?= url('pengembalian') ?>?cari=<?= (int) $data['id_peminjaman'] ?>">Proses Pengembalian</a>
    <?php else: ?>
      <a class="btn btn--utama" href="<?= url('pengembalian/' . (int) $data['id_peminjaman'] . '/bukti') ?>">Lihat Bukti</a>
      <a class="btn btn--sekunder" href="<?= url('pengembalian/' . (int) $data['id_peminjaman'] . '/cetak') ?>">Cetak Bukti</a>
    <?php endif; ?>
    <a class="btn btn--sekunder" href="<?= url('peminjaman/' . (int) $data['id_peminjaman']) ?>">Detail Peminjaman</a>
    <a class="btn btn--sekunder" href="<?= url('pengembalian') ?>">Kembali ke Daftar</a>
  </div>
</div>
