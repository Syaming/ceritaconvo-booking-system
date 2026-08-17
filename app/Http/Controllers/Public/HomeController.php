<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $packages = Package::published()->orderBy('sort_order')->get();

        return view('public.home', [
            'packages' => $packages,
            'timeSlots' => Booking::SLOTS,
        ]);
    }
}
