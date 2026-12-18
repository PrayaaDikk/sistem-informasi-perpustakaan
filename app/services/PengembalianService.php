<?php

namespace App\Services;

use App\Core\App;
use App\Core\Audit;

final class PengembalianService
{
    public static function sinkronStatusTerlambat(): void
    {
        App::db()->query(
            "UPDATE peminjaman SET status = 'terlambat' WHERE status = 'dipinjam' AND tanggal_jatuh_tempo < :hari_ini",
            ['hari_ini' => date('Y-m-d')]
        );
    }

    public static function cari(int $id): ?array
    {
        self::sinkronStatusTerlambat();
        return App::db()->fetch(
            'SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.tanggal_kembali,
                    p.status AS status_peminjaman, p.jumlah_perpanjang,
                    a.id_anggota, a.nama AS nama_anggota, a.nomor_anggota,
                    b.id_buku, b.judul, b.isbn, b.lokasi_rak,
                    d.jumlah,
                    pe.nama AS nama_petugas,
                    den.id_denda, den.jumlah_hari, den.nominal, den.status_bayar, den.tanggal_bayar
             FROM peminjaman p
             JOIN anggota a ON a.id_anggota = p.id_anggota
             JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             LEFT JOIN petugas pe ON pe.id_petugas = p.id_petugas
             LEFT JOIN denda den ON den.id_peminjaman = p.id_peminjaman
             WHERE p.id_peminjaman = :id
             LIMIT 1',
            ['id' => $id]
        );
    }

    public static function daftarAktif(): array
    {
        self::sinkronStatusTerlambat();
        $items = App::db()->fetchAll(
            'SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_jatuh_tempo,
                    a.nama AS nama_anggota, a.nomor_anggota,
                    b.judul, b.isbn, d.jumlah,
                    den.id_denda, den.nominal, den.status_bayar
             FROM peminjaman p
             JOIN anggota a ON a.id_anggota = p.id_anggota
             JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
             JOIN buku b ON b.id_buku = d.id_buku
             LEFT JOIN denda den ON den.id_peminjaman = p.id_peminjaman
             WHERE p.status IN (:dipinjam, :terlambat)
             ORDER BY p.tanggal_jatuh_tempo ASC, p.id_peminjaman DESC',
            ['dipinjam' => 'dipinjam', 'terlambat' => 'terlambat']
        );
        foreach ($items as &$item) {
            $item['hari_terlambat'] = self::keterlambatan($item);
        }
        unset($item);
        return $items;
    }

    public static function keterlambatan(array $peminjaman): int
    {
        return DendaService::hitungKeterlambatan($peminjaman['tanggal_jatuh_tempo'], date('Y-m-d'));
    }

    public static function pastikanDenda(int $idPeminjaman, int $hari): ?array
    {
        if ($hari <= 0) {
            return null;
        }

        $aturan = AturanService::ambil();
        $nominal = DendaService::hitungNominal($hari, $aturan['tarif_denda_per_hari']);
        $denda = App::db()->fetch(
            'SELECT * FROM denda WHERE id_peminjaman = :id',
            ['id' => $idPeminjaman]
        );

        if ($denda === null) {
            $idDenda = App::db()->insert(
                'INSERT INTO denda (id_peminjaman, jumlah_hari, nominal, status_bayar)
                 VALUES (:id_peminjaman, :jumlah_hari, :nominal, :status)',
                [
                    'id_peminjaman' => $idPeminjaman,
                    'jumlah_hari' => $hari,
                    'nominal' => $nominal,
                    'status' => 'belum lunas',
                ]
            );
            Audit::catat('denda_dibuat', 'denda', $idDenda, $hari . ' hari × ' . rupiah($aturan['tarif_denda_per_hari']));
            return self::cariDenda($idDenda);
        }

        if ($denda['status_bayar'] === 'belum lunas') {
            App::db()->query(
                'UPDATE denda SET jumlah_hari = :jumlah_hari, nominal = :nominal WHERE id_denda = :id',
                ['jumlah_hari' => $hari, 'nominal' => $nominal, 'id' => (int) $denda['id_denda']]
            );
        }

        return self::cariDenda((int) $denda['id_denda']);
    }

    public static function bayar(int $idDenda): array
    {
        try {
            return App::db()->transaction(static function () use ($idDenda): array {
                $denda = self::cariDenda($idDenda);
                if ($denda === null) {
                    return ['success' => false, 'message' => 'Data tidak valid.'];
                }
                if ($denda['status_bayar'] === 'lunas') {
                    return ['success' => true, 'message' => 'Info. Denda sudah lunas.'];
                }
                App::db()->query(
                    'UPDATE denda SET status_bayar = :status, tanggal_bayar = :tanggal_bayar WHERE id_denda = :id',
                    ['status' => 'lunas', 'tanggal_bayar' => date('Y-m-d'), 'id' => $idDenda]
                );
                Audit::catat('denda_dibayar', 'denda', $idDenda, 'Nominal ' . rupiah($denda['nominal']));
                return ['success' => true, 'message' => 'Berhasil. Pembayaran denda dicatat.'];
            });
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Ditolak. Pembayaran gagal dicatat.'];
        }
    }

