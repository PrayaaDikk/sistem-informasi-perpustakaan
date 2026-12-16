# DESAIN — Sistem Informasi Perpustakaan

| Item | Keterangan |
|---|---|
| Versi | 1.0 (Draft) |
| Tanggal | 15 Desember 2026 |
| Dasar | `PRD-Sistem-Perpustakaan-Matang.md` (UC-01 s.d. UC-14, FR-01 s.d. FR-41, BR-01 s.d. BR-10) |
| Tema | **Minimalis namun jelas**: kertas, tinta, garis tipis |
| Bahasa antarmuka | Indonesia |
| Aturan prioritas | Soal fungsi dan aturan bisnis, **PRD menang**. Soal tampilan, dokumen ini menang |

---

## 1. Konsep

Perpustakaan adalah tempat yang tenang. Antarmukanya mengikuti hal itu: halaman seperti kertas, teks seperti tinta, pemisah hanya garis tipis. Tidak ada dekorasi. Kejelasan datang dari **tipografi, jarak, dan label teks**, bukan dari warna ramai atau efek.

**Lima prinsip**

1. **Satu aksen.** Hanya satu warna aksen (biru tinta). Warna lain khusus untuk status.
2. **Teks dulu.** Status, galat, dan hasil selalu ditulis dengan kata, bukan hanya warna atau ikon.
3. **Garis, bukan bayangan.** Pemisah memakai garis 1 px. Tidak ada bayangan, gradasi, kaca buram, atau ilustrasi.
4. **Daftar, bukan galeri.** Buku ditampilkan sebagai baris yang dapat dipindai cepat, karena data buku bersifat tekstual (judul, pengarang, rak, stok).
5. **Jarak lega, ukuran teks nyaman.** Teks isi 16 px. Ruang kosong dipakai sebagai pemisah utama.

## 2. Tipografi

### 2.1 Pilihan font

| Peran | Font | Bobot | Alasan |
|---|---|---|---|
| Judul dan wordmark | **Newsreader** (serif, optical size) | 500 | Nuansa buku dan cetakan, tetapi tetap tajam di layar |
| Teks isi dan UI | **Atkinson Hyperlegible Next** (alternatif: *Atkinson Hyperlegible*) | 400, 700 | Dirancang untuk keterbacaan; huruf yang mirip (I, l, 1, O, 0) dibuat mudah dibedakan. Cocok untuk ID, ISBN, dan nomor anggota |
| Kode dan angka tabel | **IBM Plex Mono** | 400 | ISBN, nomor anggota, ID peminjaman, nominal, tanggal data; kolom angka rata |

Ketiganya berlisensi **SIL Open Font License** (bebas dipakai dan di-*host* sendiri). Semua mendukung aksara Latin yang dibutuhkan Bahasa Indonesia.

### 2.2 Daftar font terlarang

| Status | Font |
|---|---|
| **Dilarang** (ditetapkan pemilik proyek) | Inter, Plus Jakarta Sans, Poppins |
| **Dilarang juga**, karena pilihan generik yang membuat tampilan tidak khas | Roboto, Open Sans, Montserrat, DM Sans, Space Grotesk, Manrope, Nunito, Lato, Outfit |

Agent tidak boleh mengganti font di atas dengan yang terlarang, baik langsung maupun melalui `system-ui` sebagai font utama. Font sistem **hanya** boleh muncul sebagai cadangan di ujung tumpukan.

### 2.3 Tumpukan font dan pemuatan

```css
--font-judul: "Newsreader", Georgia, "Times New Roman", serif;
--font-isi:   "Atkinson Hyperlegible Next", "Atkinson Hyperlegible", "Segoe UI", system-ui, sans-serif;
--font-kode:  "IBM Plex Mono", ui-monospace, "Cascadia Mono", Consolas, monospace;
```

- *Host* sendiri berkas `woff2` di `public/assets/fonts/` (tanpa CDN pihak ketiga).
- Muat subset Latin saja. Gunakan `font-display: swap`.
- *Preload* dua berkas yang tampil di atas lipatan: Newsreader dan Atkinson (regular).
- Jangan memuat bobot lain selain yang tercantum di tabel 2.1.

### 2.4 Skala tipografi

