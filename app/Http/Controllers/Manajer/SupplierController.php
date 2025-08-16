<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Helpers\LogAktivitasHelper; // ✅ Gunakan helper yang benar

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $supplier = $query->orderBy('nama')->paginate(10);

        // ✅ Log aktivitas melihat daftar supplier
        LogAktivitasHelper::log('Manajer melihat daftar supplier');

        return view('manajer.supplier.index', compact('supplier'));
    }
}
