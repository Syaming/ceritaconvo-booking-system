<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingPaymentService;
use App\Services\InvoiceService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function index(): View
    {
        $bookings = Booking::with(['package', 'invoice'])
            ->orderByDesc('booking_date')
            ->paginate(25);

        return view('admin.bookings.index', ['bookings' => $bookings]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['package', 'invoice', 'addons']);

        return view('admin.bookings.show', ['booking' => $booking]);
    }

    public function invoice(Booking $booking, InvoiceService $invoices): StreamedResponse
    {
        abort_unless($booking->isPaid(), 404);

        $invoice = $booking->invoice ?? $invoices->generate($booking);

        return Storage::disk('local')->download($invoice->pdf_path, "{$invoice->invoice_number}.pdf");
    }

    /**
     * Records a deposit paid outside ToyyibPay (bank transfer/cash) —
     * shares the exact same invoice+email flow as the webhook path.
     */
    public function markPaid(Booking $booking, BookingPaymentService $payments): RedirectResponse
    {
        if (! $booking->isPendingPayment()) {
            return back()->with('error', 'Tempahan ini bukan dalam status menunggu bayaran.');
        }

        $payments->markPaid($booking);

        return back()->with('success', 'Tempahan ditandakan sebagai dibayar.');
    }

    /**
     * Only offered while pending_payment — cancelling an already-paid
     * booking raises a refund question this admin panel doesn't handle yet.
     */
    public function cancel(Booking $booking): RedirectResponse
    {
        if (! $booking->isPendingPayment()) {
            return back()->with('error', 'Tempahan ini bukan dalam status menunggu bayaran.');
        }

        $booking->update(['status' => Booking::STATUS_CANCELLED, 'cancelled_at' => now()]);

        return back()->with('success', 'Tempahan dibatalkan. Slot kini terbuka semula.');
    }
}