| Peran | Font | Ukuran / tinggi baris | Bobot | Keterangan |
|---|---|---|---|---|
| Judul halaman (H1) | Judul | 36 / 44 px (ponsel 28 / 36) | 500 | `letter-spacing: -0.01em` |
| Judul seksi (H2) | Judul | 24 / 32 px | 500 | |
| Judul bagian kecil (H3) | Judul | 18 / 26 px | 500 | Judul buku pada daftar |
| Teks isi | Isi | 16 / 26 px | 400 | Ukuran dasar |
| Teks UI (tombol, label, tabel) | Isi | 14 / 20 px | 400 / 700 | Label bercetak tebal |
| Metadata, bantuan | Isi | 13 / 18 px | 400 | Warna `--ink-3` |
| Kode dan angka | Kode | 13 / 20 px | 400 | `font-variant-numeric: tabular-nums` |
| Label kecil (badge) | Isi | 12 / 16 px | 700 | Huruf biasa, bukan kapital semua |

Panjang baris teks bacaan maksimal ±72 karakter. Angka mata uang ditulis `Rp 12.000` (format `id-ID`); tanggal tampilan `15 Des 2026`, tanggal pada tabel data `2026-12-15`.

## 3. Warna

### 3.1 Token

```css
:root {
  /* Permukaan */
  --paper:       #FAF9F6;  /* latar halaman (putih hangat) */
  --surface:     #FFFFFF;  /* panel, tabel, input */
  --line:        #E4E2DC;  /* garis pemisah halus */
  --line-strong: #CFCCC4;  /* garis header tabel, tombol sekunder */
  --field-border:#8C8F97;  /* batas input (kontras komponen UI ≥ 3:1) */

  /* Teks */
  --ink:    #1B1B1F;       /* teks utama */
  --ink-2:  #4A4D55;       /* teks sekunder */
  --ink-3:  #62666F;       /* metadata, placeholder */

  /* Aksen (satu-satunya) */
  --accent:        #1F3B73;  /* biru tinta */
  --accent-hover:  #172E5A;
  --accent-tint:   #E9EDF6;

  /* Status */
  --ok:        #1E6B3F;  --ok-tint:   #E6F2EA;
  --warn:      #7F5200;  --warn-tint: #FBF0D9;
  --bad:       #A3241B;  --bad-tint:  #FBE8E6;
}
```

### 3.2 Kontras terukur (WCAG)

| Pasangan | Rasio |
|---|---|
| `--ink` di atas `--paper` | 16,31 : 1 |
| `--ink-2` di atas `--paper` | 8,03 : 1 |
| `--ink-3` di atas `--paper` | 5,47 : 1 |
| `--accent` di atas `--paper` | 10,33 : 1 |
| Putih di atas `--accent` (tombol utama) | 10,87 : 1 |
| `--accent` di atas `--accent-tint` | 9,27 : 1 |
| `--ok` di atas `--ok-tint` | 5,65 : 1 |
| `--warn` di atas `--warn-tint` | 5,97 : 1 |
| `--bad` di atas `--bad-tint` | 6,30 : 1 |
| Putih di atas `--bad` (tombol hapus di dialog) | 7,43 : 1 |
| `--field-border` di atas putih (batas input) | 3,24 : 1 |

Semua pasangan teks memenuhi minimal 4,5 : 1 (AA). Tidak ada tema gelap pada rilis ini.

### 3.3 Aturan pemakaian

| Warna | Dipakai untuk | Tidak dipakai untuk |
|---|---|---|
| `--accent` | Tombol utama, tautan, item menu aktif, fokus | Latar besar, dekorasi |
| `--ok`, `--warn`, `--bad` | Badge status dan pesan hasil | Hiasan, tombol biasa |
| `--paper` / `--surface` | Latar halaman / panel | |
| `--line` | Pemisah baris dan seksi | Batas input |

## 4. Token Lain

```css
:root {
  /* Spasi (kelipatan 4) */
  --s-1: 4px;  --s-2: 8px;  --s-3: 12px; --s-4: 16px;
  --s-5: 24px; --s-6: 32px; --s-7: 48px; --s-8: 64px;

  /* Bentuk */
  --radius: 4px;           /* tombol, input, badge, panel */
  --border: 1px solid var(--line);

  /* Tata letak */
  --w-baca:  880px;        /* halaman Anggota */
  --w-kerja: 1120px;       /* halaman Petugas/Admin */
  --w-sisi:  224px;        /* sidebar staf */
  --tinggi-kontrol: 40px;  /* ponsel: 44px */

  /* Gerak */
  --durasi: 120ms;
  --fokus: 2px solid var(--accent);
}
```

