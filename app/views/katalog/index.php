<h1 class="halaman-judul">Katalog Buku</h1>
<p class="halaman-pengantar">Cari buku berdasarkan judul, pengarang, atau ISBN.</p>

<form class="pencarian" method="get" action="<?= url('katalog') ?>">
  <label class="sr-only" for="cari">Cari buku</label>
  <input id="cari" name="q" type="search" placeholder="Cari judul, pengarang, atau ISBN" value="<?= e($cari) ?>">
  <button class="btn btn--utama" type="submit">Cari</button>
</form>

<p class="muted mt-3"><?= (int) $total ?> buku ditemukan.</p>

<?php if ($buku === []): ?>
  <div class="panel mt-5">
    <div class="panel__isi text-center muted">Belum ada buku yang cocok.</div>
  </div>
<?php else: ?>
  <div class="mt-5">
    <?php foreach ($buku as $item): ?>
      <article class="buku">
        <div>
          <h3 class="buku__judul"><a href="<?= url('katalog/' . (int) $item['id_buku']) ?>"><?= e($item['judul']) ?></a></h3>
          <div class="buku__meta"><?= e($item['pengarang']) ?> · <?= e($item['penerbit']) ?> · <?= e($item['tahun_terbit']) ?></div>
          <div class="buku__meta"><?= e($item['kategori']) ?></div>
          <div class="buku__meta"><span class="kode"><?= e($item['isbn']) ?></span> · Rak <span class="kode"><?= e($item['lokasi_rak']) ?></span></div>
        </div>
        <div class="buku__aksi">
          <?= stok_badge((int) $item['stok']) ?>
          <?php if ((int) $item['stok'] >= 1): ?>
            <a class="btn btn--utama btn--kecil" href="<?= url('peminjaman/ajukan/' . (int) $item['id_buku']) ?>">Pinjam</a>
          <?php else: ?>
            <form method="post" action="<?= url('reservasi') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="id_buku" value="<?= (int) $item['id_buku'] ?>">
              <button class="btn btn--sekunder btn--kecil" type="submit" data-submit>Pesan</button>
            </form>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <?php if ($halamanAkhir > 1): ?>
    <?php $q = $cari !== '' ? '&q=' . rawurlencode($cari) : ''; ?>
    <nav class="paginasi" aria-label="Paginasi katalog">
      <?php if ($halaman > 1): ?>
        <a href="<?= e(url('katalog') . '?page=' . ($halaman - 1) . $q) ?>">Sebelumnya</a>
      <?php endif; ?>
      <?php for ($i = 1; $i <= $halamanAkhir; $i++): ?>
        <?php if ($i === $halaman): ?>
          <span class="paginasi__aktif" aria-current="page"><?= $i ?></span>
        <?php else: ?>
          <a href="<?= e(url('katalog') . '?page=' . $i . $q) ?>"><?= $i ?></a>
        <?php endif; ?>
      <?php endfor; ?>
      <?php if ($halaman < $halamanAkhir): ?>
        <a href="<?= e(url('katalog') . '?page=' . ($halaman + 1) . $q) ?>">Berikutnya</a>
      <?php endif; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
