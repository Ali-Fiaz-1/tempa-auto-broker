<?php

namespace App\Http\Controllers\Dealer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vehicle;
use App\Support\VehicleForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $dealer = auth()->user()->dealer;

        $vehicles = Vehicle::where('dealer_id', $dealer->id)
            ->with('images')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $t) => $q->where(fn ($s) => $s
                ->where('make', 'like', "%{$t}%")->orWhere('model', 'like', "%{$t}%")))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('dealer.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        return view('dealer.vehicles.form', [
            'vehicle' => new Vehicle(['condition' => 'used', 'year' => (int) date('Y')]),
            'categories' => Category::orderBy('name')->get(),
            'options' => VehicleForm::options(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(VehicleForm::rules());
        $dealer = auth()->user()->dealer;

        $vehicle = new Vehicle($data);
        $vehicle->dealer_id = $dealer->id;
        $vehicle->created_by_user_id = auth()->id();
        $vehicle->features = VehicleForm::parseFeatures($request->input('features_text'));
        $vehicle->status = $request->input('status', 'draft');
        if ($vehicle->status === 'published') {
            $vehicle->published_at = now();
        }
        $vehicle->save();
        $vehicle->categories()->sync($request->input('categories', []));

        VehicleForm::storeUploadedImages($vehicle, $request);

        return redirect()->route('dealer.vehicles.edit', $vehicle)
            ->with('status', 'Vehicle created. Add photos and publish when ready.');
    }

    public function edit(Vehicle $vehicle)
    {
        $this->authorizeDealer($vehicle);

        return view('dealer.vehicles.form', [
            'vehicle' => $vehicle->load('images', 'categories'),
            'categories' => Category::orderBy('name')->get(),
            'options' => VehicleForm::options(),
        ]);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $this->authorizeDealer($vehicle);

        $data = $request->validate(VehicleForm::rules());
        $vehicle->fill($data);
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
        $this->authorizeDealer($vehicle);
        $vehicle->delete();

        return redirect()->route('dealer.vehicles.index')->with('status', 'Vehicle removed.');
    }

    public function updateStatus(Request $request, Vehicle $vehicle)
    {
        $this->authorizeDealer($vehicle);
        $status = $request->validate(['status' => 'required|in:draft,pending,published,sold,archived'])['status'];

        if ($status === 'published' && ! $vehicle->published_at) {
            $vehicle->published_at = now();
        }
        $vehicle->update(['status' => $status]);

        return back()->with('status', "Vehicle marked as {$status}.");
    }

    private function authorizeDealer(Vehicle $vehicle): void
    {
        abort_unless($vehicle->dealer_id === auth()->user()->dealer->id, 403);
    }
}
