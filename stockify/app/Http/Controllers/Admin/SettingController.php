<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'app_name' => 'required|string|max:255',
            'tagline'  => 'nullable|string|max:255',
            'logo'     => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'favicon'  => 'nullable|image|mimes:png,ico|max:1024',
            'theme'    => 'required|in:light,dark',
            'company_email'   => 'nullable|email',
            'company_phone'   => 'nullable|string|max:20',
            'company_address' => 'nullable|string|max:255',
        ]);

        $setting = Setting::first() ?? new Setting();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }
        if ($request->hasFile('favicon')) {
            $data['favicon'] = $request->file('favicon')->store('settings', 'public');
        }

        $setting->fill($data)->save();

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
