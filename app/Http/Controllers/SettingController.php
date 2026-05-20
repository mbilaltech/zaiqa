<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'restaurant_name' => Setting::get('restaurant_name'),
            'address' => Setting::get('address'),
            'phone' => Setting::get('phone'),
            'tax_percentage' => Setting::get('tax_percentage'),
            'receipt_footer' => Setting::get('receipt_footer'),
            'currency_symbol' => Setting::get('currency_symbol'),
        ];
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value);
        }
        return back()->with('success', 'Settings updated successfully!');
    }
}
