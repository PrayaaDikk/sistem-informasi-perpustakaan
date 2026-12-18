<?php

use App\Controllers\AnggotaController;
use App\Controllers\AturanController;
use App\Controllers\AuthController;
use App\Controllers\BackupController;
use App\Controllers\BukuController;
use App\Controllers\DashboardController;
use App\Controllers\DendaController;
use App\Controllers\KatalogController;
use App\Controllers\KategoriController;
use App\Controllers\LaporanController;
use App\Controllers\NotifikasiController;
use App\Controllers\PeminjamanController;
use App\Controllers\PengembalianController;
use App\Controllers\PetugasController;
use App\Controllers\ReservasiController;
use App\Controllers\RiwayatController;
use App\Core\Router;

$router = new Router();

$router->get('/', DashboardController::class, 'index');
$router->get('/masuk', AuthController::class, 'loginForm', guestOnly: true);
$router->post('/masuk', AuthController::class, 'login', guestOnly: true);
$router->get('/daftar', AuthController::class, 'registerForm', guestOnly: true);
$router->post('/daftar', AuthController::class, 'register', guestOnly: true);
$router->post('/keluar', AuthController::class, 'logout', ['anggota', 'petugas', 'admin']);

$router->get('/katalog', KatalogController::class, 'index', ['anggota']);
$router->get('/katalog/{id}', KatalogController::class, 'show', ['anggota']);
$router->get('/peminjaman/ajukan/{id}', PeminjamanController::class, 'create', ['anggota']);
$router->get('/peminjaman/{id}', PeminjamanController::class, 'show', ['anggota', 'petugas', 'admin']);
$router->post('/peminjaman', PeminjamanController::class, 'store', ['anggota']);
$router->post('/peminjaman/{id}/perpanjang', PeminjamanController::class, 'renew', ['anggota']);
$router->get('/riwayat', RiwayatController::class, 'index', ['anggota']);
$router->get('/reservasi', ReservasiController::class, 'index', ['anggota', 'petugas', 'admin']);
$router->post('/reservasi', ReservasiController::class, 'store', ['anggota']);
$router->post('/reservasi/{id}/batalkan', ReservasiController::class, 'cancel', ['anggota']);
$router->post('/notifikasi/baca', NotifikasiController::class, 'read', ['anggota']);

$router->get('/pengembalian', PengembalianController::class, 'index', ['petugas']);
$router->get('/pengembalian/{id}', PengembalianController::class, 'show', ['petugas']);
$router->post('/pengembalian/{id}/bayar', PengembalianController::class, 'pay', ['petugas']);
$router->post('/pengembalian/{id}/selesaikan', PengembalianController::class, 'complete', ['petugas']);
$router->get('/pengembalian/{id}/bukti', PengembalianController::class, 'bukti', ['petugas']);
$router->get('/pengembalian/{id}/cetak', PengembalianController::class, 'receipt', ['petugas']);
$router->get('/buku', BukuController::class, 'index', ['petugas']);
$router->get('/buku/tambah', BukuController::class, 'create', ['petugas']);
$router->post('/buku', BukuController::class, 'store', ['petugas']);
$router->get('/buku/{id}/ubah', BukuController::class, 'edit', ['petugas']);
$router->post('/buku/{id}', BukuController::class, 'update', ['petugas']);
$router->post('/buku/{id}/hapus', BukuController::class, 'destroy', ['petugas']);
$router->get('/kategori', KategoriController::class, 'index', ['petugas']);
$router->post('/kategori', KategoriController::class, 'store', ['petugas']);
$router->post('/kategori/{id}', KategoriController::class, 'update', ['petugas']);
$router->post('/kategori/{id}/hapus', KategoriController::class, 'destroy', ['petugas']);
$router->get('/anggota', AnggotaController::class, 'index', ['petugas']);
$router->get('/anggota/tambah', AnggotaController::class, 'create', ['petugas']);
$router->post('/anggota', AnggotaController::class, 'store', ['petugas']);
$router->get('/anggota/{id}/ubah', AnggotaController::class, 'edit', ['petugas']);
$router->post('/anggota/{id}', AnggotaController::class, 'update', ['petugas']);
$router->post('/anggota/{id}/hapus', AnggotaController::class, 'destroy', ['petugas']);
$router->get('/denda', DendaController::class, 'index', ['petugas']);
$router->post('/denda/{id}/bayar', DendaController::class, 'pay', ['petugas']);
$router->get('/laporan', LaporanController::class, 'index', ['petugas', 'admin']);

$router->get('/petugas', PetugasController::class, 'index', ['admin']);
$router->get('/petugas/tambah', PetugasController::class, 'create', ['admin']);
$router->post('/petugas', PetugasController::class, 'store', ['admin']);
$router->get('/petugas/{id}/ubah', PetugasController::class, 'edit', ['admin']);
$router->post('/petugas/{id}', PetugasController::class, 'update', ['admin']);
$router->post('/petugas/{id}/hapus', PetugasController::class, 'destroy', ['admin']);
$router->get('/aturan', AturanController::class, 'edit', ['admin']);
$router->post('/aturan', AturanController::class, 'update', ['admin']);
$router->get('/backup', BackupController::class, 'index', ['admin']);
$router->post('/backup', BackupController::class, 'download', ['admin']);

return $router;
