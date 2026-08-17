<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Package;
use App\Services\BookingPaymentService;
use App\Services\ToyyibPayGateway;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingController extends Controller
{
    public function checkAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', Rule::in(array_keys(Booking::SLOTS))],
        ]);

        return response()->json([
            'available' => ! $this->slotTaken($validated['booking_date'], $validated['time_slot']),
        ]);
    }

    public function store(Request $request, ToyyibPayGateway $gateway): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:160'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', Rule::in(array_keys(Booking::SLOTS))],
            'package_id' => ['required', 'exists:packages,id'],
            'notes' => ['nullable', 'string', 'max:500'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['integer', 'min:1'],
        ]);

        if ($this->slotTaken($validated['booking_date'], $validated['time_slot'])) {
            return back()->withInput()->withErrors([
                'time_slot' => 'That date and time slot is already booked. Please choose another date or slot.',
            ]);
        }

        $package = Package::findOrFail($validated['package_id']);

        try {
            $addonAttachData = $this->resolveAddonSelections($package, $validated['addons'] ?? []);
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['addons' => $e->getMessage()]);
        }

        try {
            $paymentUrl = DB::transaction(function () use ($validated, $package, $gateway, $addonAttachData) {
                $booking = Booking::create([
                    ...Arr::except($validated, 'addons'),
                    'status' => Booking::STATUS_PENDING_PAYMENT,
                    'deposit_amount_cents' => $package->depositAmountCents(),
                    'access_token' => Str::random(32),
                ]);

                if ($addonAttachData) {
                    $booking->addons()->attach($addonAttachData);
                }

                return $gateway->createBill($booking);
            });
        } catch (QueryException) {
            // Unique constraint race: someone booked the same slot a moment ago.
            return back()->withInput()->withErrors([
                'time_slot' => 'That date and time slot was just booked by someone else. Please choose another.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->withErrors([
                'package_id' => 'We could not start the payment process. Please try again shortly.',
            ]);
        }

        return redirect()->away($paymentUrl);
    }

    public function returnFromGateway(string $token, ToyyibPayGateway $gateway, BookingPaymentService $payments): RedirectResponse
    {
        $booking = Booking::where('access_token', $token)->firstOrFail();

        if ($booking->isPendingPayment() && $booking->gateway_bill_code
            && $gateway->verifyBill($booking->gateway_bill_code)) {
            $payments->markPaid($booking);
        }

        return redirect()->route('booking.show', $token);
    }

    public function webhook(Request $request, BookingPaymentService $payments): JsonResponse
    {
        $billCode = $request->input('billcode');
        $status = $request->input('status');

        $booking = Booking::where('gateway_bill_code', $billCode)->first();

        if ($booking && $status === '1' && $booking->isPendingPayment()) {
            $payments->markPaid($booking);
        }

        return response()->json(['ok' => true]);
    }

    public function show(string $token): View
    {
        $booking = Booking::where('access_token', $token)
            ->with(['package', 'invoice', 'addons'])
            ->firstOrFail();

        return view('public.booking-status', ['booking' => $booking]);
    }

    public function downloadInvoice(string $token): StreamedResponse
    {
        $booking = Booking::where('access_token', $token)->with('invoice')->firstOrFail();

        abort_unless($booking->isPaid() && $booking->invoice, 404);

        return Storage::disk('local')->download($booking->invoice->pdf_path, "{$booking->invoice->invoice_number}.pdf");
    }

    /**
     * @param  array<string|int, int>  $selections  addon_id => quantity
     * @return array<int, array{unit_price_cents: int, quantity: int}>
     */
    private function resolveAddonSelections(Package $package, array $selections): array
    {
        if (empty($selections)) {
            return [];
        }

        $offered = $package->addons()->where('addons.is_active', true)->get()->keyBy('id');
        $attachData = [];

        foreach ($selections as $addonId => $quantity) {
            $addon = $offered->get((int) $addonId);

            if (! $addon) {
                throw new InvalidArgumentException('One of the selected add-ons is not available for this package.');
            }

            $min = $addon->min_qty ?? 1;
            $max = $addon->max_qty;

            if ($quantity < $min || ($max !== null && $quantity > $max)) {
                throw new InvalidArgumentException("Invalid quantity for {$addon->name}.");
            }

            $attachData[$addon->id] = [
                'quantity' => $quantity,
                'unit_price_cents' => $addon->pivot->price_override_cents ?? $addon->price_cents->cents,
            ];
        }

        return $attachData;
    }

    private function slotTaken(string $date, string $slot): bool
    {
        return Booking::where('booking_date', $date)
            ->where('time_slot', $slot)
            ->whereNotIn('status', [Booking::STATUS_EXPIRED, Booking::STATUS_CANCELLED])
            ->exists();
    }
}
