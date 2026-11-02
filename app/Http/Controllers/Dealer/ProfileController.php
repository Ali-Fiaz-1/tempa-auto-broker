<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('dealer.profile', ['dealer' => auth()->user()->dealer]);
    }

    public function update(Request $request)
    {
        $dealer = auth()->user()->dealer;

        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'public_email' => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:60'],
            'zip' => ['nullable', 'string', 'max:20'],
            'license_no' => ['nullable', 'string', 'max:80'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($dealer->logo_path) {
                Storage::disk('public')->delete($dealer->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('dealers', 'public');
        }
        unset($data['logo']);

        $dealer->update($data);

        return back()->with('status', 'Profile saved.');
    }
}
