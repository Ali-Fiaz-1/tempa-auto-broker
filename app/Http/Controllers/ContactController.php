<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
            'company_website' => ['nullable', 'size:0'], // honeypot
        ]);

        unset($validated['company_website']);
        $validated['ip'] = $request->ip();

        ContactMessage::create($validated);

        return back()->with('status', "Thanks. We've got your message and will be in touch shortly.");
    }
}
