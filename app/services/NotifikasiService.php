<?php

namespace App\Services;

use App\Core\App;

final class NotifikasiService
{
    public static function terbaruBelumDibaca(int $idAnggota, int $limit = 5): array
    {
        return App::db()->fetchAll(
            'SELECT id_notifikasi, judul, pesan, dibuat_pada
             FROM notifikasi
             WHERE id_anggota = :id_anggota AND dibaca_pada IS NULL
             ORDER BY dibuat_pada DESC, id_notifikasi DESC
             LIMIT ' . max(1, $limit),
            ['id_anggota' => $idAnggota]
        );
    }

    public static function jumlahBelumDibaca(int $idAnggota): int
    {
        return (int) App::db()->fetchColumn(
            'SELECT COUNT(*) FROM notifikasi WHERE id_anggota = :id_anggota AND dibaca_pada IS NULL',
            ['id_anggota' => $idAnggota]
        );
    }

    public static function tandaiDibaca(int $idAnggota): void
    {
        App::db()->query(
            'UPDATE notifikasi SET dibaca_pada = NOW() WHERE id_anggota = :id_anggota AND dibaca_pada IS NULL',
            ['id_anggota' => $idAnggota]
        );
    }
}
