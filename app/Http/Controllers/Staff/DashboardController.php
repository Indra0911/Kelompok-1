<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\JadwalStaff;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Menampilkan dashboard staff beserta jadwalnya
    public function index()
    {
        $staffId = Auth::id();
        $pendingCount = Transaksi::where('status', 'pending')->count();
        $jadwals = JadwalStaff::where('staff_id', $staffId)
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('staff.dashboard', compact('jadwals', 'pendingCount'));
    }

    // Update laporan jadwal langsung dari dashboard
    public function updateLaporan(Request $request, JadwalStaff $jadwal)
    {
        // Pastikan hanya pemilik jadwal yang bisa mengubah
        if ($jadwal->staff_id != Auth::id()) {
            return redirect()->back()->with('error', 'Tidak boleh mengubah jadwal orang lain.');
        }

        // Cegah edit jika status sudah Accepted
        if ($jadwal->status === 'Accepted') {
            return redirect()->back()->with('error', 'Laporan tidak dapat diubah setelah disetujui.');
        }

        // Validasi input
        $request->validate([
            'laporan' => 'nullable|string|max:2000',
        ]);

        // Simpan laporan
        $jadwal->laporan = $request->laporan;
        $jadwal->save();

        return redirect()->back()->with('success', 'Laporan berhasil diperbarui.');
    }
}