- **Tidak ada bayangan** (`box-shadow`) di mana pun.
- Radius tunggal 4 px. Tidak ada sudut pil atau bulat besar.
- Fokus papan ketik: kontur `--fokus`, `outline-offset: 2px` (bukan *glow*).

## 5. Tata Letak

### 5.1 Anggota

```
┌──────────────────────────────────────────────────────────┐
│ Perpustakaan      Katalog  Riwayat & Denda  Reservasi    │  Nama · Anggota · Keluar
├──────────────────────────────────────────────────────────┤  (garis 1px)
│                                                          │
│   H1 halaman                                             │
│   teks pengantar singkat                                 │
│                                                          │
│   [ pencarian ...................................  Cari ]│
│                                                          │
│   ───────────────────────────────────────────────────    │
│   Judul buku (serif)                     Tersedia  Pinjam│
│   Pengarang · Penerbit · 2020           Rak B-12         │
│   ───────────────────────────────────────────────────    │
│   ...                                                    │
└──────────────────────────────────────────────────────────┘
        konten satu kolom, lebar maks 880px, rata tengah
```

- Header: latar `--paper`, garis bawah 1 px. Wordmark teks "Perpustakaan" (Newsreader 500, 20 px), **tanpa logo gambar**.
- Navigasi berupa tautan teks 14 px. Item aktif: teks `--accent`, bercetak tebal, garis bawah 2 px `--accent`.
- Di kanan: nama pengguna, peran, tautan "Keluar".

### 5.2 Petugas dan Admin

```
┌─────────────┬────────────────────────────────────────────┐
│ Perpustakaan│  H1 halaman                    [Aksi utama]│
│             │  ─────────────────────────────────────────  │
│ Pengembalian│  filter / pencarian                        │
│ Buku        │  ┌──────────────────────────────────────┐  │
│ Kategori    │  │ tabel / formulir (panel putih)       │  │
│ Anggota     │  └──────────────────────────────────────┘  │
│ Denda       │                                            │
│ Laporan     │                                            │
│ ─────────── │                                            │
│ Petugas*    │   * khusus Admin                           │
│ Aturan*     │                                            │
│ Backup*     │                                            │
│             │                                            │
│ Nama · Peran│                                            │
│ Keluar      │                                            │
└─────────────┴────────────────────────────────────────────┘
```

- Sidebar 224 px, latar `--paper`, garis kanan 1 px. Item teks saja, tinggi 40 px, tanpa ikon wajib.
- Item aktif: latar `--accent-tint`, teks `--accent` bercetak tebal.
- Item **Admin** dipisah garis dan hanya tampil untuk peran Admin (FR-05).
- Konten: maksimal `--w-kerja`; panel putih bergaris 1 px `--line`, radius 4 px.

### 5.3 Breakpoint

| Lebar | Perilaku |
|---|---|
| ≥ 1024 px | Susunan penuh |
| 720–1023 px | Sidebar menjadi bilah atas yang dapat digulir; konten satu kolom |
| < 720 px | Navigasi menjadi tombol "Menu" (disclosure); tabel menjadi daftar bertumpuk (label: nilai); kontrol 44 px |

## 6. Komponen

### 6.1 Tombol

| Varian | Tampilan | Pemakaian |
|---|---|---|
| Utama | Latar `--accent`, teks putih, hover `--accent-hover` | Satu per area: Ajukan Peminjaman, Simpan, Selesaikan Pengembalian |
| Sekunder | Latar `--surface`, batas 1 px `--ink`, teks `--ink` | Batal, Ubah, Perpanjang, Pesan |
| Tautan | Teks `--accent`, garis bawah | Aksi ringan di dalam baris |
| Bahaya | Teks `--bad`, batas 1 px `--bad`; **solid hanya di dalam dialog konfirmasi** | Hapus |
| Nonaktif | Latar `--line`, teks `--ink-3`, `cursor: not-allowed`, disertai alasan teks bila relevan | |

