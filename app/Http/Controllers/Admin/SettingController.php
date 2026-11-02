<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const KEYS = [
        'business_name', 'business_phone', 'business_email', 'business_email_alt',
        'business_address', 'business_hours', 'business_years', 'facebook_url',
        'instagram_url', 'hero_headline', 'hero_subline',
    ];

    public function edit()
    {
        return view('admin.settings', ['settings' => Setting::map()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(
            collect(self::KEYS)->mapWithKeys(fn ($k) => [$k => ['nullable', 'string', 'max:500']])->all()
        );

        foreach ($data as $key => $value) {
            Setting::put($key, $value, 'business');
        }

        return back()->with('status', 'Settings saved.');
    }
}
