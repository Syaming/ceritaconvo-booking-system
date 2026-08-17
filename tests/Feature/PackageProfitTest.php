<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PackageProfitTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_set_package_cost(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);

        $response = $this->actingAs($owner)->post('http://admin.localhost/packages', [
            'name' => 'Pakej Profit Test',
            'slug' => 'pakej-profit-test',
            'price_ringgit' => '500.00',
            'cost_ringgit' => '200.00',
            'is_active' => '1',
        ]);

        $response->assertRedirect('http://admin.localhost/packages');

        $package = Package::where('slug', 'pakej-profit-test')->first();
        $this->assertSame(20000, $package->cost_cents->cents);
        $this->assertSame(30000, $package->profitCents());
    }

    public function test_admin_editing_a_package_does_not_wipe_an_existing_cost(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $package = Package::factory()->create([
            'price_cents' => 50000,
            'cost_cents' => 20000,
        ]);

        // Admin's form has no cost_ringgit field at all (view-profit is
        // owner-only), so the request never sends the key.
        $response = $this->actingAs($admin)->put("http://admin.localhost/packages/{$package->id}", [
            'name' => 'Renamed by admin',
            'slug' => $package->slug,
            'price_ringgit' => '500.00',
            'is_active' => '1',
        ]);

        $response->assertRedirect('http://admin.localhost/packages');
        $this->assertSame(20000, $package->fresh()->cost_cents->cents);
    }

    public function test_dashboard_shows_estimated_profit_to_owner_but_not_to_staff(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);

        $package = Package::factory()->create(['price_cents' => 50000, 'cost_cents' => 20000]);
        $booking = Booking::create([
            'package_id' => $package->id,
            'customer_name' => 'Aiman Malik',
            'customer_email' => 'aiman@example.test',
            'customer_phone' => '0123456789',
            'booking_date' => now()->addDays(3)->toDateString(),
            'time_slot' => 'morning',
            'status' => Booking::STATUS_PAID,
            'paid_at' => now(),
            'deposit_amount_cents' => 30000,
            'access_token' => Str::random(32),
        ]);

        $this->actingAs($owner)
            ->get('http://admin.localhost/dashboard')
            ->assertOk()
            ->assertSee('Profit Anggaran Bulan Ini')
            ->assertSee('RM 300.00');

        $this->actingAs($staff)
            ->get('http://admin.localhost/dashboard')
            ->assertOk()
            ->assertDontSee('Profit Anggaran Bulan Ini');
    }

    public function test_dashboard_profit_excludes_bookings_whose_package_cost_is_unset(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $package = Package::factory()->create(['price_cents' => 50000, 'cost_cents' => null]);

        Booking::create([
            'package_id' => $package->id,
            'customer_name' => 'Aiman Malik',
            'customer_email' => 'aiman@example.test',
            'customer_phone' => '0123456789',
            'booking_date' => now()->addDays(3)->toDateString(),
            'time_slot' => 'morning',
            'status' => Booking::STATUS_PAID,
            'paid_at' => now(),
            'deposit_amount_cents' => 30000,
            'access_token' => Str::random(32),
        ]);

        $this->actingAs($owner)
            ->get('http://admin.localhost/dashboard')
            ->assertOk()
            ->assertSee('RM 0.00')
            ->assertSee('1 tempahan tak dikira');
    }
}
