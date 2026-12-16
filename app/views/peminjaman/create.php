<h1 class="halaman-judul">Ajukan Peminjaman</h1>
<p class="halaman-pengantar">Periksa buku dan tentukan jumlah yang ingin dipinjam.</p>

<div class="panel mb-5">
  <div class="panel__isi">
    <h3><?= e($buku['judul']) ?></h3>
    <p class="muted mt-2"><?= e($buku['pengarang']) ?> · <?= e($buku['penerbit']) ?> · <?= e($buku['tahun_terbit']) ?></p>
    <div class="mt-4"><?= stok_badge((int) $buku['stok']) ?></div>
  </div>
</div>

<div class="panel">
  <div class="panel__isi">
    <form method="post" action="<?= url('peminjaman') ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="id_buku" value="<?= (int) $buku['id_buku'] ?>">
      <div class="form-grid">
        <div class="field field--pendek">
          <label class="field__label" for="jumlah">Jumlah (wajib)</label>
          <input id="jumlah" name="jumlah" type="number" min="1" max="<?= (int) $aturan['maks_buku'] ?>" value="<?= (int) ($jumlah ?? 1) ?>" required>
          <span class="field__bantuan">Batas maksimal pinjam mengikuti aturan perpustakaan.</span>
        </div>
      </div>
      <div class="mt-5">
        <button class="btn btn--utama" type="submit" data-submit>Ajukan Peminjaman</button>
        <a class="btn btn--sekunder" href="<?= url('katalog/' . (int) $buku['id_buku']) ?>">Batal</a>
      </div>
    </form>
  </div>
</div>
