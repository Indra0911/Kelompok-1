<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;

class StokController extends Controller
{
    public function index()
    {
        $produks = Produk::all();
        return view('staff.cekstok.cek-stok', compact('produks'))->with('keyword', '');
    }

    public function cari(Request $request)
    {
        $keyword = $request->keyword;
        $produks = Produk::where('nama', 'like', "%$keyword%")->get();

        return view('staff.cekstok.cek-stok', compact('produks', 'keyword'));
    }
}
