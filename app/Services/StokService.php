<?php

namespace App\Services;

use App\Repositories\StokRepository;
use App\Helpers\LogAktivitasHelper;

class StokService
{
    protected $stokRepository;

    public function __construct(StokRepository $stokRepository)
    {
        $this->stokRepository = $stokRepository;
    }

    public function getRiwayatTransaksi($limit = 50)
    {
        return $this->stokRepository->getRiwayatTransaksi($limit);
    }

    public function getProdukList()
    {
        return $this->stokRepository->getAllProduk();
    }

    public function stokOpname($produkId, $stokBaru)
    {
        $produk = $this->stokRepository->updateStokOpname($produkId, $stokBaru);
        LogAktivitasHelper::log("Stock opname produk: {$produk->nama} → {$stokBaru}");
        return $produk;
    }

    public function aturStokMinimum($produkId, $minStok)
    {
        $produk = $this->stokRepository->updateStokMinimum($produkId, $minStok);
        LogAktivitasHelper::log("Atur stok minimum produk: {$produk->nama} → {$minStok}");
        return $produk;
    }
}
