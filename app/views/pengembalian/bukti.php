<div class="staff-topbar">
  <div>
    <h1>Bukti Pengembalian</h1>
    <p class="halaman-pengantar mt-2 mb-0">Pengembalian telah diproses. Cetak bukti untuk anggota.</p>
  </div>
  <a class="btn btn--utama" href="<?= url('pengembalian/' . (int) $data['id_peminjaman'] . '/cetak') ?>">Cetak Bukti</a>
</div>

<div class="panel">
  <div class="panel__isi">
    <div class="ringkas">
      <div class="ringkas__item">
        <span class="ringkas__label">ID peminjaman</span>
        <span class="ringkas__nilai ringkas__nilai--kecil kode">#<?= (int) $data['id_peminjaman'] ?></span>
      </div>
      <div class="ringkas__item">
        <span class="ringkas__label">Nama anggota</span>
        <span class="ringkas__nilai ringkas__nilai--kecil"><?= e($data['nama_anggota']) ?></span>
      </div>
      <div class="ringkas__item">
        <span class="ringkas__label">Buku</span>
        <span class="ringkas__nilai ringkas__nilai--kecil"><?= e($data['judul']) ?></span>
      </div>
      <div class="ringkas__item">
        <span class="ringkas__label">Tgl kembali</span>
        <span class="ringkas__nilai ringkas__nilai--kecil kode"><?= e($data['tanggal_kembali'] ?? date('Y-m-d')) ?></span>
      </div>
    </div>
    <div class="mt-6">
      <a class="btn btn--tautan" href="<?= url('pengembalian/' . (int) $data['id_peminjaman']) ?>">Detail Pengembalian</a>
      <a class="btn btn--sekunder" href="<?= url('pengembalian') ?>">Kembali ke Pengembalian</a>
    </div>
  </div>
</div>
