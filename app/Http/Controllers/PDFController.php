<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Supplier;

class PDFController extends Controller
{
    public function showForm()
    {
        return view('pdf.import'); // form upload PDF
    }

    public function import(Request $request)
{
    $request->validate([
        'pdf_file' => 'required|mimes:pdf|max:2048',
    ]);

    $parser = new Parser();
    $pdf = $parser->parseFile($request->file('pdf_file')->getPathname());

    $lines = array_values(array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", $pdf->getText()))));

    $imported = 0;

    for ($i = 0; $i < count($lines); $i++) {
        if (!is_numeric($lines[$i])) {
            continue; // Skip kalau bukan nomor urut
        }

        $nama = $lines[$i+1] ?? null;
        $sku = trim(($lines[$i+2] ?? '') . ($lines[$i+3] ?? ''));
        $kategori = trim(($lines[$i+4] ?? '') . ' ' . ($lines[$i+5] ?? ''));
        $supplier = $lines[$i+6] ?? null;
        $realstok = (int)($lines[$i+7] ?? 0);
        $stok = (int)($lines[$i+8] ?? 0);

        // Parsing harga beli dengan pembersihan string dan floatval
        $harga_beli_raw = $lines[$i+9] ?? '0';
        $harga_beli_clean = preg_replace('/[^0-9\.]/', '', $harga_beli_raw);
        $harga_beli = floatval($harga_beli_clean);

        // Parsing harga jual dengan pembersihan string dan floatval
        $harga_jual_raw = $lines[$i+10] ?? '0';
        $harga_jual_clean = preg_replace('/[^0-9\.]/', '', $harga_jual_raw);
        $harga_jual = floatval($harga_jual_clean);

        Produk::create([
            'nama' => $nama,
            'sku' => $sku,
            'kategori_id' => $this->findOrCreateKategori($kategori),
            'supplier_id' => $this->findOrCreateSupplier($supplier),
            'deskripsi' => null,
            'harga_beli' => $harga_beli,
            'harga_jual' => $harga_jual,
            'stok' => $stok,
            'realstok' => $realstok,
        ]);

        $imported++;
    }

    return back()->with('success', "Produk berhasil diimport: {$imported} data.");


    }

    private function findOrCreateKategori($namaKategori)
    {
        $kategori = Kategori::firstOrCreate(['nama' => $namaKategori]);
        return $kategori->id;
    }

    private function findOrCreateSupplier($namaSupplier)
    {
        $supplier = Supplier::where('nama', $namaSupplier)->first();
        if ($supplier) {
            return $supplier->id;
        }

        $slug = strtolower(preg_replace('/[^a-z0-9]/', '', str_replace(' ', '', $namaSupplier)));
        $email = $slug . '@example.com';

        $supplier = Supplier::create([
            'nama'    => $namaSupplier,
            'email'   => $email,
            'telepon' => '-',
            'alamat'  => '-',
        ]);

        return $supplier->id;
    }
}
