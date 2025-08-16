<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukExportController extends Controller
{
    // Export semua produk
    public function exportPDF()
    {
        $produk = Produk::with(['kategori', 'supplier'])->get();

        $pdf = Pdf::loadView('admin.produk.export_pdf', compact('produk'));
        return $pdf->download('data-produk.pdf');
    }

    // Export stok barang (dengan status)
    public function exportStokPDF()
    {
        $produk = Produk::with(['kategori', 'supplier'])->get();

        $pdf = Pdf::loadView('admin.laporan.exportstok', compact('produk'))
                ->setPaper('A4', 'landscape');
        return $pdf->download('laporan-stok-barang.pdf');
    }

    // Export transaksi
    public function exportTransaksiPDF()
    {
        $transaksi = Transaksi::with('produk')->orderByDesc('tanggal_transaksi')->get();

        $pdf = Pdf::loadView('admin.laporan.exporttransaksi', compact('transaksi'))
                ->setPaper('A4', 'landscape');
        return $pdf->download('laporan-transaksi-barang.pdf');
    }
}
