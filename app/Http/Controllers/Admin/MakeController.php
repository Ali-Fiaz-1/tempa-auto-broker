<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarMake;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MakeController extends Controller
{
    public function index()
    {
        $makes = CarMake::withCount('models')->orderBy('name')->get();

        return view('admin.makes.index', compact('makes'));
    }

    public function create()
    {
        return view('admin.makes.form', ['make' => new CarMake]);
    }

    public function store(Request $request)
    {
        $make = CarMake::create($this->validated($request));

        return redirect()->route('admin.makes.edit', $make)->with('status', 'Make created. Add its models below.');
    }

    public function edit(CarMake $make)
    {
        return view('admin.makes.form', ['make' => $make->load('models')]);
    }

    public function update(Request $request, CarMake $make)
    {
        $make->update($this->validated($request, $make));

        return back()->with('status', 'Make updated.');
    }

    public function destroy(CarMake $make)
    {
        $make->delete();

        return redirect()->route('admin.makes.index')->with('status', 'Make deleted.');
    }

    /** Replace a make's model list from a newline-separated textarea. */
    public function syncModels(Request $request, CarMake $make)
    {
        $lines = collect(preg_split('/[\r\n]+/', (string) $request->input('models_text')))
            ->map(fn ($l) => trim($l))->filter()->unique();

        $keepSlugs = [];
        foreach ($lines as $line) {
            // "Model Name | BodyType"
            [$name, $body] = array_pad(array_map('trim', explode('|', $line, 2)), 2, null);
            $slug = Str::slug($name);
            $keepSlugs[] = $slug;
            $make->models()->updateOrCreate(['slug' => $slug], ['name' => $name, 'body_type' => $body]);
        }
        $make->models()->whereNotIn('slug', $keepSlugs)->delete();

        return back()->with('status', 'Models synced.');
    }

    private function validated(Request $request, ?CarMake $make = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('car_makes', 'name')->ignore($make?->id)],
            'is_popular' => ['sometimes', 'boolean'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
        $data['slug'] = Str::slug($data['name']);

        return $data;
    }
}
