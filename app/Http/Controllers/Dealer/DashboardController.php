<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $dealer = auth()->user()->dealer;

        $vehicles = Vehicle::where('dealer_id', $dealer->id);
        $inquiries = Inquiry::where('dealer_id', $dealer->id);

        $stats = [
            'vehicles_total' => (clone $vehicles)->count(),
            'vehicles_published' => (clone $vehicles)->where('status', 'published')->count(),
            'vehicles_draft' => (clone $vehicles)->whereIn('status', ['draft', 'pending'])->count(),
            'inquiries_new' => (clone $inquiries)->whereIn('status', ['new', 'enriched'])->count(),
            'inquiries_open' => (clone $inquiries)->whereNotIn('status', ['won', 'lost'])->count(),
        ];

        $recentInquiries = (clone $inquiries)->with('vehicle')->latest()->limit(6)->get();
        $recentVehicles = (clone $vehicles)->with('images')->latest()->limit(6)->get();

        return view('dealer.dashboard', compact('dealer', 'stats', 'recentInquiries', 'recentVehicles'));
    }

    public function pending()
    {
        $dealer = auth()->user()->dealer;

        if ($dealer->isApproved()) {
            return redirect()->route('dealer.dashboard');
        }

        return view('dealer.pending', compact('dealer'));
    }
}
