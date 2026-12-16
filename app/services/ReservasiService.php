<?php

namespace App\Services;

use App\Core\App;
use App\Core\Audit;

final class ReservasiService
{
    public static function daftar(int $idAnggota): array
    {
        return App::db()->fetchAll(
            'SELECT r.id_reservasi, r.tanggal_reservasi, r.status,
                    b.id_buku, b.judul, b.isbn, b.lokasi_rak, b.stok
             FROM reservasi r
             JOIN buku b ON b.id_buku = r.id_buku
             WHERE r.id_anggota = :id_anggota
             ORDER BY FIELD(r.status, "siap", "menunggu", "selesai", "dibatalkan"), r.tanggal_reservasi DESC',
            ['id_anggota' => $idAnggota]
        );
    }

    public static function daftarSemua(string $cari = '', string $status = ''): array
    {
        $sql = 'SELECT r.id_reservasi, r.tanggal_reservasi, r.status,
                       a.id_anggota, a.nomor_anggota, a.nama AS nama_anggota,
                       b.id_buku, b.judul, b.isbn, b.lokasi_rak, b.stok
                FROM reservasi r
                JOIN anggota a ON a.id_anggota = r.id_anggota
                JOIN buku b ON b.id_buku = r.id_buku';
        $parameter = [];
        $where = [];

        if (in_array($status, ['menunggu', 'siap', 'selesai', 'dibatalkan'], true)) {
            $where[] = 'r.status = :status';
            $parameter['status'] = $status;
        }
        if ($cari !== '') {
            $like = '%' . $cari . '%';
            $where[] = '(a.nama LIKE :cari_nama OR a.nomor_anggota LIKE :cari_nomor OR b.judul LIKE :cari_judul OR b.isbn LIKE :cari_isbn)';
            $parameter['cari_nama'] = $like;
            $parameter['cari_nomor'] = $like;
            $parameter['cari_judul'] = $like;
            $parameter['cari_isbn'] = $like;
        }
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY FIELD(r.status, "siap", "menunggu", "selesai", "dibatalkan"), r.tanggal_reservasi DESC, r.id_reservasi DESC';

        return App::db()->fetchAll($sql, $parameter);
    }

    public static function pesan(int $idAnggota, int $idBuku): array
    {
        try {
            return App::db()->transaction(static function () use ($idAnggota, $idBuku): array {
                $anggota = App::db()->fetch(
                    'SELECT status FROM anggota WHERE id_anggota = :id',
                    ['id' => $idAnggota]
                );
                if ($anggota === null || $anggota['status'] !== 'aktif') {
                    return self::ditolak('Status keanggotaan Anda tidak aktif.');
                }

                $buku = App::db()->fetch(
                    'SELECT judul, stok FROM buku WHERE id_buku = :id FOR UPDATE',
                    ['id' => $idBuku]
                );
                if ($buku === null) {
                    return self::ditolak('Buku tidak ditemukan.');
                }
                if ((int) $buku['stok'] > 0) {
                    return ['success' => false, 'type' => 'info', 'message' => 'Info. Buku masih tersedia. Silakan ajukan peminjaman.'];
                }

                $sudah = (int) App::db()->fetchColumn(
                    'SELECT COUNT(*) FROM reservasi
                     WHERE id_anggota = :id_anggota AND id_buku = :id_buku AND status IN (:menunggu, :siap)',
                    [
                        'id_anggota' => $idAnggota,
                        'id_buku' => $idBuku,
                        'menunggu' => 'menunggu',
                        'siap' => 'siap',
                    ]
                );
                if ($sudah > 0) {
                    return self::ditolak('Anda sudah memiliki reservasi untuk buku ini.');
                }

                $idReservasi = App::db()->insert(
                    'INSERT INTO reservasi (id_anggota, id_buku, status) VALUES (:id_anggota, :id_buku, :status)',
                    ['id_anggota' => $idAnggota, 'id_buku' => $idBuku, 'status' => 'menunggu']
                );
                Audit::catat('reservasi_dibuat', 'reservasi', $idReservasi, 'Buku ' . $buku['judul']);

                return ['success' => true, 'type' => 'success', 'message' => 'Berhasil. Buku dipesan. Anda akan diberi tahu saat tersedia.'];
            });
        } catch (\Throwable $e) {
            return self::ditolak('Reservasi gagal dibuat. Silakan coba lagi.');
        }
    }

    public static function batalkan(int $idReservasi, int $idAnggota): array
    {
        try {
            return App::db()->transaction(static function () use ($idReservasi, $idAnggota): array {
                $reservasi = App::db()->fetch(
                    'SELECT * FROM reservasi WHERE id_reservasi = :id AND id_anggota = :id_anggota FOR UPDATE',
                    ['id' => $idReservasi, 'id_anggota' => $idAnggota]
                );
                if ($reservasi === null) {
                    return self::ditolak('Data reservasi tidak ditemukan.');
                }
                if (!in_array($reservasi['status'], ['menunggu', 'siap'], true)) {
                    return self::ditolak('Reservasi ini tidak dapat dibatalkan.');
                }
                App::db()->query(
                    'UPDATE reservasi SET status = :status WHERE id_reservasi = :id',
                    ['status' => 'dibatalkan', 'id' => $idReservasi]
                );
                Audit::catat('reservasi_dibatalkan', 'reservasi', $idReservasi, 'Status menjadi dibatalkan');
                return ['success' => true, 'type' => 'success', 'message' => 'Berhasil. Reservasi dibatalkan.'];
            });
        } catch (\Throwable $e) {
            return self::ditolak('Reservasi gagal dibatalkan.');
        }
    }

    private static function ditolak(string $alasan): array
    {
        return ['success' => false, 'type' => 'danger', 'message' => 'Ditolak. ' . $alasan];
    }
}
