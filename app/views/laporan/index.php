<div class="staff-topbar">
  <div>
    <h1>Laporan</h1>
    <p class="halaman-pengantar mt-2 mb-0">Lihat ringkasan transaksi dalam rentang tanggal tertentu.</p>
  </div>
</div>

<form class="panel mb-5" method="get" action="<?= url('laporan') ?>">
  <div class="panel__isi">
    <div class="form-grid">
      <div class="field">
        <label class="field__label" for="jenis">Jenis laporan</label>
        <select id="jenis" name="jenis">
          <option value="peminjaman" <?= $jenis === 'peminjaman' ? 'selected' : '' ?>>Peminjaman</option>
          <option value="denda" <?= $jenis === 'denda' ? 'selected' : '' ?>>Denda</option>
          <option value="populer" <?= $jenis === 'populer' ? 'selected' : '' ?>>Buku terpopuler</option>
        </select>
      </div>
      <div class="field">
        <label class="field__label" for="dari">Dari</label>
        <input id="dari" name="dari" type="date" value="<?= e($dari) ?>">
      </div>
      <div class="field">
        <label class="field__label" for="sampai">Sampai</label>
        <input id="sampai" name="sampai" type="date" value="<?= e($sampai) ?>">
      </div>
    </div>
    <div class="mt-5"><button class="btn btn--utama" type="submit">Tampilkan</button></div>
  </div>
</form>

<?php if ($data === []): ?>
  <div class="panel"><div class="panel__isi text-center muted">Belum ada data pada rentang ini.</div></div>
<?php elseif ($jenis === 'peminjaman'): ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">ID</th><th scope="col">Tgl pinjam</th><th scope="col">Anggota</th>
      <th scope="col">Buku</th><th scope="col">Jumlah</th><th scope="col">Jatuh tempo</th><th scope="col">Status</th>
    </tr></thead>
    <tbody>
      <?php foreach ($data as $item): ?>
        <tr>
          <td class="kode" data-label="ID"><a class="btn btn--tautan" href="<?= url('peminjaman/' . (int) $item['id_peminjaman']) ?>">#<?= (int) $item['id_peminjaman'] ?></a></td>
          <td class="kode" data-label="Tgl pinjam"><?= e($item['tanggal_pinjam']) ?></td>
          <td data-label="Anggota"><?= e($item['nama_anggota']) ?></td>
          <td data-label="Buku"><?= e($item['judul']) ?></td>
          <td class="angka" data-label="Jumlah"><?= (int) $item['jumlah'] ?></td>
          <td class="kode" data-label="Jatuh tempo"><?= e($item['tanggal_jatuh_tempo']) ?></td>
          <td data-label="Status"><?= status_badge($item['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php elseif ($jenis === 'denda'): ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">Peminjaman</th><th scope="col">Anggota</th><th scope="col">Buku</th>
      <th scope="col">Hari</th><th scope="col">Nominal</th><th scope="col">Status bayar</th><th scope="col">Tgl bayar</th>
    </tr></thead>
    <tbody>
      <?php foreach ($data as $item): ?>
        <tr>
          <td class="kode" data-label="Peminjaman"><a class="btn btn--tautan" href="<?= url('peminjaman/' . (int) $item['id_peminjaman']) ?>">#<?= (int) $item['id_peminjaman'] ?></a></td>
          <td data-label="Anggota"><?= e($item['nama_anggota']) ?></td>
          <td data-label="Buku"><?= e($item['judul']) ?></td>
          <td class="angka" data-label="Hari"><?= (int) $item['jumlah_hari'] ?></td>
          <td class="angka" data-label="Nominal"><?= rupiah($item['nominal']) ?></td>
          <td data-label="Status bayar"><?= status_badge($item['status_bayar']) ?></td>
          <td class="kode" data-label="Tgl bayar"><?= e($item['tanggal_bayar'] ?? '—') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php else: ?>
  <div class="tabel-wrap"><table class="tabel">
    <thead><tr>
      <th scope="col">Buku</th><th scope="col">Pengarang</th><th scope="col">Total pinjam</th><th scope="col">Transaksi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($data as $item): ?>
        <tr>
          <td data-label="Buku"><?= e($item['judul']) ?></td>
          <td data-label="Pengarang"><?= e($item['pengarang']) ?></td>
          <td class="angka" data-label="Total pinjam"><?= (int) $item['total_pinjam'] ?></td>
          <td class="angka" data-label="Transaksi"><?= (int) $item['transaksi'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