Tinggi 40 px, padding 0 16 px, bobot 700, 14 px. Tidak ada ikon di dalam tombol kecuali panah ekspansi.

### 6.2 Formulir

- Label **di atas** kolom, 14 px bercetak tebal. Penanda wajib: kata "(wajib)" setelah label, **bukan** hanya tanda bintang.
- Teks bantuan 13 px `--ink-3` di bawah kolom.
- Input: tinggi 40 px, latar `--surface`, batas 1 px `--field-border`, radius 4 px, padding 0 12 px. Fokus: batas 2 px `--accent`.
- Galat: batas `--bad`, pesan di bawah kolom diawali kata **"Galat:"**, `role="alert"` untuk galat gabungan di atas formulir.
- Satu kolom pada ponsel; maksimal dua kolom pada desktop. Lebar kolom teks pendek (jumlah, tahun, stok) dibatasi 120 px.
- Pilihan tetap (status, peran, kategori) memakai `<select>` asli atau kelompok radio. Tidak ada komponen dropdown kustom.

### 6.3 Pencarian

Satu baris: kolom 44 px dengan *placeholder* "Cari judul, pengarang, atau ISBN" dan tombol utama "Cari" di sisi kanan (menempel, radius sama). Hasil menampilkan jumlah ("12 buku ditemukan"). Tidak ada pencarian langsung per ketukan yang mengubah tata letak.

### 6.4 Baris buku (`.buku`) — katalog Anggota (UC-02)

```
Judul Buku Panjang yang Bisa Dua Baris          ● Tersedia (5)    [ Pinjam ]
Pengarang · Penerbit · 2020 · Kategori
ISBN 978-0-00-000000-0 · Rak B-12
```

- Judul: H3 Newsreader. Tiga baris metadata 13 px `--ink-2`; ISBN dan rak memakai font kode.
- Pemisah antarbaris: garis 1 px `--line`; padding vertikal 20 px. Hover: latar `--surface`.
- Kanan atas: badge stok (lihat bagian 8) dan satu tombol aksi:
  - stok ≥ 1 → **Pinjam** (utama);
  - stok 0 → **Pesan** (sekunder), sesuai definisi Reservasi pada glosarium PRD.
- Tidak ada gambar sampul (model data tidak punya kolom gambar).

### 6.4a Detail buku

Panel putih: judul (H1), daftar definisi dua kolom (ISBN, pengarang, penerbit, tahun terbit, kategori, lokasi rak, stok), lalu blok aksi.

### 6.5 Tabel (`.tabel`)

- Latar `--surface`, tanpa garis vertikal. Header: 13 px bercetak tebal `--ink-2`, garis bawah 1 px `--line-strong`, tinggi 40 px.
- Baris: tinggi min. 52 px, garis bawah 1 px `--line`; hover `--paper`.
- Kolom angka dan kode memakai font kode, rata kanan untuk nominal dan jumlah.
- Kolom aksi di paling kanan, tautan teks atau tombol sekunder kecil (32 px).
- Keadaan kosong: satu kalimat di tengah panel ("Belum ada data peminjaman."), tanpa ilustrasi.
- Ponsel: tiap baris menjadi blok bertumpuk berpasangan *label : nilai*.

### 6.6 Badge status (`.badge`)

Persegi 4 px, 12 px bercetak tebal, padding 2×8 px, diawali titik 6 px sewarna teks. **Teks wajib ada.** Warna per status di bagian 8.

### 6.7 Pesan hasil (`.pesan`)

Untuk hasil transaksi, galat, dan info. Blok penuh lebar konten, batas 1 px warna status, latar tint, padding 16 px. Format: **kata penanda tebal** + kalimat.

| Jenis | Penanda | Contoh |
|---|---|---|
| Berhasil | **Berhasil.** | "Berhasil. Peminjaman dicatat. Jatuh tempo: 22 Des 2026." |
| Ditolak | **Ditolak.** | "Ditolak. Stok tidak cukup." |
| Peringatan | **Perhatian.** | "Perhatian. Buku ini terlambat 3 hari." |
| Info | **Info.** | Latar `--accent-tint` |

