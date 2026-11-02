<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dealer;
use App\Models\Vehicle;
use App\Support\VehicleForm;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::query()
            ->with(['images', 'dealer'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->source === 'platform', fn ($q) => $q->whereNull('dealer_id'))
            ->when($request->source === 'dealer', fn ($q) => $q->whereNotNull('dealer_id'))
            ->when($request->q, fn ($q, $t) => $q->where(fn ($s) => $s
                ->where('make', 'like', "%{$t}%")->orWhere('model', 'like', "%{$t}%")->orWhere('stock_number', 'like', "%{$t}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('admin.vehicles.form', [
            'vehicle' => new Vehicle(['condition' => 'used', 'year' => (int) date('Y'), 'status' => 'published']),
            'categories' => Category::orderBy('name')->get(),
            'dealers' => Dealer::orderBy('business_name')->get(),
            'options' => VehicleForm::options(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(VehicleForm::rules() + [
            'dealer_id' => ['nullable', 'exists:dealers,id'],
        ]);

        $vehicle = new Vehicle($data);
        $vehicle->dealer_id = $data['dealer_id'] ?? null;
        $vehicle->created_by_user_id = auth()->id();
        $vehicle->features = VehicleForm::parseFeatures($request->input('features_text'));
        $vehicle->status = $request->input('status', 'published');
        if ($vehicle->status === 'published') {
            $vehicle->published_at = now();
        }
        $vehicle->save();
        $vehicle->categories()->sync($request->input('categories', []));
        VehicleForm::storeUploadedImages($vehicle, $request);

        return redirect()->route('admin.vehicles.edit', $vehicle)->with('status', 'Vehicle created.');
    }

    public function edit(Vehicle $vehicle)
    {
        return view('admin.vehicles.form', [
            'vehicle' => $vehicle->load('images', 'categories'),
            'categories' => Category::orderBy('name')->get(),
            'dealers' => Dealer::orderBy('business_name')->get(),
            'options' => VehicleForm::options(),
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate(VehicleForm::rules() + [
            'dealer_id' => ['nullable', 'exists:dealers,id'],
        ]);

        $vehicle->fill($data);
        $vehicle->dealer_id = $data['dealer_id'] ?? null;
        $vehicle->features = VehicleForm::parseFeatures($request->input('features_text'));
        $newStatus = $request->input('status', $vehicle->status);
        if ($newStatus === 'published' && ! $vehicle->published_at) {
            $vehicle->published_at = now();
        }
        $vehicle->status = $newStatus;
        $vehicle->save();
        $vehicle->categories()->sync($request->input('categories', []));
        VehicleForm::storeUploadedImages($vehicle, $request);

        return back()->with('status', 'Vehicle updated.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')->with('status', 'Vehicle deleted.');
    }

    public function updateStatus(Request $request, Vehicle $vehicle)
    {
        $status = $request->validate(['status' => 'required|in:draft,pending,published,sold,archived'])['status'];
        if ($status === 'published' && ! $vehicle->published_at) {
            $vehicle->published_at = now();
        }
        $vehicle->update(['status' => $status]);

        return back()->with('status', "Vehicle marked as {$status}.");
    }
}
