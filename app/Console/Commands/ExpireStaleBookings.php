<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class ExpireStaleBookings extends Command
{
    protected $signature = 'bookings:expire-stale';

    protected $description = 'Expire pending_payment bookings past payment_hold_hours, freeing the slot';

    public function handle(): void
    {
        $expired = Booking::query()
            ->where('status', Booking::STATUS_PENDING_PAYMENT)
            ->where('created_at', '<=', now()->subHours(config('brand.payment_hold_hours')))
            ->update(['status' => Booking::STATUS_EXPIRED]);

        $this->info("Expired {$expired} stale booking(s).");
    }
}