Ditempatkan tepat di bawah header halaman, `role="status"` (berhasil/info) atau `role="alert"` (ditolak). Tidak hilang otomatis; ditutup dengan tombol "Tutup".

### 6.8 Dialog konfirmasi (`.dialog`)

Untuk Hapus, Selesaikan Pengembalian, dan Backup. Elemen `<dialog>` asli, lebar 440 px, latar putih, batas 1 px, radius 4 px, tanpa bayangan; *backdrop* hitam 40 %. Judul H3, satu kalimat dampak, dua tombol: **Batal** (sekunder, fokus awal) dan aksi (utama, atau Bahaya solid untuk hapus). Tidak memakai `confirm()` bawaan browser.

### 6.9 Tab dan paginasi

- Tab: teks 14 px, aktif `--accent` bercetak tebal dengan garis bawah 2 px; sisanya `--ink-2`.
- Paginasi: tautan teks "Sebelumnya · 1 2 3 · Berikutnya" dengan halaman aktif bercetak tebal bergaris bawah. Tanpa kotak.

### 6.10 Ringkasan angka (`.ringkas`)

Pasangan label kecil di atas, nilai besar di bawah (Newsreader 28 px, 500). Dipakai untuk "Hari terlambat", "Nominal denda", "Jatuh tempo". Tanpa kartu berwarna; dipisahkan garis vertikal tipis.

### 6.11 Ikon

Dipakai seperlunya (maks. 12 jenis): garis 1,5 px, 16 px, mewarisi warna teks, selalu berpasangan dengan teks atau memiliki `aria-label`. Jangan memakai emoji.

## 7. Pemetaan Halaman terhadap PRD

### 7.1 Anggota

| Halaman | UC / FR | Isi dan komponen |
|---|---|---|
| Masuk | UC-01 / FR-01, 03, 04 | Panel 400 px di tengah; kolom *username* dan *password*; tombol utama "Masuk"; tautan "Daftar sebagai anggota". Gagal login: `.pesan` Ditolak dan tetap di halaman |
| Daftar | UC-01 / FR-01 | Formulir registrasi anggota satu kolom |
| Katalog | UC-02 / FR-06, 09 | H1, pencarian, daftar `.buku`, paginasi |
| Detail buku | UC-02 / FR-06, 09 | Bagian 6.4a |
| Ajukan peminjaman | UC-03, 04 / FR-10–17 | Ringkasan buku, kolom **Jumlah** (angka, min 1), bantuan "Batas maksimal pinjam mengikuti aturan perpustakaan", tombol utama "Ajukan Peminjaman". Hasil `.pesan`: berhasil memuat **tanggal jatuh tempo**; ditolak memuat **alasan** (bagian 9) |
| Riwayat & Denda | UC-05, 06 / FR-18–20, 32 | Tab "Peminjaman" dan "Denda" (atau satu tabel dengan kolom denda). Kolom: Buku, Jumlah, Tgl pinjam, Jatuh tempo, Tgl kembali, Status, Perpanjangan ("1 dari maks 2"), Denda, Aksi. Baris berstatus `dipinjam` memiliki tombol "Perpanjang" |
| Reservasi | FR-33, 34 | Daftar reservasi (Buku, Tgl reservasi, Status) dengan tautan "Batalkan" pada status yang dapat dibatalkan |

### 7.2 Petugas dan Admin

| Halaman | UC / FR | Isi dan komponen |
|---|---|---|
| Pengembalian | UC-09, 10 / FR-21–28 | Lihat alur 7.3 |
| Buku | UC-07 / FR-07, 08 | Tabel (ISBN, Judul, Pengarang, Kategori, Stok, Rak, Aksi); tombol utama "Tambah Buku"; formulir dengan semua atribut `BUKU`; Hapus lewat dialog |
| Kategori | UC-07 / FR-08 | Daftar nama kategori dengan Tambah, Ubah, Hapus |
| Anggota | UC-08 / FR-36, 37 | Tabel (Nomor, Nama, Email, No HP, Status, Masa berlaku, Aksi); formulir dengan `<select>` status (aktif, diblokir, kedaluwarsa) |
| Denda | UC-10 / FR-29–31 | Tabel denda (Peminjaman, Hari, Nominal, Status bayar, Tgl bayar); aksi "Catat Pembayaran" untuk status belum lunas |
| Laporan | UC-11 / FR-40 | Kerangka halaman: judul, filter, tabel. **Isi laporan belum ditetapkan PRD** (bagian 12 no. 10) |
| Petugas (Admin) | UC-12 / FR-38 | Tabel (Nama, Jabatan, Akun) dan formulir |
| Aturan perpustakaan (Admin) | UC-13 / FR-39 | Satu formulir empat kolom: Maks buku, Lama pinjam (hari), Maks perpanjang, Tarif denda per hari. Tombol "Simpan" |
| Backup (Admin) | UC-14 / FR-41 | Satu panel dengan penjelasan satu kalimat dan tombol "Buat Backup" (dialog konfirmasi). **Format dan jadwal belum ditetapkan PRD** |

