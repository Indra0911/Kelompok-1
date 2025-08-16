<?php

namespace App\Services;

use App\Repositories\LaporanRepository;

class LaporanService
{
    protected $laporanRepository;

    public function __construct(LaporanRepository $laporanRepository)
    {
        $this->laporanRepository = $laporanRepository;
    }

    public function getLaporanStok($mulai, $selesai, $kategoriId)
    {
        return $this->laporanRepository->laporanStok($mulai, $selesai, $kategoriId);
    }

    public function getLaporanTransaksi($mulai, $selesai, $jenis)
    {
        return $this->laporanRepository->laporanTransaksi($mulai, $selesai, $jenis);
    }
}
