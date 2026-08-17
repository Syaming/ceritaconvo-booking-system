<?php

namespace App\Services;

use App\Mail\AdminBookingNotificationMail;
use App\Mail\BookingReceiptMail;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class BookingPaymentService
{
    public function __construct(private readonly InvoiceService $invoices) {}

    /**
     * Confirms a deposit was received — via the ToyyibPay webhook/return
     * flow, or an admin manually recording a bank transfer/cash deposit.
     * Idempotent: InvoiceService::generate() returns the existing invoice
     * if this booking was already marked paid.
     */
    public function markPaid(Booking $booking): void
    {
        $booking->update(['status' => Booking::STATUS_PAID, 'paid_at' => now()]);
        $this->invoices->generate($booking->fresh());
        $booking->refresh();

        Mail::to($booking->customer_email)->send(new BookingReceiptMail($booking));

        $adminEmails = User::whereIn('role', [User::ROLE_OWNER, User::ROLE_ADMIN])
            ->where('is_active', true)
            ->pluck('email');

        if ($adminEmails->isNotEmpty()) {
            Mail::to($adminEmails)->send(new AdminBookingNotificationMail($booking));
        }
    }
}