### 7.3 Alur layar Pengembalian (UC-09 dan UC-10)

1. **Cari.** Satu kolom "ID peminjaman" + tombol "Cari". Tidak ditemukan atau sudah dikembalikan → `.pesan` Ditolak: "Data tidak valid." (FR-22).
2. **Ringkasan.** Panel dengan `.ringkas`: Peminjam, Buku, Jumlah, Tgl pinjam, Jatuh tempo, **Hari terlambat** (FR-23).
3. **Denda** (muncul hanya bila terlambat > 0 hari, FR-24): baris hitungan "3 hari × Rp 1.000 = **Rp 3.000**", badge `Belum lunas`, tombol sekunder "Konfirmasi Pembayaran" (FR-25).
4. **Selesaikan.** Tombol utama "Selesaikan Pengembalian" → dialog konfirmasi (FR-26). Sesuai alur activity PRD, untuk peminjaman berdenda tombol ini aktif setelah pembayaran dikonfirmasi. *(Keputusan ini masih terbuka di PRD bagian 12 no. 8; jika diubah, hanya syarat aktif tombol yang berubah.)*
5. **Hasil.** `.pesan` Berhasil. Bila ada antrian reservasi, tampil baris info: "Pemesan pertama akan diberi tahu." (FR-27). Tombol "Cetak Bukti" (bagian 11).

## 8. Status → Tampilan

| Data | Nilai | Badge (teks) | Warna |
|---|---|---|---|
| `PEMINJAMAN.status` | `dipinjam` | Dipinjam | Aksen |
| | `dikembalikan` | Dikembalikan | Netral (`--ink-2` di atas `--line`) |
| | `terlambat` | Terlambat | `--bad` |
| `DENDA.status_bayar` | `belum lunas` | Belum lunas | `--warn` |
| | `lunas` | Lunas | `--ok` |
| `ANGGOTA.status` | `aktif` | Aktif | `--ok` |
| | `diblokir` | Diblokir | `--bad` |
| | `kedaluwarsa` | Kedaluwarsa | `--warn` |
| `RESERVASI.status` | `menunggu` | Menunggu | `--warn` |
| | `siap` | Siap diambil | Aksen |
| | `dibatalkan` | Dibatalkan | Netral |
| | `selesai` | Selesai | `--ok` |
| `BUKU.stok` | ≥ 1 | "Tersedia (n)" | `--ok` |
| | 0 | Habis | `--bad` |

Warna di atas tidak berdiri sendiri; teks badge selalu ada. Nilai `terlambat` ditampilkan apa adanya bila ada di data; cara penentuannya belum diputuskan PRD (bagian 12 no. 7).

## 9. Mikrocopy dan Pesan

Nada: lugas, sopan, kalimat aktif pendek. Setiap penolakan **menyebut alasan** (NFR-07, FR-16).

| Situasi | Pesan |
|---|---|
| Peminjaman berhasil (FR-14) | "Berhasil. Peminjaman dicatat. Jatuh tempo: {tanggal}." |
| Stok tidak cukup (FR-15) | "Ditolak. Stok tidak cukup." |
| Jumlah ≤ 0 (BR-02) | "Ditolak. Jumlah pinjam harus lebih dari 0." |
| Melebihi batas pinjam (BR-02) | "Ditolak. Jumlah melebihi batas maksimal pinjam." |
| Anggota tidak aktif (BR-01) | "Ditolak. Status keanggotaan Anda tidak aktif." |
| Perpanjangan melebihi batas (BR-05) | "Ditolak. Batas perpanjangan sudah tercapai." |
| Data pengembalian tidak valid (FR-22) | "Data tidak valid." |
| Login gagal (FR-04) | "Ditolak. Nama pengguna atau kata sandi salah." |
| Pengembalian selesai | "Berhasil. Pengembalian diproses." |
| Tabel kosong | "Belum ada data {objek}." |

