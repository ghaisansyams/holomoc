<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Contact details shown in the site footer and on the Contact page. */
class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::where('status', 1)->latest()->first() ?? Setting::create(['status' => 1]);

        return view('admin.setting', compact('setting'));
    }

    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);

        $data = $request->validate([
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:50',
            'address' => 'required|string|max:500',
        ]);

        $setting->update($data);
        Cache::forget('app_setting');

        return redirect()->route('admin.setting.index')->with('saved', 'Contact details saved.');
    }
}