    public static function selesaikan(int $idPeminjaman, int $idPetugas): array
    {
        try {
            return App::db()->transaction(static function () use ($idPeminjaman, $idPetugas): array {
                $peminjaman = App::db()->fetch(
                    'SELECT p.*, d.id_buku, d.jumlah
                     FROM peminjaman p
                     JOIN detail_peminjaman d ON d.id_peminjaman = p.id_peminjaman
                     WHERE p.id_peminjaman = :id FOR UPDATE',
                    ['id' => $idPeminjaman]
                );
                if ($peminjaman === null || !in_array($peminjaman['status'], ['dipinjam', 'terlambat'], true)) {
                    return ['success' => false, 'message' => 'Data tidak valid.'];
                }

                $tanggalKembali = date('Y-m-d');
                $hari = DendaService::hitungKeterlambatan($peminjaman['tanggal_jatuh_tempo'], $tanggalKembali);
                self::pastikanDenda($idPeminjaman, $hari);

                $belumLunas = (int) App::db()->fetchColumn(
                    'SELECT COUNT(*) FROM denda WHERE id_peminjaman = :id AND status_bayar = :status',
                    ['id' => $idPeminjaman, 'status' => 'belum lunas']
                );
                if ($belumLunas > 0) {
                    return ['success' => false, 'message' => 'Ditolak. Denda belum dibayar.'];
                }

                App::db()->query(
                    'UPDATE buku SET stok = stok + :jumlah WHERE id_buku = :id',
                    ['jumlah' => (int) $peminjaman['jumlah'], 'id' => (int) $peminjaman['id_buku']]
                );
                $statusAkhir = $hari > 0 ? 'terlambat' : 'dikembalikan';
                App::db()->query(
                    'UPDATE peminjaman
                     SET tanggal_kembali = :tanggal_kembali, status = :status, id_petugas = :id_petugas
                     WHERE id_peminjaman = :id',
                    [
                        'tanggal_kembali' => $tanggalKembali,
                        'status' => $statusAkhir,
                        'id_petugas' => $idPetugas,
                        'id' => $idPeminjaman,
                    ]
                );

                $reservasi = App::db()->fetch(
                    'SELECT r.id_reservasi, r.id_anggota, b.judul
                     FROM reservasi r
                     JOIN buku b ON b.id_buku = r.id_buku
                     WHERE r.id_buku = :id_buku AND r.status = :status
                     ORDER BY r.tanggal_reservasi, r.id_reservasi
                     LIMIT 1
                     FOR UPDATE',
                    ['id_buku' => (int) $peminjaman['id_buku'], 'status' => 'menunggu']
                );
                if ($reservasi !== null) {
                    App::db()->query(
                        'UPDATE reservasi SET status = :status WHERE id_reservasi = :id',
                        ['status' => 'siap', 'id' => (int) $reservasi['id_reservasi']]
                    );
                    $pesan = 'Buku "' . $reservasi['judul'] . '" yang Anda reservasi sudah siap diambil.';
                    App::db()->query(
                        'INSERT INTO notifikasi (id_anggota, judul, pesan) VALUES (:id_anggota, :judul, :pesan)',
                        [
                            'id_anggota' => (int) $reservasi['id_anggota'],
                            'judul' => 'Reservasi siap diambil',
                            'pesan' => $pesan,
                        ]
                    );
                    Audit::catat('notifikasi_reservasi', 'reservasi', (int) $reservasi['id_reservasi'], $pesan);
                }

                Audit::catat('pengembalian_selesai', 'peminjaman', $idPeminjaman, 'Stok buku ditambah ' . (int) $peminjaman['jumlah']);

                return [
                    'success' => true,
                    'message' => 'Berhasil. Pengembalian diproses.',
                    'notifikasi' => $reservasi !== null,
                ];
            });
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => 'Ditolak. Pengembalian gagal diproses.'];
        }
    }

    public static function bukti(int $id): ?array
    {
        $data = self::cari($id);
        if ($data === null) {
            return null;
        }
        $data['hari_terlambat'] = ($data['tanggal_kembali'] !== null && $data['tanggal_jatuh_tempo'] !== null)
            ? DendaService::hitungKeterlambatan($data['tanggal_jatuh_tempo'], $data['tanggal_kembali'])
            : DendaService::hitungKeterlambatan($data['tanggal_jatuh_tempo'], date('Y-m-d'));
        $data['nama_perpustakaan'] = App::config('name', 'Perpustakaan');
        return $data;
    }

    private static function cariDenda(int $id): ?array
    {
        return App::db()->fetch('SELECT * FROM denda WHERE id_denda = :id', ['id' => $id]);
    }
}
