<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function servicesIndex()
    {
        return view('site.services.index', [
            'services' => config('broker.services'),
        ]);
    }

    public function service(string $service)
    {
        $services = config('broker.services');
        abort_unless(isset($services[$service]), 404);

        return view('site.services.show', [
            'slug' => $service,
            'service' => $services[$service],
            'services' => $services,
        ]);
    }

    public function financing()
    {
        return view('site.financing', [
            'services' => config('broker.services'),
        ]);
    }

    public function howItWorks()
    {
        return view('site.how-it-works');
    }

    public function about()
    {
        return view('site.about', [
            'services' => config('broker.services'),
        ]);
    }

    public function contact()
    {
        return view('site.contact');
    }
}
