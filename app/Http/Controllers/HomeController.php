<?php

namespace App\Http\Controllers;

use App\Models\AboutUs;
use App\Models\Slider;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimony;
use Illuminate\Support\Str;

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
        $testimonies = Testimony::orderBy('name', 'asc')->get();
        $setting = Setting::first();
        $aboutUs = AboutUs::first();
        // dd($aboutUs);
        return view('welcome', compact('slider', 'services', 'testimonies', 'setting', 'aboutUs'));
    }
    
    /**
     * Show the service detail page.
     *
     * @param string $slug
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function serviceDetail($slug)
    {
        $service = Service::where('slug', $slug)->firstOrFail();
        $setting = Setting::first();
        $relatedServices = Service::where('id', '!=', $service->id)
            ->orderBy('name', 'asc')
            ->take(3)
            ->get();
            
        return view('service-detail', compact('service', 'setting', 'relatedServices'));
    }
}
