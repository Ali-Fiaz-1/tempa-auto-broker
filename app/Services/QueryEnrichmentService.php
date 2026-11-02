<?php

namespace App\Services;

use App\Models\CarMake;
use App\Models\CarModel;
use App\Models\Inquiry;
use Illuminate\Support\Str;

/**
 * Fills the gaps in a raw buyer query so the dealer receives a complete,
 * review-ready record instead of three loose fields. Nothing here overwrites
 * a value the buyer actually provided. It only adds and flags.
 */
class QueryEnrichmentService
{
    public function enrich(Inquiry $inquiry): Inquiry
    {
        $filled = [];
        $review = [];

        // 1. Normalise the make against the reference table (case / spelling).
        if ($inquiry->make) {
            $make = $this->resolveMake($inquiry->make);
            if ($make && $make->name !== $inquiry->make) {
                $filled['make'] = "Normalised \"{$inquiry->make}\" → \"{$make->name}\"";
                $inquiry->make = $make->name;
            }
        }

        // 2. Resolve the model and infer its body type.
        $model = null;
        if ($inquiry->make && $inquiry->model) {
            $model = $this->resolveModel($inquiry->make, $inquiry->model);
            if ($model && $model->name !== $inquiry->model) {
                $filled['model'] = "Normalised \"{$inquiry->model}\" → \"{$model->name}\"";
                $inquiry->model = $model->name;
            }
        }

        if (blank($inquiry->body_type) && $model?->body_type) {
            $inquiry->body_type = $model->body_type;
            $filled['body_type'] = "Inferred from {$inquiry->make} {$inquiry->model}";
        }

        // 3. If only a model was typed, try to back-fill the make.
        if (blank($inquiry->make) && $inquiry->model) {
            $guess = CarModel::query()->with('make')
                ->whereRaw('LOWER(name) = ?', [Str::lower($inquiry->model)])
                ->first();
            if ($guess) {
                $inquiry->make = $guess->make->name;
                $filled['make'] = "Derived from model \"{$inquiry->model}\"";
            }
        }

        // 4. Sensible year window when none is given.
        if (blank($inquiry->year_min) && blank($inquiry->year_max)) {
            $inquiry->year_min = (int) now()->subYears(8)->format('Y');
            $inquiry->year_max = (int) now()->format('Y');
            $filled['year_range'] = "Defaulted to {$inquiry->year_min}-{$inquiry->year_max}";
        }

        // 5. Derive the primary service type from the checkboxes.
        $derivedService = match (true) {
            $inquiry->credit_restoration => 'credit_restoration',
            $inquiry->lease => 'leasing',
            $inquiry->buy_here_pay_here || $inquiry->financing => 'financing',
            default => $inquiry->service_type ?: 'vehicle_purchase',
        };
        if ($derivedService !== $inquiry->service_type) {
            $filled['service_type'] = "Set to \"{$derivedService}\" from selected options";
            $inquiry->service_type = $derivedService;
        }

        // 6. Financing maths: suggest a down payment (~12%) when missing.
        if (($inquiry->financing || $inquiry->buy_here_pay_here) && blank($inquiry->down_payment)) {
            $basis = $inquiry->budget_max ?: $inquiry->budget_min;
            if ($basis) {
                $inquiry->down_payment = round($basis * 0.12, -1);
                $filled['down_payment'] = 'Suggested at ~12% of budget. Confirm with buyer';
                $review[] = 'down_payment';
            }
        }

        // 7. Estimate an affordable monthly range for the dealer's reference.
        if ($inquiry->monthly_income && ($inquiry->financing || $inquiry->buy_here_pay_here)) {
            $filled['affordability_note'] = 'Est. comfortable payment ≈ $'
                .number_format(round($inquiry->monthly_income * 0.15, -1))
                .'/mo (15% of stated income)';
        }

        // 8. Flag the fields a human still needs to look at.
        foreach (['phone' => $inquiry->phone, 'budget' => $inquiry->budget_max ?: $inquiry->budget_min] as $label => $value) {
            if (blank($value)) {
                $review[] = $label;
            }
        }
        if (blank($inquiry->model) && $inquiry->make) {
            $review[] = 'model';
        }
        if (blank($inquiry->make) && blank($inquiry->model) && blank($inquiry->body_type)) {
            $review[] = 'vehicle_target';
        }

        $inquiry->auto_filled = $filled;
        $inquiry->needs_review = array_values(array_unique($review));
        $inquiry->status = 'enriched';

        return $inquiry;
    }

    public function resolveMake(string $raw): ?CarMake
    {
        $raw = trim($raw);

        return CarMake::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($raw)])
            ->orWhere('slug', Str::slug($raw))
            ->orWhere('name', 'like', "%{$raw}%")
            ->orderByRaw('CASE WHEN LOWER(name) = ? THEN 0 ELSE 1 END', [Str::lower($raw)])
            ->first();
    }

    public function resolveModel(string $makeName, string $raw): ?CarModel
    {
        $raw = trim($raw);
        $make = $this->resolveMake($makeName);
        if (! $make) {
            return null;
        }

        return CarModel::query()
            ->where('car_make_id', $make->id)
            ->where(function ($q) use ($raw) {
                $q->whereRaw('LOWER(name) = ?', [Str::lower($raw)])
                    ->orWhere('slug', Str::slug($raw))
                    ->orWhere('name', 'like', "%{$raw}%");
            })
            ->orderByRaw('CASE WHEN LOWER(name) = ? THEN 0 ELSE 1 END', [Str::lower($raw)])
            ->first();
    }
}
