<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Audit;
use App\Core\Controller;
use App\Core\Validation;
use App\Services\AturanService;

final class AturanController extends Controller
{
    public function edit(): void
    {
        $this->view('aturan.form', [
            'title' => 'Aturan Perpustakaan',
            'aturan' => AturanService::ambil(),
            'errors' => [],
        ]);
    }

    public function update(): void
    {
        $data = [
            'maks_buku' => $this->input('maks_buku', ''),
            'lama_pinjam_hari' => $this->input('lama_pinjam_hari', ''),
            'maks_perpanjang' => $this->input('maks_perpanjang', ''),
            'tarif_denda_per_hari' => $this->input('tarif_denda_per_hari', ''),
        ];
        $errors = [];

        if (!Validation::positiveInt($data['maks_buku'])) {
            $errors['maks_buku'] = 'Galat: maksimal buku harus lebih dari 0.';
        }
        if (!Validation::positiveInt($data['lama_pinjam_hari'])) {
            $errors['lama_pinjam_hari'] = 'Galat: lama pinjam harus lebih dari 0.';
        }
        if (!Validation::int($data['maks_perpanjang']) || (int) $data['maks_perpanjang'] < 0) {
            $errors['maks_perpanjang'] = 'Galat: maksimal perpanjangan tidak valid.';
        }
        if (!Validation::decimal($data['tarif_denda_per_hari'])) {
            $errors['tarif_denda_per_hari'] = 'Galat: tarif denda tidak valid.';
        }

        if ($errors !== []) {
            $this->view('aturan.form', [
                'title' => 'Aturan Perpustakaan',
                'aturan' => array_merge(AturanService::ambil(), $data),
                'errors' => $errors,
            ]);
            return;
        }

        AturanService::simpan($data);
        Audit::catat('aturan_diubah', 'aturan', 1, 'Aturan perpustakaan diperbarui');
        $this->flash('success', 'Berhasil. Aturan perpustakaan disimpan.');
        $this->redirect('/aturan');
    }
}
