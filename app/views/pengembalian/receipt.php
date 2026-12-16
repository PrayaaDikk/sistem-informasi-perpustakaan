<div class="cetak">
  <h1 class="cetak-judul">Bukti Pengembalian</h1>
  <p><?= e($data['nama_perpustakaan']) ?></p>

  <table class="cetak-tabel">
    <tbody>
      <tr><th scope="row">ID peminjaman</th><td class="cetak-kode">#<?= (int) $data['id_peminjaman'] ?></td></tr>
      <tr><th scope="row">Nama anggota</th><td><?= e($data['nama_anggota']) ?></td></tr>
      <tr><th scope="row">Nomor anggota</th><td class="cetak-kode"><?= e($data['nomor_anggota']) ?></td></tr>
      <tr><th scope="row">Judul buku</th><td><?= e($data['judul']) ?></td></tr>
      <tr><th scope="row">ISBN</th><td class="cetak-kode"><?= e($data['isbn']) ?></td></tr>
      <tr><th scope="row">Jumlah</th><td><?= (int) $data['jumlah'] ?></td></tr>
      <tr><th scope="row">Tanggal pinjam</th><td class="cetak-kode"><?= e($data['tanggal_pinjam']) ?></td></tr>
      <tr><th scope="row">Jatuh tempo</th><td class="cetak-kode"><?= e($data['tanggal_jatuh_tempo']) ?></td></tr>
      <tr><th scope="row">Tanggal kembali</th><td class="cetak-kode"><?= e($data['tanggal_kembali'] ?? date('Y-m-d')) ?></td></tr>
      <tr><th scope="row">Hari terlambat</th><td><?= (int) $data['hari_terlambat'] ?></td></tr>
      <tr><th scope="row">Nominal denda</th><td><?= rupiah($data['nominal'] ?? 0) ?> · <?= e($data['status_bayar'] ?? 'tidak ada') ?></td></tr>
      <tr><th scope="row">Nama petugas</th><td><?= e($data['nama_petugas'] ?? '—') ?></td></tr>
    </tbody>
  </table>
</div>
