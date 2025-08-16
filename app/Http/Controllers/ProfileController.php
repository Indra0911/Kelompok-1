<?php

namespace App\Http\Controllers;

use App\Helpers\LogAktivitasHelper;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        /** @var User $user */
        $user = Auth::user();
        $user->name = $request->name;

        // Upload dan simpan foto profil
        if ($request->hasFile('profile_photo')) {
            // Hapus foto lama jika ada
            if ($user->profile_photo && Storage::disk('public')->exists('profile/' . $user->profile_photo)) {
                Storage::disk('public')->delete('profile/' . $user->profile_photo);
            }

            // Simpan foto baru
            $filename = uniqid() . '.' . $request->profile_photo->extension();
            $request->profile_photo->storeAs('profile', $filename, 'public');
            $user->profile_photo = $filename;
        }

        // Jika ada password baru
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        LogAktivitasHelper::log('| Mengubah Foto Profil: ' . $user->profile_photo .
            'Nama: ' . $user->name .
            'Password: ' . $user->password
    );

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
