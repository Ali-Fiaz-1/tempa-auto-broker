<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use App\Models\Vehicle;
use App\Services\ChatbotService;
use App\Services\QueryEnrichmentService;
use App\Services\VehicleMatcher;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(
        StoreInquiryRequest $request,
        QueryEnrichmentService $enricher,
        ChatbotService $chatbot,
    ) {
        $data = $request->safe()->except(['company_website']);

        $inquiry = new Inquiry($data);

        // Route the query to the vehicle's dealer. Buyers never choose or see this.
        if ($inquiry->vehicle_id) {
            $vehicle = Vehicle::find($inquiry->vehicle_id);
            $inquiry->dealer_id = $vehicle?->dealer_id;
            $inquiry->make = $inquiry->make ?: $vehicle?->make;
            $inquiry->model = $inquiry->model ?: $vehicle?->model;
            $inquiry->body_type = $inquiry->body_type ?: $vehicle?->body_type;
        }

        $inquiry->ip = $request->ip();
        $inquiry->user_agent = (string) $request->userAgent();
        $inquiry->save();

        // Auto-complete the record for dealer review, then persist.
        $enricher->enrich($inquiry)->save();

        // Generate the automated first reply.
        $chatbot->respondToInquiry($inquiry->fresh());

        return redirect()->route('query.thanks', $inquiry->reference);
    }

    public function thanks(string $reference, VehicleMatcher $matcher)
    {
        $inquiry = Inquiry::where('reference', $reference)->with(['messages', 'vehicle.images'])->firstOrFail();
        $matches = $matcher->forInquiry($inquiry, 4);

        return view('site.query-thanks', compact('inquiry', 'matches'));
    }
}
