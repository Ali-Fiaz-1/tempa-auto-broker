<?php

namespace App\Http\Controllers;

use App\Models\CarMake;
use Illuminate\Http\Request;

class AjaxController extends Controller
{
    public function models(Request $request)
    {
        $make = CarMake::query()
            ->where('name', $request->query('make'))
            ->orWhere('slug', $request->query('make'))
            ->first();

        return response()->json(
            $make ? $make->models()->pluck('name') : []
        );
    }
}
