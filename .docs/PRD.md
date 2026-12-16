# PRD — Sistem Informasi Perpustakaan

| Item | Keterangan |
|---|---|
| Versi | 1.0 (Draft) |
| Tanggal | 15 Desember 2026 |
| Sumber | Use Case, Class Diagram, ERD, Activity (Peminjaman & Pengembalian), Sequence (Peminjaman & Pengembalian) |
| Status | Draft untuk review |

> **Catatan membaca dokumen.** Semua requirement di bawah diturunkan langsung dari diagram UML. Bagian yang **tidak ada di UML** (mis. kebutuhan non-fungsional, metrik keberhasilan) ditandai **[Usulan]**. Hal yang ambigu atau tidak konsisten antar diagram dikumpulkan di bagian [Asumsi & Pertanyaan Terbuka](#12-asumsi--pertanyaan-terbuka).

---

## Daftar Isi

1. [Ringkasan](#1-ringkasan)
2. [Latar Belakang & Tujuan](#2-latar-belakang--tujuan)
3. [Ruang Lingkup](#3-ruang-lingkup)
4. [Aktor & Peran](#4-aktor--peran)
5. [Use Case](#5-use-case)
6. [Kebutuhan Fungsional](#6-kebutuhan-fungsional)
7. [Aturan Bisnis](#7-aturan-bisnis)
8. [Model Data](#8-model-data)
9. [Alur Interaksi Sistem](#9-alur-interaksi-sistem-dari-sequence-diagram)
10. [Kebutuhan Non-Fungsional [Usulan]](#10-kebutuhan-non-fungsional-usulan)
11. [Metrik Keberhasilan [Usulan]](#11-metrik-keberhasilan-usulan)
12. [Asumsi & Pertanyaan Terbuka](#12-asumsi--pertanyaan-terbuka)
13. [Matriks Keterlacakan](#13-matriks-keterlacakan)
14. [Glosarium](#14-glosarium)

---

## 1. Ringkasan

Sistem Perpustakaan adalah aplikasi untuk mengelola katalog buku, keanggotaan, peminjaman, pengembalian, perpanjangan, reservasi, dan denda keterlambatan. Sistem melayani tiga peran: **Anggota**, **Petugas**, dan **Admin**.

## 2. Latar Belakang & Tujuan

### 2.1 Masalah yang Diselesaikan

Disimpulkan dari alur di UML:

- Pencatatan peminjaman/pengembalian dan stok buku perlu otomatis dan konsisten.
- Validasi syarat peminjaman (status anggota, batas pinjam, stok) harus dilakukan sistem, bukan manual.
- Denda keterlambatan perlu dihitung dan dicatat berdasarkan aturan yang dapat diatur.
- Anggota perlu diberi tahu saat buku yang direservasi tersedia.

### 2.2 Tujuan Produk

1. Anggota dapat mencari buku dan mengajukan peminjaman secara mandiri.
2. Petugas dapat memproses pengembalian, denda, dan pengelolaan data (buku, kategori, anggota) dengan cepat.
3. Admin dapat mengatur aturan perpustakaan, mengelola petugas, melihat laporan, dan melakukan backup data.
4. Stok dan status transaksi selalu akurat.

## 3. Ruang Lingkup

### 3.1 Dalam Lingkup

- Registrasi & login
- Katalog: lihat dan cari buku, pengelolaan buku & kategori
- Peminjaman, perpanjangan, pengembalian
- Reservasi buku
- Denda dan pencatatan pembayaran denda
- Pengelolaan anggota dan petugas
- Pengaturan aturan perpustakaan
- Laporan dan backup data
- Riwayat peminjaman dan denda anggota

### 3.2 Di Luar Lingkup (belum ada di UML)

- Pembayaran denda online / payment gateway (pembayaran dicatat petugas)
- Buku digital / e-book
- Integrasi dengan sistem eksternal
- Aplikasi mobile native (platform belum ditentukan di UML)

## 4. Aktor & Peran

| Aktor | Deskripsi | Use case utama |
|---|---|---|
| **Anggota** | Pengguna perpustakaan yang meminjam buku | Registrasi & Login, Melihat & mencari katalog, Mengajukan peminjaman, Memperpanjang peminjaman, Melihat riwayat & denda |
| **Petugas** | Staf operasional perpustakaan | Mengelola buku & kategori, Mengelola anggota, Memproses pengembalian, Mencatat pembayaran denda, Melihat laporan |
| **Admin** | Pengelola sistem | Mengelola petugas, Mengatur aturan perpustakaan, Backup data, Melihat laporan |
| **Sistem** | Pelaku otomatis (swimlane "Sistem") | Validasi, hitung denda, update stok, kirim notifikasi, cetak bukti |

> Peran disimpan pada `USERS.role` dengan nilai `anggota`, `petugas`, `admin`.

## 5. Use Case

| ID | Use Case | Aktor | Relasi |
|---|---|---|---|
| UC-01 | Registrasi & Login | Anggota, Petugas, Admin* | — |
| UC-02 | Melihat & mencari katalog | Anggota | — |
| UC-03 | Mengajukan peminjaman | Anggota | `«include»` UC-04 |
| UC-04 | Validasi peminjaman | (internal) | di-include oleh UC-03 dan UC-05 |
| UC-05 | Memperpanjang peminjaman | Anggota | `«include»` UC-04 |
| UC-06 | Melihat riwayat & denda | Anggota | — |
| UC-07 | Mengelola buku & kategori | Petugas | — |
| UC-08 | Mengelola anggota | Petugas | — |
| UC-09 | Memproses pengembalian | Petugas | — |
| UC-10 | Mencatat pembayaran denda | Petugas | `«extend»` UC-09 (hanya bila terlambat) |
| UC-11 | Melihat laporan | Admin, Petugas* | — |
| UC-12 | Mengelola petugas | Admin | — |
| UC-13 | Mengatur aturan perpustakaan | Admin | — |
| UC-14 | Backup data | Admin | — |

\* Garis aktor pada UC-01 dan UC-11 tidak sepenuhnya jelas di diagram; lihat [bagian 12](#12-asumsi--pertanyaan-terbuka).

## 6. Kebutuhan Fungsional

### 6.1 Autentikasi & Akun (UC-01)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-01 | Sistem menyediakan registrasi anggota dan login dengan `username` + `password`. | Must |
| FR-02 | Password disimpan sebagai hash (`password_hash`), bukan teks asli. | Must |
| FR-03 | Sistem menyediakan fungsi `logout`. | Must |
| FR-04 | Bila verifikasi login gagal, pengguna dikembalikan ke form login (activity peminjaman). | Must |
| FR-05 | Hak akses ditentukan oleh `role` (anggota / petugas / admin). | Must |

**Kriteria penerimaan**

| Kondisi | Hasil yang diharapkan |
|---|---|
| Login dengan kredensial valid | Mengarahkan ke fitur sesuai peran |
| Login dengan kredensial salah | Menampilkan kegagalan dan tetap di halaman login |

### 6.2 Katalog (UC-02, UC-07)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-06 | Anggota dapat melihat dan mencari buku (data: ISBN, judul, pengarang, penerbit, tahun terbit, stok, lokasi rak, kategori). | Must |
| FR-07 | Petugas dapat menambah, mengubah, dan menghapus buku. | Must |
| FR-08 | Petugas dapat mengelola kategori buku. Setiap buku termasuk dalam satu kategori. | Must |
| FR-09 | Sistem menampilkan stok dan lokasi rak setiap buku (`getStok`, `tampilkanInfo`). | Must |

### 6.3 Peminjaman (UC-03, UC-04)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-10 | Anggota yang sudah login memilih buku dan mengajukan peminjaman dengan mengisi **jumlah**. | Must |
| FR-11 | Sistem mengambil aturan perpustakaan (`maksBuku`, `lamaPinjam`) sebelum validasi. | Must |
| FR-12 | Sistem memvalidasi: (a) anggota berstatus **aktif**, (b) jumlah pinjam **> 0**, (c) batas maksimal pinjam **tidak terlampaui**. | Must |
| FR-13 | Bila validasi lolos, sistem memeriksa **stok cukup**. | Must |
| FR-14 | Bila stok cukup: stok dikurangi, transaksi peminjaman dibuat (anggota, buku, jumlah, tanggal pinjam, tanggal jatuh tempo), lalu hasil **berhasil + tanggal jatuh tempo** dikirim ke anggota. | Must |
| FR-15 | Bila stok tidak cukup: stok **tidak berubah** dan anggota menerima penolakan "stok tidak cukup". | Must |
| FR-16 | Bila syarat anggota/jumlah/batas tidak terpenuhi: anggota menerima penolakan beserta **alasan**. | Must |
| FR-17 | Tanggal jatuh tempo = tanggal pinjam + `lamaPinjamHari` (dari aturan perpustakaan). | Must |

**Alur ringkas (activity + sequence)**

1. Anggota login → sistem verifikasi.
2. Anggota cari & pilih buku → ajukan peminjaman (isi jumlah).
3. Sistem ambil aturan, cek status anggota & batas pinjam.
4. Jika tidak memenuhi → kirim penolakan beserta alasan → selesai.
5. Jika memenuhi → cek jumlah > 0 dan stok cukup.
6. Jika stok tidak cukup → tolak → selesai.
7. Jika stok cukup → kurangi stok → catat transaksi & tanggal → kirim konfirmasi berhasil → selesai.

**Kriteria penerimaan**

| Kondisi (Given) | Hasil yang diharapkan |
|---|---|
| Anggota aktif, jumlah valid, stok cukup | Peminjaman tercatat, stok berkurang sebesar jumlah, konfirmasi memuat tanggal jatuh tempo |
| Stok kurang dari jumlah | Stok tetap, peminjaman tidak dibuat, muncul pesan "stok tidak cukup" |
| Anggota tidak aktif atau batas terlampaui | Peminjaman tidak dibuat, muncul alasan penolakan |

### 6.4 Perpanjangan (UC-05)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-18 | Anggota dapat memperpanjang peminjaman (`perpanjang`) selama tidak melebihi `maksPerpanjang`. | Must |
| FR-19 | Sistem mencatat jumlah perpanjangan pada `jumlah_perpanjang` dan memperbarui tanggal jatuh tempo. | Must |
| FR-20 | Perpanjangan melewati Validasi Peminjaman (UC-04 di-include). | Must |

> Alur detail perpanjangan **tidak ada** di activity/sequence; lihat [bagian 12](#12-asumsi--pertanyaan-terbuka).

### 6.5 Pengembalian (UC-09)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-21 | Anggota menyerahkan buku ke petugas; petugas mencari data peminjaman (`prosesPengembalian(idPeminjaman)`). | Must |
| FR-22 | Sistem memeriksa bahwa peminjaman **ditemukan dan berstatus `dipinjam`**. Jika tidak, sistem menampilkan "data tidak valid". | Must |
| FR-23 | Sistem menghitung selisih hari dari tanggal jatuh tempo (`hitungKeterlambatan`). | Must |
| FR-24 | Jika terlambat (> 0 hari): sistem menghitung dan mencatat denda, lalu menampilkannya. | Must |
| FR-25 | Setelah pembayaran denda dikonfirmasi petugas, sistem menandai denda lunas (`bayar`). | Must |
| FR-26 | Sistem menambah stok buku, mengisi `tanggal_kembali`, dan mengubah status peminjaman menjadi `dikembalikan`. | Must |
| FR-27 | Sistem memeriksa antrian reservasi untuk buku tersebut; bila ada reservasi `menunggu`, sistem mengirim notifikasi ke pemesan pertama. | Must |
| FR-28 | Sistem mencetak bukti pengembalian dan anggota menerimanya. | Must |

**Alur ringkas**

1. Anggota serahkan buku → petugas cari data peminjaman.
2. Sistem validasi (ditemukan & berstatus dipinjam?). Tidak → "data tidak valid".
3. Hitung hari keterlambatan. Terlambat? Ya → hitung & catat denda → anggota bayar → petugas terima pembayaran.
4. Tambah stok, isi tanggal kembali, status `dikembalikan`.
5. Ada reservasi menunggu? Ya → kirim notifikasi ke pemesan.
6. Cetak bukti pengembalian → anggota menerima bukti.

**Kriteria penerimaan**

| Kondisi (Given) | Hasil yang diharapkan |
|---|---|
| Peminjaman `dipinjam` dikembalikan tepat waktu | Tidak ada denda, stok bertambah, status `dikembalikan`, bukti tercetak |
| Terlambat N hari | Denda = N × tarif/hari tercatat dengan status `belum lunas` sampai dibayar |
| Id peminjaman tidak ditemukan atau sudah dikembalikan | Muncul "data tidak valid", stok tidak berubah |
| Ada reservasi `menunggu` untuk buku itu | Pemesan pertama (antrian terawal) mendapat notifikasi |

### 6.6 Denda (UC-10)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-29 | Nominal denda = `jumlahHari` × `tarifDendaPerHari` (dari aturan perpustakaan). | Must |
| FR-30 | Denda memiliki status bayar: `belum lunas` / `lunas`, serta `tanggal_bayar` (nullable). | Must |
| FR-31 | Petugas mencatat pembayaran denda; satu peminjaman memiliki 0 atau 1 denda. | Must |
| FR-32 | Anggota dapat melihat riwayat peminjaman dan denda miliknya (UC-06, `lihatRiwayat`). | Must |

### 6.7 Reservasi

| ID | Requirement | Prioritas |
|---|---|---|
| FR-33 | Anggota dapat memesan buku (`reservasi(Buku)`) dan membatalkan reservasi (`batalkan`). | Must |
| FR-34 | Status reservasi: `menunggu`, `siap`, `dibatalkan`, `selesai`. | Must |
| FR-35 | Saat buku dikembalikan dan ada antrian, notifikasi dikirim ke pemesan pertama (lihat FR-27). | Must |

> Reservasi muncul di class diagram, ERD, dan alur pengembalian, tetapi **belum ada sebagai use case** ([bagian 12](#12-asumsi--pertanyaan-terbuka)).

### 6.8 Manajemen Anggota & Petugas (UC-08, UC-12)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-36 | Petugas dapat mengelola data anggota (nomor anggota, nama, email, no HP, status, masa berlaku). | Must |
| FR-37 | Status anggota: `aktif`, `diblokir`, `kedaluwarsa`. Hanya `aktif` yang boleh meminjam. | Must |
| FR-38 | Admin dapat mengelola data petugas (nama, jabatan) beserta akun pengguna. | Must |

### 6.9 Administrasi (UC-11, UC-13, UC-14)

| ID | Requirement | Prioritas |
|---|---|---|
| FR-39 | Admin dapat mengatur aturan perpustakaan: `maksBuku`, `lamaPinjamHari`, `maksPerpanjang`, `tarifDendaPerHari`. | Must |
| FR-40 | Admin (dan petugas, `lihatLaporan`) dapat melihat laporan. Isi laporan belum didefinisikan. | Should |
| FR-41 | Admin dapat melakukan backup data. | Should |

## 7. Aturan Bisnis

| ID | Aturan |
|---|---|
| BR-01 | Hanya anggota berstatus `aktif` yang dapat meminjam. |
| BR-02 | Jumlah pinjam harus > 0 dan tidak boleh melampaui `maksBuku`. |
| BR-03 | Peminjaman hanya berhasil jika stok ≥ jumlah yang diminta; stok dikurangi saat peminjaman berhasil. |
| BR-04 | Tanggal jatuh tempo = tanggal pinjam + `lamaPinjamHari`. |
| BR-05 | Jumlah perpanjangan tidak boleh melebihi `maksPerpanjang`. |
| BR-06 | Pengembalian hanya valid untuk peminjaman yang ditemukan dan berstatus `dipinjam`. |
| BR-07 | Denda hanya timbul jika tanggal kembali melewati jatuh tempo; nominal = hari terlambat × `tarifDendaPerHari`. |
| BR-08 | Stok bertambah saat pengembalian diproses (setelah denda, bila ada, dibayar). |
| BR-09 | Saat buku dikembalikan dan ada reservasi `menunggu`, pemesan pertama diberi notifikasi. |
| BR-10 | Satu peminjaman memiliki 1..* detail peminjaman dan 0..1 denda. |

## 8. Model Data

### 8.1 Entitas (dari ERD)

**USERS**

| Atribut | Keterangan |
|---|---|
| `id_user` | PK |
| `username` | |
| `password_hash` | |
| `role` | anggota / petugas / admin |
| `dibuat_pada` | |

**ANGGOTA**

| Atribut | Keterangan |
|---|---|
| `id_anggota` | PK |
| `id_user` | FK |
| `nomor_anggota` | |
| `nama` | |
| `email` | |
| `no_hp` | |
| `status` | aktif / diblokir / kedaluwarsa |
| `masa_berlaku` | |

**PETUGAS**

| Atribut | Keterangan |
|---|---|
| `id_petugas` | PK |
| `id_user` | FK |
| `nama` | |
| `jabatan` | |

**KATEGORI**

| Atribut | Keterangan |
|---|---|
| `id_kategori` | PK |
| `nama` | |

**BUKU**

| Atribut | Keterangan |
|---|---|
| `id_buku` | PK |
| `id_kategori` | FK |
| `isbn` | |
| `judul` | |
| `pengarang` | |
| `penerbit` | |
| `tahun_terbit` | |
| `stok` | |
| `lokasi_rak` | |

**PEMINJAMAN**

| Atribut | Keterangan |
|---|---|
| `id_peminjaman` | PK |
| `id_anggota` | FK |
| `id_petugas` | FK (nullable) |
| `tanggal_pinjam` | |
| `tanggal_jatuh_tempo` | |
| `tanggal_kembali` | nullable |
| `jumlah_perpanjang` | |
| `status` | dipinjam / dikembalikan / terlambat |

**DETAIL_PEMINJAMAN**

| Atribut | Keterangan |
|---|---|
| `id_detail` | PK |
| `id_peminjaman` | FK |
| `id_buku` | FK |
| `jumlah` | |

**DENDA**

| Atribut | Keterangan |
|---|---|
| `id_denda` | PK |
| `id_peminjaman` | FK |
| `jumlah_hari` | |
| `nominal` | decimal |
| `status_bayar` | belum lunas / lunas |
| `tanggal_bayar` | nullable |

**RESERVASI**

| Atribut | Keterangan |
|---|---|
| `id_reservasi` | PK |
| `id_anggota` | FK |
| `id_buku` | FK |
| `tanggal_reservasi` | |
| `status` | menunggu / siap / dibatalkan / selesai |

**ATURAN**

| Atribut | Keterangan |
|---|---|
| `id_aturan` | PK |
| `maks_buku` | |
| `lama_pinjam_hari` | |
| `maks_perpanjang` | |
| `tarif_denda_per_hari` | decimal |

### 8.2 Relasi

| Relasi | Kardinalitas |
|---|---|
| USERS — PETUGAS ("punya profil") | 1 : 0..1 |
| USERS — ANGGOTA ("punya profil") | 1 : 0..1 |
| ANGGOTA — PEMINJAMAN ("melakukan") | 1 : 0..* |
| PETUGAS — PEMINJAMAN ("memproses") | 1 : 0..* |
| PEMINJAMAN — DETAIL_PEMINJAMAN ("terdiri dari") | 1 : 1..* |
| BUKU — DETAIL_PEMINJAMAN ("dipinjam") | 1 : 0..* |
| PEMINJAMAN — DENDA ("menimbulkan") | 1 : 0..1 |
| KATEGORI — BUKU ("mengelompokkan") | 1 : 0..* |
| ANGGOTA — RESERVASI ("memesan") | 1 : 0..* |
| BUKU — RESERVASI ("dipesan") | 1 : 0..* |
| ATURAN | Tabel konfigurasi (tidak punya FK; dirujuk oleh logika peminjaman & denda) |

### 8.3 Model Domain (dari Class Diagram)

| Kelas | Atribut | Method | Keterangan |
|---|---|---|---|
| **Pengguna** | `idPengguna`, `username`, `passwordHash`, `role` | `login()`, `logout()` | Generalisasi untuk **Anggota** dan **Petugas** |
| **Anggota** | — | `ajukanPeminjaman(Buku, jumlah)`, `perpanjang(Peminjaman)`, `reservasi(Buku)`, `lihatRiwayat()` | |
| **Petugas** | — | `kelolaBuku()`, `kelolaAnggota()`, `prosesPengembalian(Peminjaman)`, `lihatLaporan()` | |
| **Peminjaman** | — | `buat()`, `perpanjang()`, `selesaikan()`, `hitungKeterlambatan()` | |
| **Denda** | — | `hitung()`, `bayar()` | |
| **Reservasi** | — | `batalkan()` | |
| **Buku** | — | `pinjamBuku(jumlah)`, `kembalikan(jumlah)`, `getStok()`, `tampilkanInfo()` | |
| **AturanPerpustakaan** | `maksBuku`, `lamaPinjamHari`, `maksPerpanjang`, `tarifDendaPerHari` | — | Dipakai Peminjaman ("mengikuti") dan Denda ("tarif") |

## 9. Alur Interaksi Sistem (dari Sequence Diagram)

### 9.1 Peminjaman

`Anggota → Sistem Peminjaman: ajukan(idBuku, jumlah)`

```text
1. Sistem → AturanPerpustakaan : ambilAturan()  →  maksBuku, lamaPinjam
2. Sistem : cekStatusAnggota() dan cekBatasPinjam()
3. alt [anggota aktif, jumlah > 0, batas belum terlampaui]
     Sistem → Buku : pinjamBuku(jumlah)
     alt [stok cukup]
        Buku → Sistem : true (stok dikurangi)
        Sistem → Peminjaman : buat(anggota, buku, jumlah, jatuhTempo)  →  idPeminjaman
        Hasil : berhasil + tanggal jatuh tempo
     alt [stok tidak cukup]
        Buku → Sistem : false (stok tidak berubah)
        Hasil : ditolak (stok tidak cukup)
4. else [tidak memenuhi syarat]
     Hasil : ditolak (alasan)
```

### 9.2 Pengembalian

`Petugas → Sistem Pengembalian: prosesPengembalian(idPeminjaman)`

```text
1. Peminjaman : cariPeminjaman(idPeminjaman)  →  data peminjaman (status dipinjam)
2. Peminjaman : hitungKeterlambatan()  →  jumlah hari terlambat
3. opt [terlambat > 0 hari]
     Denda : hitung(hariTerlambat, tarif)  →  nominal denda
     Tampilkan denda
     konfirmasiPembayaran()
     Denda : bayar()
4. Buku : kembalikan(jumlah)  →  stok bertambah
5. Peminjaman : selesaikan(tanggalKembali, status: dikembalikan)
6. Reservasi : cekAntrian(idBuku)
7. opt [ada reservasi menunggu]
     pemesan pertama → kirimNotifikasi(pemesan)
8. Kembalikan bukti pengembalian ke petugas
```

## 10. Kebutuhan Non-Fungsional [Usulan]

> Tidak tercantum di UML; diusulkan agar PRD lengkap. Silakan sesuaikan.

| ID | Kategori | Usulan |
|---|---|---|
| NFR-01 | Keamanan | Password di-hash (sudah tersirat di ERD), sesi login memiliki timeout, kontrol akses berbasis peran. |
| NFR-02 | Integritas data | Pengurangan/penambahan stok dan pembuatan transaksi bersifat atomik (transaksi database) agar stok tidak bocor saat gagal di tengah proses. |
| NFR-03 | Konkurensi | Dua anggota yang meminjam buku terakhir secara bersamaan tidak boleh membuat stok negatif. |
| NFR-04 | Kinerja | Pencarian katalog dan validasi peminjaman responsif (target awal: < 2 detik). |
| NFR-05 | Ketersediaan data | Backup berkala dan dapat dipulihkan (terkait UC-14). |
| NFR-06 | Audit | Perubahan aturan, status denda, dan transaksi tercatat siapa/kapan. |
| NFR-07 | Usability | Antarmuka berbahasa Indonesia; pesan penolakan menjelaskan alasan secara jelas. |

## 11. Metrik Keberhasilan [Usulan]

- Persentase pengajuan peminjaman yang diproses tanpa intervensi manual.
- Selisih stok sistem vs stok fisik saat stock opname (target mendekati 0).
- Waktu rata-rata pemrosesan pengembalian oleh petugas.
- Persentase denda yang tercatat lunas.
- Jumlah reservasi yang berhasil dinotifikasi saat buku kembali.

## 12. Asumsi & Pertanyaan Terbuka

Temuan dari pembacaan silang ketujuh diagram:

| # | Temuan | Dampak | Usulan |
|---|---|---|---|
| 1 | **Admin** ada di use case dan `USERS.role`, tetapi **tidak ada kelas Admin** di class diagram dan tidak ada tabel profil admin. | Model data tidak konsisten | Tambah kelas Admin atau jadikan Admin sekadar peran pada Pengguna. |
| 2 | **Reservasi** ada di class, ERD, dan activity pengembalian, tetapi **tidak ada use case**-nya (buat/batalkan reservasi). | Fitur tidak terdefinisi di sisi aktor | Tambah use case "Memesan buku" dan "Membatalkan reservasi" untuk Anggota. |
| 3 | **Perpanjangan** ada di use case dan class, tetapi **tidak ada activity/sequence**-nya. | Aturan detail belum jelas | Buat diagram alur perpanjangan (apakah boleh jika terlambat, ada reservasi, atau denda belum lunas?). |
| 4 | Garis aktor pada **Registrasi & Login** dan **Melihat Laporan** tidak jelas. | Hak akses ambigu | Asumsi: login untuk semua peran, registrasi untuk anggota, laporan untuk admin dan petugas. |
| 5 | Relasi **«extends»** antara *Mencatat pembayaran denda* dan *Memproses pengembalian*: arah panah tampak seperti generalisasi. | Notasi UML kurang tepat | Asumsi: pembayaran denda adalah *extend* dari pengembalian (hanya jika terlambat). |
| 6 | Sequence peminjaman menerima **satu `idBuku`** + jumlah, sedangkan model mendukung **banyak detail** (1..*). | Peminjaman multi-judul belum jelas | Tentukan: satu transaksi = satu judul, atau keranjang multi-judul. |
| 7 | `status` peminjaman di ERD memuat **`terlambat`**, tetapi tidak ada alur yang mengubahnya (activity hanya `dipinjam` → `dikembalikan`). | Status tidak terpakai | Tentukan apakah ada job harian yang menandai terlambat, atau status dihitung dari tanggal. |
| 8 | Pada activity pengembalian, **stok baru bertambah setelah denda dibayar**. | Buku bisa "tertahan" jika denda belum dibayar | Konfirmasi: apakah pengembalian boleh diselesaikan dengan denda tertunda? (ERD punya status denda *belum lunas*, yang mengisyaratkan boleh.) |
| 9 | `PEMINJAMAN.id_petugas` bersifat **nullable**, padahal peminjaman diajukan mandiri oleh anggota. | — | Asumsi: petugas terisi saat pengembalian diproses. |
| 10 | **Laporan** dan **Backup Data** punya use case, tetapi tidak ada rincian isi laporan, format, atau jadwal backup. | Scope belum terdefinisi | Definisikan jenis laporan (mis. peminjaman, denda, buku terpopuler) dan kebijakan backup. |
| 11 | Pada activity peminjaman, **masa berlaku** anggota (`masa_berlaku`) tidak disebut secara eksplisit, hanya "member aktif". | Aturan kedaluwarsa kabur | Asumsi: anggota yang melewati `masa_berlaku` berstatus `kedaluwarsa` dan tidak aktif. |
| 12 | Tidak ada mekanisme **notifikasi** (email/SMS/in-app) yang ditentukan, juga tidak ada batas waktu reservasi `siap` sebelum hangus. | Fitur notifikasi belum lengkap | Tentukan kanal notifikasi dan masa tunggu pengambilan buku. |
| 13 | Class Anggota memiliki `ajukanPeminjaman` yang mengembalikan `Peminjaman`, sedangkan kardinalitas **Anggota–Reservasi** sudah ada, tetapi **tidak ada relasi Buku–Peminjaman langsung** (hanya via DetailPeminjaman). | — | Sudah konsisten dengan ERD; cukup dicatat. |

## 13. Matriks Keterlacakan

| Use Case | Requirement | Diagram sumber |
|---|---|---|
| UC-01 | FR-01 – FR-05 | Use Case, Class (Pengguna), ERD (USERS), Activity peminjaman |
| UC-02 | FR-06, FR-09 | Use Case, Class (Buku), ERD (BUKU) |
| UC-03, UC-04 | FR-10 – FR-17 | Activity peminjaman, Sequence peminjaman, Class, ERD |
| UC-05 | FR-18 – FR-20 | Use Case, Class (Peminjaman, Anggota), ERD (`jumlah_perpanjang`) |
| UC-06 | FR-32 | Use Case, Class (`lihatRiwayat`) |
| UC-07 | FR-07, FR-08 | Use Case, Class (Petugas, Kategori) |
| UC-08 | FR-36, FR-37 | Use Case, Class (Anggota), ERD (ANGGOTA) |
| UC-09 | FR-21 – FR-28 | Activity pengembalian, Sequence pengembalian |
| UC-10 | FR-29 – FR-31 | Use Case, Class (Denda), ERD (DENDA) |
| — (Reservasi) | FR-33 – FR-35 | Class, ERD, Activity & Sequence pengembalian |
| UC-11 | FR-40 | Use Case, Class (`lihatLaporan`) |
| UC-12 | FR-38 | Use Case |
| UC-13 | FR-39 | Use Case, Class & ERD (Aturan) |
| UC-14 | FR-41 | Use Case |

## 14. Glosarium

| Istilah | Arti |
|---|---|
| Peminjaman | Transaksi meminjam buku oleh anggota |
| Jatuh tempo | Batas tanggal pengembalian buku |
| Denda | Biaya keterlambatan pengembalian |
| Reservasi | Pemesanan buku yang sedang tidak tersedia |
| Aturan Perpustakaan | Konfigurasi batas pinjam, lama pinjam, maks perpanjang, tarif denda |