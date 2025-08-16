<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\JadwalStaff;
use App\Models\User;
use Illuminate\Http\Request;

class JadwalController extends Controller
{


    // Tampilkan semua jadwal staff
public function index()
{
    $jadwals = JadwalStaff::with('staff')->latest()->get();
    return view('manajer.jadwal.index', compact('jadwals'));
}

// Ubah status jadwal
public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:Accepted,In Review',
    ]);

    $jadwal = JadwalStaff::findOrFail($id);
    $jadwal->status = $request->status;
    $jadwal->save();

    return back()->with('success', 'Status jadwal berhasil diperbarui.');
}

    // Tampilkan form create jadwal
    public function create()
    {
        // Ambil semua user dengan role staff
        $staffs = User::where('role', 'staff')->get();

        return view('manajer.jadwal.create', compact('staffs'));
    }

    // Simpan jadwal baru
    public function store(Request $request)
    {
        $request->validate([
            'staff_id'   => 'required|exists:users,id',
            'kegiatan'   => 'required|string|max:255',
            'tanggal'    => 'required|date',
            'jam_mulai'  => 'required|date_format:H:i',
            'jam_selesai'=> 'required|date_format:H:i|after:jam_mulai',
            'keterangan' => 'nullable|string|max:500',
        ]);

        JadwalStaff::create([
            'staff_id'   => $request->staff_id,
            'kegiatan'   => $request->kegiatan,
            'tanggal'    => $request->tanggal,
            'jam_mulai'  => $request->jam_mulai,
            'jam_selesai'=> $request->jam_selesai,
            'status'     => 'In Review', // default
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('manajer.dashboard')->with('success', 'Jadwal staff berhasil dibuat.');
    }
}
