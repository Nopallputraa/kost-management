<?php

namespace App\Http\Controllers;

use App\Models\PropertySetting;
use Illuminate\Http\Request;

class PropertySettingController extends Controller
{
    public function edit()
    {
        $setting = PropertySetting::firstOrFail();
        return view('settings.property', compact('setting'));
    }

    public function update(Request $request)
    {
        // Bersihkan titik pemisah ribuan pada ketiga kolom nominal sebelum validasi
        $request->merge([
            'electricity_rate_per_kwh' => str_replace('.', '', (string) $request->input('electricity_rate_per_kwh')),
            'water_rate_per_m3' => str_replace('.', '', (string) $request->input('water_rate_per_m3')),
            'late_fee_per_day' => str_replace('.', '', (string) $request->input('late_fee_per_day')),
        ]);

        $validated = $request->validate([
            'property_name' => 'required|string|max:150',
            'property_address' => 'nullable|string',
            'electricity_rate_per_kwh' => 'required|numeric|min:0',
            'water_rate_per_m3' => 'required|numeric|min:0',
            'default_due_day' => 'required|integer|min:1|max:30',
            'late_fee_per_day' => 'required|numeric|min:0',
            'bank_account_info' => 'nullable|string',
        ]);

        $setting = PropertySetting::firstOrFail();
        $setting->update($validated);

        return back()->with('success', 'Pengaturan tarif dan properti kost berhasil disimpan.');
    }
}