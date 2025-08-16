<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => [
                'app_name'      => Setting::get('app_name', 'Stockify'),
                'company_name'  => Setting::get('company_name', 'DevTrinity'),
                'contact_email' => Setting::get('contact_email', 'devtrinity@gmail.com'),
                'app_logo'      => Setting::get('app_logo', 'default-logo.png'),
            ]
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name'      => 'required|string|max:255',
            'company_name'  => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'app_logo'      => 'nullable|image|mimes:png,jpg,jpeg|max:2048', // max 2MB
        ]);

        // Simpan text settings
        Setting::set('app_name', $request->app_name);
        Setting::set('company_name', $request->company_name);
        Setting::set('contact_email', $request->contact_email);

        // Upload logo
        if ($request->hasFile('app_logo')) {
            // Hapus logo lama
            $oldLogo = Setting::get('app_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            // Simpan logo baru ke storage/app/public/logos
            $path = $request->file('app_logo')->store('logos', 'public');
            Setting::set('app_logo', $path);
        }

        // Clear cache supaya perubahan langsung terlihat
        cache()->forget('app_logo');
        cache()->forget('app_name');

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
