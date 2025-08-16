<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;

class AktivitasController extends Controller
{
    public function index()
    {
        $logs = LogAktivitas::with('user')->latest()->get();
        return view('admin.aktivitas.index', compact('logs'));
    }
}

