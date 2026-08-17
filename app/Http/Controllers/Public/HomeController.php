<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GalleryImage;
use App\Models\Package;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $packages = Package::published()->orderBy('sort_order')->with('addons')->get();

        $packageAddons = $packages->mapWithKeys(fn ($package) => [
            $package->id => $package->addons->where('is_active', true)->map(fn ($addon) => [
                'id' => $addon->id,
                'name' => $addon->name,
                'unit' => $addon->unit,
                'min_qty' => $addon->min_qty,
                'max_qty' => $addon->max_qty,
                'price_cents' => $addon->pivot->price_override_cents ?? $addon->price_cents->cents,
            ])->values(),
        ]);

        return view('public.home', [
            'packages' => $packages,
            'timeSlots' => Booking::SLOTS,
            'galleryImages' => GalleryImage::orderByDesc('created_at')->get()->groupBy('category'),
            'packageAddons' => $packageAddons,
        ]);
    }
}
