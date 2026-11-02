<?php

namespace App\Support;

use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Shared vehicle-form plumbing for the dealer and admin dashboards.
 */
class VehicleForm
{
    public static function options(): array
    {
        return [
            'body_types' => config('broker.body_types'),
            'transmissions' => config('broker.transmissions'),
            'fuel_types' => config('broker.fuel_types'),
            'drivetrains' => config('broker.drivetrains'),
            'conditions' => config('broker.conditions'),
            'statuses' => config('broker.vehicle_statuses'),
            'years' => range((int) date('Y') + 1, 1990),
        ];
    }

    public static function rules(): array
    {
        return [
            'make' => ['required', 'string', 'max:60'],
            'model' => ['required', 'string', 'max:60'],
            'trim' => ['nullable', 'string', 'max:60'],
            'year' => ['required', 'integer', 'between:1980,2031'],
            'body_type' => ['nullable', 'string', 'max:40'],
            'condition' => ['required', 'in:new,used,certified'],
            'mileage' => ['nullable', 'integer', 'min:0', 'max:2000000'],
            'transmission' => ['nullable', 'string', 'max:30'],
            'fuel_type' => ['nullable', 'string', 'max:30'],
            'drivetrain' => ['nullable', 'string', 'max:20'],
            'engine' => ['nullable', 'string', 'max:120'],
            'exterior_color' => ['nullable', 'string', 'max:50'],
            'interior_color' => ['nullable', 'string', 'max:50'],
            'vin' => ['nullable', 'string', 'max:40'],
            'doors' => ['nullable', 'integer', 'between:2,6'],
            'seats' => ['nullable', 'integer', 'between:1,15'],
            'stock_number' => ['nullable', 'string', 'max:60'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'price_public' => ['sometimes', 'boolean'],
            'description' => ['nullable', 'string', 'max:5000'],
            'features_text' => ['nullable', 'string', 'max:3000'],
            'is_featured' => ['sometimes', 'boolean'],
            'status' => ['nullable', 'in:draft,pending,published,sold,archived'],
            'categories' => ['sometimes', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'images' => ['sometimes', 'array', 'max:15'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ];
    }

    public static function parseFeatures(?string $text): array
    {
        if (blank($text)) {
            return [];
        }

        return collect(preg_split('/[\r\n,]+/', $text))
            ->map(fn ($f) => trim($f))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public static function storeUploadedImages(Vehicle $vehicle, Request $request): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $hasPrimary = $vehicle->images()->where('is_primary', true)->exists();
        $sort = (int) $vehicle->images()->max('sort');

        foreach ($request->file('images') as $file) {
            $path = $file->store("vehicles/{$vehicle->id}", 'public');
            VehicleImage::create([
                'vehicle_id' => $vehicle->id,
                'path' => $path,
                'disk' => 'public',
                'alt' => $vehicle->title(),
                'is_primary' => ! $hasPrimary,
                'sort' => ++$sort,
            ]);
            $hasPrimary = true;
        }
    }

    public static function featuresText(Vehicle $vehicle): string
    {
        return collect($vehicle->features ?? [])->implode("\n");
    }
}
