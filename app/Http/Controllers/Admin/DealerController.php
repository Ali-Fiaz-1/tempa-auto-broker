<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use Illuminate\Http\Request;

class DealerController extends Controller
{
    public function index(Request $request)
    {
        $dealers = Dealer::with('user')
            ->withCount(['vehicles', 'inquiries'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.dealers.index', compact('dealers'));
    }

    public function show(Dealer $dealer)
    {
        $dealer->load('user')->loadCount(['vehicles', 'inquiries']);
        $vehicles = $dealer->vehicles()->with('images')->latest()->limit(12)->get();

        return view('admin.dealers.show', compact('dealer', 'vehicles'));
    }

    public function updateStatus(Request $request, Dealer $dealer)
    {
        $status = $request->validate(['status' => 'required|in:pending,approved,suspended'])['status'];

        $dealer->update([
            'status' => $status,
            'approved_at' => $status === 'approved' ? ($dealer->approved_at ?? now()) : $dealer->approved_at,
        ]);

        return back()->with('status', "Dealer {$dealer->business_name} is now {$status}.");
    }
}
