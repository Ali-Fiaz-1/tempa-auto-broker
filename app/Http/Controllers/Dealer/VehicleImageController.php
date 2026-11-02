<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Support\VehicleForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleImageController extends Controller
{
    public function store(Request $request, Vehicle $vehicle)
    {
        $this->guard($vehicle);
        $request->validate([
            'images' => ['required', 'array', 'max:15'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
        ]);

        VehicleForm::storeUploadedImages($vehicle, $request);

        return back()->with('status', 'Photos uploaded.');
    }

    public function destroy(VehicleImage $image)
    {
        $this->guard($image->vehicle);

        if ($image->disk === 'public' && ! str_starts_with($image->path, 'http')) {
            Storage::disk('public')->delete($image->path);
        }
        $wasPrimary = $image->is_primary;
        $vehicle = $image->vehicle;
        $image->delete();

        if ($wasPrimary && ($next = $vehicle->images()->first())) {
            $next->update(['is_primary' => true]);
        }

        return back()->with('status', 'Photo removed.');
    }

    public function makePrimary(VehicleImage $image)
    {
        $this->guard($image->vehicle);

        $image->vehicle->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('status', 'Primary photo updated.');
    }

    private function guard(Vehicle $vehicle): void
    {
        abort_unless($vehicle->dealer_id === auth()->user()->dealer->id, 403);
    }
}
