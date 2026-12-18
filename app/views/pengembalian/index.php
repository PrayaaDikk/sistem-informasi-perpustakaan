<div class="staff-topbar">
  <div>
    <h1>Pengembalian</h1>
    <p class="halaman-pengantar mt-2 mb-0">Cari peminjaman berdasarkan ID, lalu proses pengembaliannya.</p>
  </div>
</div>

<form class="pencarian mb-5" method="get" action="<?= url('pengembalian') ?>">
  <label class="sr-only" for="cari">ID peminjaman</label>
  <input id="cari" name="cari" type="text" inputmode="numeric" placeholder="ID peminjaman" value="<?= e($cari) ?>" required>
  <button class="btn btn--utama" type="submit">Cari</button>
</form>

<h2 class="mt-5 mb-3">Peminjaman Aktif</h2>
<p class="kecil muted mb-3">Klik ID untuk memuat data, atau buka detail untuk melihat ringkasan transaksi.</p>
<?php if ($daftar === []): ?>
  <div class="panel mb-5"><div class="panel__isi text-center muted">Tidak ada peminjaman aktif.</div></div>
<?php else: ?>
  <div class="tabel-wrap mb-5"><table class="tabel">
    <thead><tr>
      <th scope="col">ID</th><th scope="col">Anggota</th><th scope="col">Buku</th>
      <th scope="col">Jumlah</th><th scope="col">Jatuh tempo</th>
      <th scope="col">Terlambat</th><th scope="col">Denda</th><th scope="col">Aksi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($daftar as $item): ?>
        <tr>
          <td class="kode" data-label="ID">
            <a class="btn btn--tautan" href="<?= url('pengembalian') ?>?cari=<?= (int) $item['id_peminjaman'] ?>">#<?= (int) $item['id_peminjaman'] ?></a>
          </td>
          <td data-label="Anggota"><?= e($item['nama_anggota']) ?><br><span class="kode kecil"><?= e($item['nomor_anggota']) ?></span></td>
          <td data-label="Buku"><?= e($item['judul']) ?><br><span class="kode kecil"><?= e($item['isbn']) ?></span></td>
          <td class="angka" data-label="Jumlah"><?= (int) $item['jumlah'] ?></td>
          <td class="kode" data-label="Jatuh tempo"><?= e($item['tanggal_jatuh_tempo']) ?></td>
          <td data-label="Terlambat">
            <?php if ((int) $item['hari_terlambat'] > 0): ?>
              <?= (int) $item['hari_terlambat'] ?> hari
            <?php else: ?>
              <span class="muted">—</span>
            <?php endif; ?>
          </td>
          <td data-label="Denda">
            <?php if ($item['id_denda'] !== null): ?>
              <?= rupiah($item['nominal']) ?><br><?= status_badge($item['status_bayar']) ?>
            <?php else: ?>
              <span class="muted">—</span>
            <?php endif; ?>
          </td>
          <td data-label="Aksi">
            <div class="tabel__aksi">
              <a class="btn btn--tautan" href="<?= url('pengembalian/' . (int) $item['id_peminjaman']) ?>">Detail</a>
              <a class="btn btn--tautan" href="<?= url('pengembalian') ?>?cari=<?= (int) $item['id_peminjaman'] ?>">Proses</a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>

<?php if ($peminjaman !== null): ?>
  <div class="panel mb-5">
    <div class="panel__isi">
      <div class="ringkas">
        <div class="ringkas__item">
          <span class="ringkas__label">Peminjam</span>
          <span class="ringkas__nilai ringkas__nilai--kecil"><?= e($peminjaman['nama_anggota']) ?></span>
        </div>
        <div class="ringkas__item">
          <span class="ringkas__label">Buku</span>
          <span class="ringkas__nilai ringkas__nilai--kecil"><?= e($peminjaman['judul']) ?></span>
        </div>
        <div class="ringkas__item">
          <span class="ringkas__label">Jumlah</span>
          <span class="ringkas__nilai"><?= (int) $peminjaman['jumlah'] ?></span>
        </div>
        <div class="ringkas__item">
          <span class="ringkas__label">Tgl pinjam</span>
          <span class="ringkas__nilai ringkas__nilai--kecil kode"><?= e($peminjaman['tanggal_pinjam']) ?></span>
        </div>
        <div class="ringkas__item">
          <span class="ringkas__label">Jatuh tempo</span>
          <span class="ringkas__nilai ringkas__nilai--kecil kode"><?= e($peminjaman['tanggal_jatuh_tempo']) ?></span>
        </div>
        <div class="ringkas__item">
          <span class="ringkas__label">Hari terlambat</span>
          <span class="ringkas__nilai"><?= (int) $hari ?></span>
        </div>
      </div>
      <p class="kecil muted mt-4">ID peminjaman <span class="kode">#<?= (int) $peminjaman['id_peminjaman'] ?></span> · <?= e($peminjaman['nomor_anggota']) ?> · Rak <span class="kode"><?= e($peminjaman['lokasi_rak']) ?></span></p>
    </div>
  </div>

  <?php if ((int) $hari > 0): ?>
    <div class="panel mb-5">
      <div class="panel__isi">
        <div class="baris baris--antara">
          <div>
            <h3>Denda Keterlambatan</h3>
            <p class="mt-2"><?= (int) $peminjaman['jumlah_hari'] ?> hari × <?= rupiah($tarif) ?> = <strong><?= rupiah($peminjaman['nominal']) ?></strong></p>
          </div>
          <?= status_badge($peminjaman['status_bayar'] ?? 'belum lunas') ?>
        </div>
        <?php if ($peminjaman['status_bayar'] !== 'lunas'): ?>
          <form class="mt-4" method="post" action="<?= url('pengembalian/' . (int) $peminjaman['id_denda'] . '/bayar') ?>">
            <?= csrf_field() ?>
            <button class="btn btn--sekunder" type="submit" data-submit>Konfirmasi Pembayaran</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="no-print">
    <?php if ($peminjaman['status_bayar'] === 'belum lunas'): ?>
      <p class="pesan pesan--warning"><span class="pesan__isi"><strong>Perhatian.</strong> Denda harus lunas sebelum pengembalian diselesaikan.</span></p>
      <button class="btn btn--nonaktif" type="button" disabled>Selesaikan Pengembalian</button>
    <?php else: ?>
      <button class="btn btn--utama" type="button" data-dialog-open="dialog-selesaikan">Selesaikan Pengembalian</button>
    <?php endif; ?>
  </div>

  <dialog class="dialog" id="dialog-selesaikan">
    <h3>Selesaikan Pengembalian</h3>
    <p class="dialog__teks">Stok buku akan ditambah dan status peminjaman akan diperbarui sesuai kondisi pengembalian.</p>
    <div class="dialog__aksi">
      <button class="btn btn--sekunder" type="button" data-dialog-close>Batal</button>
      <form method="post" action="<?= url('pengembalian/' . (int) $peminjaman['id_peminjaman'] . '/selesaikan') ?>">
        <?= csrf_field() ?>
        <button class="btn btn--utama" type="submit" data-submit>Selesaikan Pengembalian</button>
      </form>
    </div>
  </dialog>
<?php elseif ($cari !== ''): ?>
  <div class="panel"><div class="panel__isi text-center muted">Tidak ada peminjaman aktif dengan ID tersebut.</div></div>
<?php endif; ?>
