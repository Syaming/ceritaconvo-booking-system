<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        // Superseded by the real 2-package lineup below (CeritaConvo is a
        // solo photographer — this used to model a 3-tier studio business
        // that never existed).
        Package::whereIn('slug', ['pakej-asas', 'pakej-premium', 'pakej-eksklusif'])
            ->get()
            ->each(fn (Package $p) => $p->addons()->detach());
        Package::whereIn('slug', ['pakej-asas', 'pakej-premium', 'pakej-eksklusif'])->delete();
        Addon::whereIn('code', ['extra-foto-10', 'album-tambahan', 'extra-pax', 'drone-shot', 'tambahan-30-minit'])->delete();

        $personal = Package::updateOrCreate(
            ['slug' => 'photoshoot-personal'],
            [
                'name' => 'Photoshoot Personal',
                'tier' => null,
                'tagline' => 'Preconvo/postconvo — a personal photographer for you & your family',
                'description' => null,
                'price_cents' => 33000,
                'deposit_fixed_cents' => 5000,
                'cover_image_path' => 'images/packages/photoshoot-personal.jpg',
                'duration_minutes' => 60,
                'session_slots_required' => 1,
                'max_pax' => null,
                'edited_photos_count' => null,
                'delivery_days' => 21,
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'published_at' => now(),
            ]
        );
        $this->items($personal, [
            ['1 hour coverage', false],
            ['Shoot and edit', true],
            ['Unlimited photos', true],
            ['Best edited photos', true],
            ['Delivered via Google Photos', false],
        ]);

        $grouping = Package::updateOrCreate(
            ['slug' => 'grouping'],
            [
                'name' => 'Grouping',
                'tier' => null,
                'tagline' => 'Preconvo/postconvo — group photos, priced per head',
                'description' => "3-5 people: RM120/head (1 hour 30 minutes coverage).\n6 people and above: RM90/head (2 hours coverage).",
                'price_cents' => 9000,
                'price_note' => 'RM120/head (3-5 people) · RM90/head (6+ people)',
                'deposit_fixed_cents' => 5000,
                'cover_image_path' => 'images/packages/grouping.jpg',
                'duration_minutes' => null,
                'session_slots_required' => 1,
                'max_pax' => null,
                'edited_photos_count' => null,
                'delivery_days' => 21,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 2,
                'published_at' => now(),
            ]
        );
        $this->items($grouping, [
            ['Shoot and edit', true],
            ['Unlimited photos', true],
            ['Best edited photos', true],
            ['Delivered via Google Photos', false],
            ['Transportation included', false, false],
        ]);

        $extraTime = Addon::updateOrCreate(
            ['code' => 'extra-30-minutes'],
            ['name' => 'Extra 30 Minutes', 'price_cents' => 10000, 'unit' => 'unit']
        );

        foreach ([$personal, $grouping] as $pkg) {
            $pkg->addons()->syncWithoutDetaching([
                $extraTime->id => ['sort_order' => 1],
            ]);
        }
    }

    /**
     * @param  array<int, array{0: string, 1: bool, 2?: bool}>  $items
     */
    private function items(Package $package, array $items): void
    {
        $package->items()->delete();

        foreach ($items as $index => [$label, $highlight]) {
            $package->items()->create([
                'label' => $label,
                'is_highlight' => $highlight,
                'is_included' => $items[$index][2] ?? true,
                'sort_order' => $index,
            ]);
        }
    }
}
