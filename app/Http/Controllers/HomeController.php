<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Testimonial;
use App\Models\Vehicle;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Vehicle::query()->published()->with('images')
            ->orderByDesc('is_featured')->latest('published_at')
            ->limit(9)->get();

        $categories = Category::query()->where('is_active', true)->where('show_on_home', true)
            ->withCount(['vehicles' => fn ($q) => $q->where('status', 'published')])
            ->with(['vehicles' => fn ($q) => $q->published()->with('images')->latest('published_at')->limit(1)])
            ->orderBy('sort')->limit(6)->get();

        $testimonials = Testimonial::query()->where('is_active', true)->orderBy('sort')->get();

        $stats = [
            'vehicles' => Vehicle::query()->published()->count(),
            'years' => config('broker.business.years'),
            'makes' => Vehicle::query()->published()->distinct('make')->count('make'),
        ];

        $facets = [
            'makes' => Vehicle::query()->published()->distinct()->orderBy('make')->pluck('make')->filter()->values(),
        ];

        return view('site.home', compact('featured', 'categories', 'testimonials', 'stats', 'facets'));
    }
}
