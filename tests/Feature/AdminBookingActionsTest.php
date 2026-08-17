<?php

namespace Tests\Feature;

use App\Mail\AdminBookingNotificationMail;
use App\Mail\BookingReceiptMail;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminBookingActionsTest extends TestCase
{
    use RefreshDatabase;

    private function pendingBooking(Package $package, int $daysFromNow = 3): Booking
    {
        return Booking::create([
            'package_id' => $package->id,
            'customer_name' => 'Aiman Malik',
            'customer_email' => 'aiman@example.test',
            'customer_phone' => '0123456789',
            'booking_date' => now()->addDays($daysFromNow)->toDateString(),
            'time_slot' => 'morning',
            'status' => Booking::STATUS_PENDING_PAYMENT,
            'deposit_amount_cents' => 30000,
            'access_token' => Str::random(32),
        ]);
    }

    public function test_owner_can_cancel_a_pending_booking_and_the_slot_frees_up(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $package = Package::factory()->create();
        $booking = $this->pendingBooking($package);

        $response = $this->actingAs($owner)
            ->post("http://admin.localhost/bookings/{$booking->id}/cancel");

        $response->assertRedirect();
        $booking->refresh();
        $this->assertSame(Booking::STATUS_CANCELLED, $booking->status);
        $this->assertNotNull($booking->cancelled_at);

        Http::fake(['*/index.php/api/createBill' => Http::response([['BillCode' => 'xyz789']])]);
        $rebook = $this->post(route('booking.store'), [
            'package_id' => $package->id,
            'customer_name' => 'Someone Else',
            'customer_email' => 'someone@example.test',
            'customer_phone' => '0198765432',
            'booking_date' => $booking->booking_date->toDateString(),
            'time_slot' => 'morning',
        ]);
        $rebook->assertRedirect('https://dev.toyyibpay.com/xyz789');
    }

    public function test_cannot_cancel_a_booking_that_is_already_paid(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $package = Package::factory()->create();
        $booking = $this->pendingBooking($package);
        $booking->update(['status' => Booking::STATUS_PAID, 'paid_at' => now()]);

        $response = $this->actingAs($owner)
            ->post("http://admin.localhost/bookings/{$booking->id}/cancel");

        $response->assertRedirect();
        $this->assertSame(Booking::STATUS_PAID, $booking->fresh()->status);
    }

    public function test_admin_views_render_for_paid_pending_and_cancelled_bookings(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_OWNER]);
        $package = Package::factory()->create();

        $pending = $this->pendingBooking($package, 3);
        $paid = $this->pendingBooking($package, 4);
        $paid->update(['status' => Booking::STATUS_PAID, 'paid_at' => now()]);
        $cancelled = $this->pendingBooking($package, 5);
        $cancelled->update(['status' => Booking::STATUS_CANCELLED, 'cancelled_at' => now()]);

        $this->actingAs($owner);

        $this->get('http://admin.localhost/dashboard')->assertOk()->assertSee('Tempahan Akan Datang');
        $this->get("http://admin.localhost/bookings/{$pending->id}")->assertOk()->assertSee('Tandakan Dibayar');
        $this->get("http://admin.localhost/bookings/{$paid->id}")->assertOk()->assertSee('Muat Turun Invois');
        $this->get("http://admin.localhost/bookings/{$cancelled->id}")->assertOk()->assertSee('Dibatalkan');
        $this->get('http://admin.localhost/users')->assertOk();
        $this->get('http://admin.localhost/users/create')->assertOk();
        $this->get("http://admin.localhost/users/{$owner->id}/edit")->assertOk();
    }

    public function test_owner_can_mark_a_pending_booking_as_paid_manually(): void
    {
        Storage::fake('local');
        Mail::fake();

        $owner = User::factory()->create(['role' => User::ROLE_OWNER, 'is_active' => true]);
        $package = Package::factory()->create();
        $booking = $this->pendingBooking($package);

        $response = $this->actingAs($owner)
            ->post("http://admin.localhost/bookings/{$booking->id}/mark-paid");

        $response->assertRedirect();
        $booking->refresh();
        $this->assertTrue($booking->isPaid());
        $this->assertNotNull($booking->invoice);

        Mail::assertSent(BookingReceiptMail::class, fn ($mail) => $mail->hasTo($booking->customer_email));
        Mail::assertSent(AdminBookingNotificationMail::class, fn ($mail) => $mail->hasTo($owner->email));
    }
}
