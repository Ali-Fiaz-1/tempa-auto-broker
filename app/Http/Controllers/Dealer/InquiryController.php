<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(Request $request)
    {
        $dealerId = auth()->user()->dealer->id;

        $inquiries = Inquiry::where('dealer_id', $dealerId)
            ->with('vehicle')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dealer.inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry)
    {
        $this->guard($inquiry);

        return view('dealer.inquiries.show', [
            'inquiry' => $inquiry->load(['vehicle.images', 'messages.author']),
        ]);
    }

    public function update(Request $request, Inquiry $inquiry)
    {
        $this->guard($inquiry);

        $data = $request->validate([
            'status' => ['required', 'in:new,enriched,in_review,contacted,negotiating,won,lost'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update($data + ['reviewed_by' => auth()->id()]);

        return back()->with('status', 'Inquiry updated.');
    }

    /**
     * Dealer reviews the auto-filled record, optionally corrects fields, and finalises.
     */
    public function finalize(Request $request, Inquiry $inquiry)
    {
        $this->guard($inquiry);

        $data = $request->validate([
            'make' => ['nullable', 'string', 'max:60'],
            'model' => ['nullable', 'string', 'max:60'],
            'year_min' => ['nullable', 'integer', 'between:1980,2031'],
            'year_max' => ['nullable', 'integer', 'between:1980,2031'],
            'body_type' => ['nullable', 'string', 'max:40'],
            'budget_min' => ['nullable', 'numeric', 'min:0'],
            'budget_max' => ['nullable', 'numeric', 'min:0'],
            'down_payment' => ['nullable', 'numeric', 'min:0'],
            'credit_band' => ['nullable', 'string', 'max:30'],
            'service_type' => ['nullable', 'string', 'max:40'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->fill($data);
        $inquiry->status = 'in_review';
        $inquiry->reviewed_by = auth()->id();
        $inquiry->finalized_at = now();
        $inquiry->needs_review = [];
        $inquiry->save();

        $inquiry->messages()->create([
            'sender' => 'system',
            'body' => 'Query reviewed and finalised by the dealer. Details confirmed for follow-up.',
        ]);

        return back()->with('status', 'Query finalised and stored.');
    }

    public function reply(Request $request, Inquiry $inquiry)
    {
        $this->guard($inquiry);
        $body = $request->validate(['body' => ['required', 'string', 'max:3000']])['body'];

        $inquiry->messages()->create([
            'sender' => 'dealer',
            'author_user_id' => auth()->id(),
            'body' => $body,
        ]);

        if ($inquiry->status === 'in_review' || $inquiry->status === 'enriched' || $inquiry->status === 'new') {
            $inquiry->update(['status' => 'contacted']);
        }

        return back()->with('status', 'Reply added to the thread.');
    }

    private function guard(Inquiry $inquiry): void
    {
        abort_unless($inquiry->dealer_id === auth()->user()->dealer->id, 403);
    }
}
