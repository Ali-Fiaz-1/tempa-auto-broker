<?php

namespace App\Services;

use App\Models\Inquiry;
use App\Models\InquiryMessage;
use Illuminate\Support\Str;

/**
 * Deterministic, rule-based assistant. Two jobs:
 *  - generate the first automated reply when a query is submitted;
 *  - answer common questions from the floating site widget.
 */
class ChatbotService
{
    public function __construct(private VehicleMatcher $matcher) {}

    /**
     * Build + store the bot's acknowledgement for a freshly submitted inquiry.
     */
    public function respondToInquiry(Inquiry $inquiry): InquiryMessage
    {
        $first = Str::of($inquiry->full_name)->explode(' ')->first();
        $lines = [];
        $lines[] = "Hi {$first}. Thanks for your request. Your reference is {$inquiry->reference}.";

        $target = collect([$inquiry->year_min, $inquiry->make, $inquiry->model])->filter()->implode(' ');
        if ($inquiry->vehicle) {
            $lines[] = "We've logged your interest in the {$inquiry->vehicle->title()}.";
        } elseif ($target) {
            $lines[] = "You're looking for: {$target}".($inquiry->body_type ? " ({$inquiry->body_type})" : '').'.';
        }

        $matches = $this->matcher->forInquiry($inquiry, 3);
        if ($matches->isNotEmpty()) {
            $names = $matches->map(fn ($v) => $v->title())->implode(', ');
            $lines[] = "We may already have a fit in stock: {$names}. A specialist will confirm availability.";
        } else {
            $lines[] = "We don't have an exact match listed right now, but sourcing vehicles to order is what we do. A specialist will start the search.";
        }

        if ($inquiry->financing || $inquiry->buy_here_pay_here) {
            $lines[] = 'Financing note: we work with every credit situation, including Buy Here Pay Here. No credit decision is made from this form.';
        }
        if ($inquiry->credit_restoration) {
            $lines[] = 'We\'ll include a credit-restoration outline with your follow-up.';
        }

        $lines[] = 'Next step: a broker will contact you'
            .($inquiry->preferred_contact ? " by {$inquiry->preferred_contact}" : '')
            .'. Typically within a few hours, any time of day.';

        return $inquiry->messages()->create([
            'sender' => 'bot',
            'body' => implode("\n\n", $lines),
            'meta' => ['matched_vehicle_ids' => $matches->pluck('id')->all()],
        ]);
    }

    /**
     * Answer a free-text question from the site widget.
     *
     * @return array{reply:string, quick_replies:array<int,string>}
     */
    public function answer(string $message): array
    {
        $m = Str::lower($message);
        $b = config('broker.business');

        $intent = match (true) {
            Str::contains($m, ['hour', 'open', 'timing', 'time']) => 'hours',
            Str::contains($m, ['where', 'location', 'address', 'area']) => 'location',
            Str::contains($m, ['phone', 'call', 'contact', 'number', 'email', 'reach']) => 'contact',
            Str::contains($m, ['finance', 'financing', 'loan', 'bhph', 'buy here', 'payment', 'credit', 'apr']) => 'financing',
            Str::contains($m, ['lease', 'leasing']) => 'leasing',
            Str::contains($m, ['restor', 'repair credit', 'rebuild']) => 'credit',
            Str::contains($m, ['negoti']) => 'negotiation',
            Str::contains($m, ['dealer', 'sell', 'list my', 'sign up', 'signup', 'register']) => 'dealer',
            Str::contains($m, ['inventory', 'stock', 'browse', 'search', 'car', 'vehicle', 'suv', 'truck']) => 'inventory',
            Str::contains($m, ['how', 'work', 'process', 'start']) => 'how',
            Str::contains($m, ['hello', 'hi ', 'hey', 'salam']) || $m === 'hi' => 'greeting',
            default => 'fallback',
        };

        return match ($intent) {
            'hours' => [
                'reply' => "We operate {$b['hours']}. Submit the query form any time and a broker follows up around the clock.",
                'quick_replies' => ['How does it work?', 'Talk to a person'],
            ],
            'location' => [
                'reply' => "We're based in the {$b['address']} and source vehicles across {$b['service_area']}.",
                'quick_replies' => ['Browse inventory', 'Start a query'],
            ],
            'contact' => [
                'reply' => "Call or text {$b['phone']}, or email {$b['email']}. The fastest route to a matched vehicle is the query form on the home page.",
                'quick_replies' => ['Start a query', 'How does it work?'],
            ],
            'financing' => [
                'reply' => 'We arrange financing for every credit situation. Prime, subprime, and Buy Here Pay Here. Nothing on the site pulls your credit; you tell us your situation in the query form and a broker structures options.',
                'quick_replies' => ['Start a financing query', 'Credit restoration', 'How does it work?'],
            ],
            'leasing' => [
                'reply' => 'Leasing is available on most makes and models. Tell us the vehicle, your annual mileage, and your target monthly range in the query form.',
                'quick_replies' => ['Start a query', 'Browse inventory'],
            ],
            'credit' => [
                'reply' => 'Our credit-restoration service is a guided plan to clean up and rebuild your profile so your next approval lands on better terms. Add it to your query and a specialist will outline the steps.',
                'quick_replies' => ['Start a query', 'Financing options'],
            ],
            'negotiation' => [
                'reply' => 'Already found a car elsewhere? We negotiate price, trade-in value, and financing on your behalf using 15 years of dealer-side experience.',
                'quick_replies' => ['Start a query', 'Talk to a person'],
            ],
            'dealer' => [
                'reply' => 'Dealers can create an account to list vehicles. Your listings appear on the marketplace and buyer queries route straight to you. Buyers never see which dealer posted a car. Use the "Dealer Login" link, then "Create a dealer account".',
                'quick_replies' => ['Dealer sign up', 'Browse inventory'],
            ],
            'inventory' => [
                'reply' => 'You can browse every listed vehicle by make, model, year, body type and more on the Inventory page. Prices are shown only where a seller has published one. Otherwise you submit a quick query and we come back with numbers.',
                'quick_replies' => ['Open inventory', 'Start a query'],
            ],
            'how' => [
                'reply' => "1) Browse inventory or submit the query form with what you want. 2) Our system auto-completes the details and a broker reviews it. 3) You get matched vehicles and options. 4) We negotiate and handle the paperwork. It's free to ask.",
                'quick_replies' => ['Start a query', 'Browse inventory'],
            ],
            'greeting' => [
                'reply' => "Hi! I'm the Tampa Auto Broker assistant. I can help you start a vehicle query, explain financing, or point you to the inventory. What are you after?",
                'quick_replies' => ['Browse inventory', 'Financing options', 'How does it work?'],
            ],
            default => [
                'reply' => "I can help with inventory, financing, leasing, credit restoration, and how our process works. For anything specific, the query form on the home page gets a broker on it fast. Or call {$b['phone']}.",
                'quick_replies' => ['Browse inventory', 'Start a query', 'How does it work?'],
            ],
        };
    }
}