Label tombol berupa kata kerja: Pinjam, Pesan, Ajukan Peminjaman, Perpanjang, Batalkan, Simpan, Tambah, Ubah, Hapus, Cari, Masuk, Keluar, Selesaikan Pengembalian, Konfirmasi Pembayaran, Catat Pembayaran, Cetak Bukti, Buat Backup.

## 10. Interaksi dan Gerak

- Transisi hanya untuk `color`, `background-color`, `border-color`, durasi `--durasi` (120 ms). **Tanpa** gerak posisi, skala, atau animasi dekoratif.
- Setelah kirim formulir: tombol utama berubah teks menjadi "Memproses…" dan dinonaktifkan agar tidak terkirim ganda.
- Halaman dimuat: teks tampil lebih dulu; tidak ada *spinner* layar penuh. Untuk daftar yang lambat gunakan baris teks "Memuat…".
- Hormati `prefers-reduced-motion` (nonaktifkan seluruh transisi).

## 11. Cetak: Bukti Pengembalian (FR-28)

Tombol "Cetak Bukti" membuka tampilan cetak (`@media print`):

- Sembunyikan header, sidebar, tombol, dan pesan. Latar putih, teks hitam.
- Judul dengan Newsreader; isi dengan Atkinson 11 pt; kode dengan IBM Plex Mono.
- Lebar konten mengikuti kertas A5 atau A4, margin 16 mm.
- Isi yang diusulkan dari data PRD *(PRD belum memerinci isi bukti)*: nama perpustakaan, ID peminjaman, nama anggota, judul buku, jumlah, tanggal pinjam, jatuh tempo, tanggal kembali, hari terlambat, nominal denda beserta status bayar, nama petugas.
- Tidak ada gambar, bingkai tebal, atau warna.

## 12. Aksesibilitas

- Kontras sesuai bagian 3.2; status tidak disampaikan lewat warna saja.
- Seluruh fungsi dapat dipakai dengan papan ketik; urutan tab logis; fokus terlihat (`--fokus`).
- Elemen semantik: `<header>`, `<nav aria-label>`, `<main>`, `<table>` dengan `<th scope>`, `<label for>`, `<dialog>`.
- `<html lang="id">`. Ukuran sentuh ≥ 44 px di ponsel.
- Galat formulir ditautkan ke kolomnya dengan `aria-describedby`.
- Tidak ada teks di dalam gambar; ikon dekoratif `aria-hidden="true"`.
- Mendukung pembesaran teks hingga 200 % tanpa kehilangan fungsi.

## 13. Implementasi (untuk pengembang atau agent)

1. Letakkan token pada `public/assets/css/tokens.css` (bagian 2.3, 3.1, 4), kemudian `base.css` (reset dan tipografi), `components.css`, `layout.css`, `print.css`.
2. Semua warna, ukuran, dan jarak **harus** berasal dari token. Tidak ada nilai heksadesimal di luar `tokens.css`.
3. Deklarasi font:

```css
@font-face {
  font-family: "Newsreader";
  src: url("../fonts/Newsreader-Variable.woff2") format("woff2");
  font-weight: 200 800; font-style: normal; font-display: swap;
}
@font-face {
  font-family: "Atkinson Hyperlegible Next";
  src: url("../fonts/AtkinsonHyperlegibleNext-Regular.woff2") format("woff2");
  font-weight: 400; font-style: normal; font-display: swap;
}
@font-face {
  font-family: "Atkinson Hyperlegible Next";
  src: url("../fonts/AtkinsonHyperlegibleNext-Bold.woff2") format("woff2");
  font-weight: 700; font-style: normal; font-display: swap;
}
@font-face {
  font-family: "IBM Plex Mono";
  src: url("../fonts/IBMPlexMono-Regular.woff2") format("woff2");
  font-weight: 400; font-style: normal; font-display: swap;
}

body { font: 400 16px/1.625 var(--font-isi); color: var(--ink); background: var(--paper); }
h1, h2, h3 { font-family: var(--font-judul); font-weight: 500; }
code, .kode { font-family: var(--font-kode); font-variant-numeric: tabular-nums; }
```

