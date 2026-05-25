<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSeting;

class SiteSettingsController extends Controller
{
    public function index(){
        $site_settings = SiteSeting::first();

        return view('admin.sitesettings.index', compact('site_settings'));
    }



    public function store(Request $request)
    {
        // ✅ Validation
        $request->validate([
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // dd($request->all());exit;

        // ✅ Get existing record or create new
        $setting = SiteSeting::first(); // single row assumption

        // ✅ Handle image upload
        if ($request->hasFile('image')) {

            // delete old image (optional but recommended)
            if ($setting && $setting->site_logo && file_exists(public_path($setting->site_logo))) {
                unlink(public_path($setting->site_logo));
            }

            $file = $request->file('image');
            $filename = 'site_logo.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);

            $logoPath = 'uploads/settings/' . $filename;
        } else {
            $logoPath = $setting->site_logo ?? null;
        }

        // dd($request->all());exit;

        // ✅ Create or Update
        $data = [
            // 'email' => $request->email,
            // 'address' => $request->address,
            'site_logo' => $logoPath,
            'marquee_text' => $request->marquee_text,
            'show_marqueee' => $request->show_marqueee == '1' ? 1 : 0, 
        ];

        if ($setting) {
            $setting->update($data);
        } else {
            SiteSeting::create($data);
        }

        return back()->with('success', 'Settings saved successfully');
    }
}
