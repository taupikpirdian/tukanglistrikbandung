<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\Service;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        /**
         * slider
         */
        $slider = Slider::orderBy('id', 'desc')->first();
        $services = Service::orderBy('name', 'asc')->get();
        return view('welcome', compact('slider', 'services'));
    }
}
