<?php

namespace App\Services;

use App\Core\App;
use App\Core\Audit;

final class PerpanjanganService
{
    public static function perpanjang(int $idPeminjaman, int $idAnggota): array
    {
        try {
            return App::db()->transaction(static function () use ($idPeminjaman, $idAnggota): array {
                $aturan = AturanService::ambil(true);
                $peminjaman = App::db()->fetch(
                    'SELECT * FROM peminjaman WHERE id_peminjaman = :id AND id_anggota = :id_anggota FOR UPDATE',
                    ['id' => $idPeminjaman, 'id_anggota' => $idAnggota]
                );

                if ($peminjaman === null) {
                    return self::ditolak('Data peminjaman tidak ditemukan.');
                }
                if (!in_array($peminjaman['status'], ['dipinjam', 'terlambat'], true)) {
                    return self::ditolak('Peminjaman tidak aktif.');
                }
                if ((int) $peminjaman['jumlah_perpanjang'] >= (int) $aturan['maks_perpanjang']) {
                    return self::ditolak('Batas perpanjangan sudah tercapai.');
                }
                if ($peminjaman['tanggal_jatuh_tempo'] < date('Y-m-d')) {
                    return self::ditolak('Peminjaman sudah terlambat.');
                }

                $denda = (int) App::db()->fetchColumn(
                    'SELECT COUNT(*) FROM denda WHERE id_peminjaman = :id AND status_bayar = :status',
                    ['id' => $idPeminjaman, 'status' => 'belum lunas']
                );
                if ($denda > 0) {
                    return self::ditolak('Selesaikan denda terlebih dahulu.');
                }

                $reservasi = (int) App::db()->fetchColumn(
                    'SELECT COUNT(*)
                     FROM reservasi r
                     JOIN detail_peminjaman d ON d.id_buku = r.id_buku
                     WHERE d.id_peminjaman = :id AND r.status = :status',
                    ['id' => $idPeminjaman, 'status' => 'menunggu']
                );
                if ($reservasi > 0) {
                    return self::ditolak('Buku sedang menunggu reservasi.');
                }

                $jatuhTempoBaru = date('Y-m-d', strtotime($peminjaman['tanggal_jatuh_tempo'] . ' +' . (int) $aturan['lama_pinjam_hari'] . ' days'));
                App::db()->query(
                    'UPDATE peminjaman
                     SET jumlah_perpanjang = jumlah_perpanjang + 1, tanggal_jatuh_tempo = :tanggal
                     WHERE id_peminjaman = :id',
                    ['tanggal' => $jatuhTempoBaru, 'id' => $idPeminjaman]
                );

                Audit::catat('peminjaman_diperpanjang', 'peminjaman', $idPeminjaman, 'Jatuh tempo baru ' . $jatuhTempoBaru);

                return [
                    'success' => true,
                    'message' => 'Berhasil. Peminjaman diperpanjang. Jatuh tempo: ' . tanggal_indonesia($jatuhTempoBaru) . '.',
                    'tanggal_jatuh_tempo' => $jatuhTempoBaru,
                ];
            });
        } catch (\Throwable $e) {
            return self::ditolak('Perpanjangan gagal diproses. Silakan coba lagi.');
        }
    }

    private static function ditolak(string $alasan): array
    {
        return ['success' => false, 'message' => 'Ditolak. ' . $alasan];
    }
}
