<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookingAddonTest extends TestCase
{
    use RefreshDatabase;

    private function bookingPayload(Package $package, array $overrides = []): array
    {
        return [
            'package_id' => $package->id,
            'customer_name' => 'Aiman Malik',
            'customer_email' => 'aiman@example.test',
            'customer_phone' => '0123456789',
            'booking_date' => now()->addDays(3)->toDateString(),
            'time_slot' => 'morning',
            ...$overrides,
        ];
    }

    public function test_owner_can_associate_an_addon_with_a_price_override(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $package = Package::factory()->create();
        $addon = Addon::factory()->create(['price_cents' => 10000]);

        $response = $this->actingAs($owner)->put("http://admin.localhost/packages/{$package->id}", [
            'name' => $package->name,
            'slug' => $package->slug,
            'price_ringgit' => $package->price_cents->ringgit(),
            'is_active' => '1',
            'addons' => [
                $addon->id => [
                    'selected' => '1',
                    'price_override_ringgit' => '75.00',
                    'is_recommended' => '1',
                ],
            ],
        ]);

        $response->assertRedirect('http://admin.localhost/packages');

        $pivot = $package->addons()->first()->pivot;
        $this->assertSame(7500, $pivot->price_override_cents);
        $this->assertTrue((bool) $pivot->is_recommended);
    }

    public function test_booking_store_persists_addon_selection_with_override_price(): void
    {
        Http::fake(['*/index.php/api/createBill' => Http::response([['BillCode' => 'abc123']])]);

        $package = Package::factory()->create(['price_cents' => 100000]);
        $addon = Addon::factory()->create(['price_cents' => 10000, 'min_qty' => 1, 'max_qty' => 5]);
        $package->addons()->attach($addon->id, ['price_override_cents' => 7500, 'is_recommended' => false, 'sort_order' => 0]);

        $response = $this->post(route('booking.store'), $this->bookingPayload($package, [
            'addons' => [$addon->id => 2],
        ]));

        $response->assertRedirect('https://dev.toyyibpay.com/abc123');

        $booking = Booking::first();
        $this->assertSame($package->depositAmountCents(), $booking->deposit_amount_cents->cents);

        $pivot = $booking->addons()->first()->pivot;
        $this->assertSame(2, $pivot->quantity);
        $this->assertSame(7500, $pivot->unit_price_cents);
        $this->assertSame(15000, $booking->addonTotalCents());
    }

    public function test_booking_store_rejects_an_addon_not_offered_on_the_package(): void
    {
        $package = Package::factory()->create();
        $unrelatedAddon = Addon::factory()->create();

        $response = $this->post(route('booking.store'), $this->bookingPayload($package, [
            'addons' => [$unrelatedAddon->id => 1],
        ]));

        $response->assertSessionHasErrors('addons');
        $this->assertSame(0, Booking::count());
    }

    public function test_booking_store_rejects_a_quantity_outside_the_addon_range(): void
    {
        $package = Package::factory()->create();
        $addon = Addon::factory()->create(['min_qty' => 2, 'max_qty' => 4]);
        $package->addons()->attach($addon->id, ['sort_order' => 0]);

        $response = $this->post(route('booking.store'), $this->bookingPayload($package, [
            'addons' => [$addon->id => 1],
        ]));

        $response->assertSessionHasErrors('addons');
        $this->assertSame(0, Booking::count());
    }

    public function test_admin_booking_detail_shows_selected_addons(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $package = Package::factory()->create();
        $addon = Addon::factory()->create(['name' => 'Extra Print', 'price_cents' => 5000]);

        $booking = Booking::create([
            ...$this->bookingPayload($package),
            'status' => Booking::STATUS_PENDING_PAYMENT,
            'deposit_amount_cents' => 30000,
            'access_token' => \Illuminate\Support\Str::random(32),
        ]);
        $booking->addons()->attach($addon->id, ['quantity' => 2, 'unit_price_cents' => 5000]);

        $this->actingAs($owner)
            ->get("http://admin.localhost/bookings/{$booking->id}")
            ->assertOk()
            ->assertSee('Extra Print')
            ->assertSee('RM 100.00');
    }
}