4. Pakai kelas BEM ringan (`.btn`, `.btn--utama`, `.badge--ok`, `.pesan--ditolak`) dan partial templat untuk header, sidebar, pesan, badge, dan paginasi.
5. Tanpa kerangka CSS/JS pihak ketiga. JS hanya untuk dialog, disclosure menu, dan pencegahan kirim ganda.

## 14. Yang Tidak Boleh Dilakukan

1. Memakai font terlarang (bagian 2.2) atau menambah bobot di luar yang tercantum.
2. Menambah warna aksen kedua, gradasi, bayangan, efek kaca, atau sudut sangat bulat.
3. Menambah ilustrasi, foto, ikon dekoratif, atau emoji.
4. Menyampaikan status hanya dengan warna.
5. Memakai `alert()`, `confirm()`, atau `prompt()` bawaan browser.
6. Menambah halaman atau fitur di luar PRD (misalnya dasbor grafik).
7. Mengubah aturan bisnis demi tampilan.

## 15. Hal Terbuka dari PRD yang Memengaruhi Desain

| PRD §12 | Dampak ke desain | Perlakuan sementara |
|---|---|---|
| #2 Reservasi belum punya use case | Halaman "Reservasi" Anggota dan tombol "Pesan" | Dirancang sederhana (daftar + Batalkan) |
| #3 Alur perpanjangan belum ada | Syarat tombol "Perpanjang" | Aktif untuk status `dipinjam`; penolakan lewat `.pesan` dengan alasan |
| #6 Satu judul atau multi-judul | Bentuk formulir peminjaman | Satu judul per pengajuan (mengikuti sequence diagram) |
| #7 Penentuan status `terlambat` | Tampilan badge | Badge tersedia; sumber nilainya menunggu keputusan |
| #8 Pengembalian saat denda belum lunas | Syarat tombol "Selesaikan Pengembalian" | Mengikuti activity: aktif setelah denda dikonfirmasi |
| #10 Isi laporan dan backup | Halaman Laporan dan Backup | Hanya kerangka |
| #12 Kanal notifikasi | Bentuk notifikasi ke pemesan | Hanya baris info di layar petugas; kanal ke pemesan belum dirancang |

## 16. Daftar Periksa Penerimaan Desain

| ID | Pemeriksaan |
|---|---|
| DS-01 | Font hanya Newsreader, Atkinson Hyperlegible (Next), dan IBM Plex Mono; tidak ada Inter, Plus Jakarta Sans, Poppins, maupun font di daftar terlarang |
| DS-02 | Hanya satu warna aksen; warna lain hanya pada status |
| DS-03 | Tidak ada `box-shadow`, gradasi, atau ilustrasi |
| DS-04 | Katalog berupa daftar baris; stok 0 menampilkan tombol "Pesan" |
| DS-05 | Setiap hasil peminjaman, perpanjangan, dan pengembalian tampil sebagai `.pesan` dengan penanda teks; penolakan memuat alasan |
| DS-06 | Badge status mengikuti tabel bagian 8 dan selalu bertuliskan teks |
| DS-07 | Formulir: label di atas, "(wajib)" tertulis, galat inline diawali "Galat:" |
| DS-08 | Tabel: tanpa garis vertikal, angka dan kode memakai font kode, rata kanan untuk nominal |
| DS-09 | Layar Pengembalian mengikuti alur 7.3, termasuk blok denda hanya bila terlambat |
| DS-10 | Menu Admin hanya tampil untuk peran Admin |
| DS-11 | Lolos kontras AA, navigasi papan ketik, dan fokus terlihat |
| DS-12 | Responsif pada tiga rentang lebar tanpa gulir horizontal pada `<body>` |
| DS-13 | Tampilan cetak bukti pengembalian sesuai bagian 11 |
| DS-14 | Semua teks antarmuka berbahasa Indonesia |
| DS-15 | Tidak ada nilai warna atau ukuran di luar token |
