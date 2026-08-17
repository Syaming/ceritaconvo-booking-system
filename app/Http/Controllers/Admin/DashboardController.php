<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\ValueObjects\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $now = now();

        $data = [
            'bookingsThisMonth' => Booking::whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->count(),
            'revenueThisMonth' => new Money((int) Booking::where('status', Booking::STATUS_PAID)
                ->whereMonth('paid_at', $now->month)
                ->whereYear('paid_at', $now->year)
                ->sum('deposit_amount_cents')),
            'pendingPaymentCount' => Booking::where('status', Booking::STATUS_PENDING_PAYMENT)->count(),
            'upcomingBookings' => Booking::with('package')
                ->where('status', Booking::STATUS_PAID)
                ->whereDate('booking_date', '>=', $now->toDateString())
                ->orderBy('booking_date')
                ->limit(5)
                ->get(),
            'revenueTrend' => $this->revenueTrend($now),
        ];

        if (Gate::allows('view-profit')) {
            $paidThisMonth = Booking::with('package')
                ->where('status', Booking::STATUS_PAID)
                ->whereMonth('paid_at', $now->month)
                ->whereYear('paid_at', $now->year)
                ->get();

            // Bookings whose package has no cost_cents set are excluded from
            // the sum (unknown, not zero) — surfaced as a count instead, so
            // the total doesn't quietly overstate the real margin.
            $data['profitThisMonth'] = new Money($paidThisMonth->sum(fn ($booking) => $booking->package?->profitCents() ?? 0));
            $data['profitUnknownCount'] = $paidThisMonth->filter(fn ($booking) => $booking->package === null || $booking->package->profitCents() === null)->count();
        }

        return view('admin.dashboard', $data);
    }

    /**
     * Last 6 months of deposit revenue, oldest first — a single series, so
     * the chart needs no legend (its title names the one thing it shows).
     */
    private function revenueTrend($now): array
    {
        $labels = [];
        $values = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);

            $labels[] = $month->translatedFormat('M Y');
            $values[] = (int) Booking::where('status', Booking::STATUS_PAID)
                ->whereMonth('paid_at', $month->month)
                ->whereYear('paid_at', $month->year)
                ->sum('deposit_amount_cents') / 100;
        }

        return ['labels' => $labels, 'values' => $values];
    }
}
