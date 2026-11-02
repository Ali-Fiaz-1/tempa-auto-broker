<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dealer;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $inquiries = Inquiry::with(['vehicle', 'dealer'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->assignment === 'unassigned', fn ($q) => $q->whereNull('dealer_id'))
            ->when($request->assignment === 'assigned', fn ($q) => $q->whereNotNull('dealer_id'))
            ->when($request->q, fn ($q, $t) => $q->where(fn ($s) => $s
                ->where('full_name', 'like', "%{$t}%")
                ->orWhere('email', 'like', "%{$t}%")
                ->orWhere('reference', 'like', "%{$t}%")))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', [
            'inquiry' => $inquiry->load(['vehicle.images', 'dealer', 'messages.author', 'reviewer']),
            'dealers' => Dealer::where('status', 'approved')->orderBy('business_name')->get(),
        ]);
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $data = $request->validate([
            'status' => ['nullable', 'in:new,enriched,in_review,contacted,negotiating,won,lost'],
            'dealer_id' => ['nullable', 'exists:dealers,id'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->fill(array_filter($data, fn ($v) => $v !== null));
        if ($request->has('dealer_id')) {
            $inquiry->dealer_id = $data['dealer_id'] ?: null;
        }
        $inquiry->save();

        return back()->with('status', 'Inquiry updated.');
    }

    public function reply(Request $request, Inquiry $inquiry)
    {
        $body = $request->validate(['body' => ['required', 'string', 'max:3000']])['body'];

        $inquiry->messages()->create([
            'sender' => 'admin',
            'author_user_id' => auth()->id(),
            'body' => $body,
        ]);

        return back()->with('status', 'Note added to the thread.');
    }
}
