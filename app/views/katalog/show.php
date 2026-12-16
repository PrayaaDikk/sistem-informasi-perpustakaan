<div class="baris baris--antara mb-5">
  <div>
    <a class="btn btn--tautan" href="<?= url('katalog') ?>">← Katalog</a>
    <h1 class="halaman-judul mt-3"><?= e($buku['judul']) ?></h1>
  </div>
  <?= stok_badge((int) $buku['stok']) ?>
</div>

<div class="panel">
  <div class="panel__isi">
    <dl class="dl-data">
      <dt>Judul</dt><dd><?= e($buku['judul']) ?></dd>
      <dt>ISBN</dt><dd class="kode"><?= e($buku['isbn']) ?></dd>
      <dt>Pengarang</dt><dd><?= e($buku['pengarang']) ?></dd>
      <dt>Penerbit</dt><dd><?= e($buku['penerbit']) ?></dd>
      <dt>Tahun terbit</dt><dd class="kode"><?= e($buku['tahun_terbit']) ?></dd>
      <dt>Kategori</dt><dd><?= e($buku['kategori']) ?></dd>
      <dt>Lokasi rak</dt><dd class="kode"><?= e($buku['lokasi_rak']) ?></dd>
      <dt>Stok</dt><dd class="kode"><?= (int) $buku['stok'] ?></dd>
    </dl>

    <div class="mt-6">
      <?php if ((int) $buku['stok'] >= 1): ?>
        <a class="btn btn--utama" href="<?= url('peminjaman/ajukan/' . (int) $buku['id_buku']) ?>">Pinjam</a>
      <?php else: ?>
        <form method="post" action="<?= url('reservasi') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="id_buku" value="<?= (int) $buku['id_buku'] ?>">
          <button class="btn btn--sekunder" type="submit" data-submit>Pesan</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
