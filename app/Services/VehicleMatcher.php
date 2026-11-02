<?php

namespace App\Services;

use App\Models\Inquiry;
use App\Models\Vehicle;
use Illuminate\Support\Collection;

class VehicleMatcher
{
    /**
     * Best-effort match of published inventory against an inquiry's requirements.
     *
     * @return Collection<int, Vehicle>
     */
    public function forInquiry(Inquiry $inquiry, int $limit = 6): Collection
    {
        $query = Vehicle::query()->published()->with('images');

        if ($inquiry->make) {
            $query->where('make', $inquiry->make);
        }
        if ($inquiry->model) {
            $query->where('model', $inquiry->model);
        }
        if ($inquiry->body_type) {
            $query->where('body_type', $inquiry->body_type);
        }
        if ($inquiry->year_min) {
            $query->where('year', '>=', $inquiry->year_min);
        }
        if ($inquiry->year_max) {
            $query->where('year', '<=', $inquiry->year_max);
        }
        if ($inquiry->mileage_max) {
            $query->where(fn ($q) => $q->whereNull('mileage')->orWhere('mileage', '<=', $inquiry->mileage_max));
        }
        if ($inquiry->fuel_type) {
            $query->where('fuel_type', $inquiry->fuel_type);
        }

        $matches = $query->latest('published_at')->limit($limit)->get();

        // Relax to make OR body-type only if nothing matched the tight query.
        if ($matches->isEmpty() && ($inquiry->make || $inquiry->body_type)) {
            $matches = Vehicle::query()->published()->with('images')
                ->where(function ($q) use ($inquiry) {
                    $q->when($inquiry->make, fn ($sub) => $sub->orWhere('make', $inquiry->make))
                        ->when($inquiry->body_type, fn ($sub) => $sub->orWhere('body_type', $inquiry->body_type));
                })
                ->when($inquiry->budget_max, fn ($q) => $q->where(fn ($s) => $s->whereNull('price')->orWhere('price', '<=', $inquiry->budget_max * 1.15)))
                ->latest('published_at')->limit($limit)->get();
        }

        return $matches;
    }
}
