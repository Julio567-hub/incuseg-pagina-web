<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'services' => collect(config('incuseg.services'))->where('featured', true),
        ]);
    }

    public function service(string $slug): View
    {
        $service = config("incuseg.services.{$slug}");

        abort_unless($service, 404);

        return view('pages.service', [
            'slug' => $slug,
            's' => $service,
            'others' => collect(config('incuseg.services'))->except($slug),
        ]);
    }

    public function nosotros(): View
    {
        return view('pages.nosotros');
    }

    public function tecnologia(): View
    {
        return view('pages.tecnologia');
    }
}
