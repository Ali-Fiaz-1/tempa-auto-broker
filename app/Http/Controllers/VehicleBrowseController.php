<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleBrowseController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only([
            'q', 'make', 'model', 'body_type', 'condition', 'fuel_type', 'transmission',
            'drivetrain', 'year_min', 'year_max', 'mileage_max', 'category',
        ]);

        $sort = $request->input('sort', 'newest');

        $vehicles = Vehicle::query()
            ->published()
            ->with('images')
            ->filter($filters)
            ->when($sort === 'featured', fn ($q) => $q->orderByDesc('is_featured')->latest('published_at'))
            ->when($sort === 'year', fn ($q) => $q->orderByDesc('year'))
            ->when($sort === 'mileage', fn ($q) => $q->orderByRaw('mileage is null, mileage asc'))
            ->when(! in_array($sort, ['featured', 'year', 'mileage'], true),
                fn ($q) => $q->latest('published_at'))
            ->paginate(12)
            ->withQueryString();

        return view('site.inventory.index', [
            'vehicles' => $vehicles,
            'filters' => $filters,
            'sort' => $sort,
            'facets' => $this->facets(),
            'categories' => Category::where('is_active', true)->orderBy('sort')->get(),
        ]);
    }

    public function show(Vehicle $vehicle)
    {
        abort_unless($vehicle->status === 'published', 404);

        $vehicle->load(['images', 'categories']);
        $vehicle->incrementQuietly('views');

        $similar = Vehicle::query()->published()->with('images')
            ->where('id', '!=', $vehicle->id)
            ->where(fn ($q) => $q->where('make', $vehicle->make)->orWhere('body_type', $vehicle->body_type))
            ->limit(4)->get();

        return view('site.inventory.show', compact('vehicle', 'similar'));
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);

        $vehicles = $category->vehicles()->published()->with('images')
            ->orderByDesc('is_featured')->latest('published_at')
            ->paginate(12);

        return view('site.inventory.category', compact('category', 'vehicles'));
    }

    /** Distinct filter values from the live published inventory. */
    private function facets(): array
    {
        $base = fn () => Vehicle::query()->published();

        return [
            'makes' => $base()->distinct()->orderBy('make')->pluck('make')->filter()->values(),
            'body_types' => $base()->distinct()->orderBy('body_type')->pluck('body_type')->filter()->values(),
            'fuel_types' => $base()->distinct()->orderBy('fuel_type')->pluck('fuel_type')->filter()->values(),
            'transmissions' => $base()->distinct()->orderBy('transmission')->pluck('transmission')->filter()->values(),
            'year_min' => (int) ($base()->min('year') ?: 2010),
            'year_max' => (int) ($base()->max('year') ?: (int) date('Y')),
        ];
    }
}
