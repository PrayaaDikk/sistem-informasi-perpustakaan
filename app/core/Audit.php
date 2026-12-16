<?php

namespace App\Core;

final class Audit
{
    public static function catat(string $aksi, string $entitas, ?int $entitasId = null, string $keterangan = ''): void
    {
        App::db()->query(
            'INSERT INTO audit_log (id_user, aksi, entitas, entitas_id, keterangan, dibuat_pada)
             VALUES (:id_user, :aksi, :entitas, :entitas_id, :keterangan, NOW())',
            [
                'id_user' => Auth::id(),
                'aksi' => $aksi,
                'entitas' => $entitas,
                'entitas_id' => $entitasId,
                'keterangan' => $keterangan,
            ]
        );
    }
}
