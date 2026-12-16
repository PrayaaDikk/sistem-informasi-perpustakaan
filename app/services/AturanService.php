<?php

namespace App\Services;

use App\Core\App;

final class AturanService
{
    public static function ambil(bool $kunci = false): array
    {
        $sql = 'SELECT id_aturan, maks_buku, lama_pinjam_hari, maks_perpanjang, tarif_denda_per_hari
                FROM aturan ORDER BY id_aturan LIMIT 1' . ($kunci ? ' FOR UPDATE' : '');
        $aturan = App::db()->fetch($sql);
        if ($aturan === null) {
            throw new \RuntimeException('Aturan perpustakaan belum tersedia.');
        }
        return $aturan;
    }

    public static function simpan(array $data): void
    {
        $aturan = self::ambil();
        App::db()->query(
            'UPDATE aturan
             SET maks_buku = :maks_buku,
                 lama_pinjam_hari = :lama_pinjam_hari,
                 maks_perpanjang = :maks_perpanjang,
                 tarif_denda_per_hari = :tarif
             WHERE id_aturan = :id_aturan',
            [
                'maks_buku' => (int) $data['maks_buku'],
                'lama_pinjam_hari' => (int) $data['lama_pinjam_hari'],
                'maks_perpanjang' => (int) $data['maks_perpanjang'],
                'tarif' => (float) $data['tarif_denda_per_hari'],
                'id_aturan' => (int) $aturan['id_aturan'],
            ]
        );
    }
}
