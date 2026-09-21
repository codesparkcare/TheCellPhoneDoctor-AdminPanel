<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingsController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::first();
        return view('admin.site-settings.index', compact('settings'));
    }

    public function edit()
    {
        $settings = SiteSetting::first();

        return view('admin.site-settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        // Handle AJAX cron status update
        if ($request->expectsJson() && $request->has('status')) {
            $setting = SiteSetting::find(1);
            if (!$setting) {
                return response()->json(['message' => 'Setting not found'], 404);
            }
            $setting->cron = $request->status;
            $setting->save();
            return response()->json(['message' => 'Setting updated successfully!']);
        }

        // Handle Form Submission
        $request->validate([
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'contact_email' => 'nullable|email',
            'contact_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'footer_text' => 'nullable|string',
            'delivery_charge' => 'nullable|numeric|min:0',
            'gst' => 'nullable|numeric|min:0|max:100',
        ]);

        $settings = SiteSetting::first();
        if (!$settings) {
            $settings = new SiteSetting();
        }

        $settings->update([
            'site_name' => $request->site_name,
            'tagline' => $request->tagline,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
            'address' => $request->address,
            'footer_text' => $request->footer_text,
            'delivery_charge' => $request->delivery_charge,
            'gst' => $request->gst,
        ]);

        return redirect()->back()->with('success', 'Site settings updated successfully!');
    }
}
