<div class="staff-topbar">
  <div>
    <h1>Aturan Perpustakaan</h1>
    <p class="halaman-pengantar mt-2 mb-0">Aturan ini dipakai saat peminjaman, perpanjangan, dan perhitungan denda.</p>
  </div>
</div>

<div class="panel panel--sempit">
  <div class="panel__isi">
    <form method="post" action="<?= url('aturan') ?>">
      <?= csrf_field() ?>
      <div class="form-grid">
        <div class="field field--pendek">
          <label class="field__label" for="maks_buku">Maks buku (wajib)</label>
          <input id="maks_buku" name="maks_buku" type="number" min="1" value="<?= e((string) ($aturan['maks_buku'] ?? '')) ?>" required>
          <?php if (isset($errors['maks_buku'])): ?><span class="field__galat"><?= e($errors['maks_buku']) ?></span><?php endif; ?>
        </div>
        <div class="field field--pendek">
          <label class="field__label" for="lama_pinjam_hari">Lama pinjam hari (wajib)</label>
          <input id="lama_pinjam_hari" name="lama_pinjam_hari" type="number" min="1" value="<?= e((string) ($aturan['lama_pinjam_hari'] ?? '')) ?>" required>
          <?php if (isset($errors['lama_pinjam_hari'])): ?><span class="field__galat"><?= e($errors['lama_pinjam_hari']) ?></span><?php endif; ?>
        </div>
        <div class="field field--pendek">
          <label class="field__label" for="maks_perpanjang">Maks perpanjang (wajib)</label>
          <input id="maks_perpanjang" name="maks_perpanjang" type="number" min="0" value="<?= e((string) ($aturan['maks_perpanjang'] ?? '')) ?>" required>
          <?php if (isset($errors['maks_perpanjang'])): ?><span class="field__galat"><?= e($errors['maks_perpanjang']) ?></span><?php endif; ?>
        </div>
        <div class="field">
          <label class="field__label" for="tarif_denda_per_hari">Tarif denda per hari (wajib)</label>
          <input id="tarif_denda_per_hari" name="tarif_denda_per_hari" type="number" min="0" step="1000" value="<?= e((string) ($aturan['tarif_denda_per_hari'] ?? '')) ?>" required>
          <span class="field__bantuan">Contoh: 1000 untuk Rp 1.000 per hari.</span>
          <?php if (isset($errors['tarif_denda_per_hari'])): ?><span class="field__galat"><?= e($errors['tarif_denda_per_hari']) ?></span><?php endif; ?>
        </div>
      </div>
      <div class="mt-6">
        <button class="btn btn--utama" type="submit" data-submit>Simpan</button>
      </div>
    </form>
  </div>
</div>
