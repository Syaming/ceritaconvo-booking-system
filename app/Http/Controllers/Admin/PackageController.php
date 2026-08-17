<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\Package;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::orderBy('sort_order')->get();

        return view('admin.packages.index', ['packages' => $packages]);
    }

    public function create(): View
    {
        return view('admin.packages.form', [
            'package' => new Package,
            'addons' => Addon::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $package = Package::create($this->validated($request));
        $package->addons()->sync($this->addonSyncData($request));

        return redirect()->route('admin.packages.index')->with('success', 'Pakej berjaya disimpan.');
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.form', [
            'package' => $package,
            'addons' => Addon::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $package->update($this->validated($request));
        $package->addons()->sync($this->addonSyncData($request));

        return redirect()->route('admin.packages.index')->with('success', 'Pakej berjaya dikemaskini.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Pakej dibuang.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'price_ringgit' => ['required', 'numeric', 'min:0'],
            'was_price_ringgit' => ['nullable', 'numeric', 'min:0'],
            'cost_ringgit' => ['nullable', 'numeric', 'min:0'],
            'price_note' => ['nullable', 'string', 'max:120'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'max_pax' => ['nullable', 'integer', 'min:0'],
            'edited_photos_count' => ['nullable', 'integer', 'min:0'],
            'delivery_days' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'is_featured' => ['sometimes', 'boolean'],
            'published_at' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $attributes = [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'tagline' => $data['tagline'] ?? null,
            'description' => $data['description'] ?? null,
            'price_cents' => (int) round($data['price_ringgit'] * 100),
            'was_price_cents' => isset($data['was_price_ringgit']) ? (int) round($data['was_price_ringgit'] * 100) : null,
            'price_note' => $data['price_note'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? null,
            'max_pax' => $data['max_pax'] ?? null,
            'edited_photos_count' => $data['edited_photos_count'] ?? null,
            'delivery_days' => $data['delivery_days'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $request->boolean('published_at') ? now() : null,
            'sort_order' => $data['sort_order'] ?? 0,
        ];

        // Field is hidden from non-owners in the form — only touch cost_cents
        // when it was actually submitted, so an admin saving the rest of a
        // package never wipes out a cost the owner already recorded.
        if ($request->has('cost_ringgit')) {
            $attributes['cost_cents'] = isset($data['cost_ringgit']) ? (int) round($data['cost_ringgit'] * 100) : null;
        }

        return $attributes;
    }

    /**
     * @return array<int, array{price_override_cents: ?int, is_recommended: bool, sort_order: int}>
     */
    private function addonSyncData(Request $request): array
    {
        $submitted = $request->validate([
            'addons' => ['nullable', 'array'],
            'addons.*.selected' => ['nullable', 'boolean'],
            'addons.*.price_override_ringgit' => ['nullable', 'numeric', 'min:0'],
            'addons.*.is_recommended' => ['nullable', 'boolean'],
        ])['addons'] ?? [];

        $sync = [];

        foreach ($submitted as $addonId => $row) {
            if (empty($row['selected'])) {
                continue;
            }

            $sync[$addonId] = [
                'price_override_cents' => isset($row['price_override_ringgit']) && $row['price_override_ringgit'] !== ''
                    ? (int) round($row['price_override_ringgit'] * 100)
                    : null,
                'is_recommended' => ! empty($row['is_recommended']),
                'sort_order' => 0,
            ];
        }

        return $sync;
    }
}
