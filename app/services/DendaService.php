<?php

namespace App\Services;

final class DendaService
{
    public static function hitungKeterlambatan(string $jatuhTempo, ?string $tanggalKembali = null): int
    {
        $tanggal = $tanggalKembali ?? date('Y-m-d');
        $tempo = new \DateTimeImmutable($jatuhTempo . ' 00:00:00');
        $aktual = new \DateTimeImmutable($tanggal . ' 00:00:00');
        if ($aktual <= $tempo) {
            return 0;
        }
        return $tempo->diff($aktual)->days;
    }

    public static function hitungNominal(int $jumlahHari, mixed $tarifPerHari): float
    {
        return round(max(0, $jumlahHari) * (float) $tarifPerHari, 2);
    }
}
