<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Dealer;
use App\Models\Inquiry;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'vehicles' => Vehicle::count(),
            'vehicles_published' => Vehicle::where('status', 'published')->count(),
            'vehicles_pending' => Vehicle::where('status', 'pending')->count(),
            'dealers' => Dealer::count(),
            'dealers_pending' => Dealer::where('status', 'pending')->count(),
            'inquiries' => Inquiry::count(),
            'inquiries_new' => Inquiry::whereIn('status', ['new', 'enriched'])->count(),
            'unassigned' => Inquiry::whereNull('dealer_id')->whereNotIn('status', ['won', 'lost'])->count(),
            'messages_new' => ContactMessage::where('status', 'new')->count(),
        ];

        $recentInquiries = Inquiry::with(['vehicle', 'dealer'])->latest()->limit(8)->get();
        $pendingDealers = Dealer::with('user')->where('status', 'pending')->latest()->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'pendingDealers'));
    }
}
