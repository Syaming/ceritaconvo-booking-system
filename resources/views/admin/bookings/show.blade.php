@extends('layouts.app')

@section('title', 'Tempahan #'.$booking->id)

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1">Tempahan #{{ $booking->id }}</h4>
        </div>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-soft-secondary">Kembali</a>
    </div>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Butiran Pelanggan</h5>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Nama</dt>
                        <dd class="col-sm-8">{{ $booking->customer_name }}</dd>
                        <dt class="col-sm-4">Emel</dt>
                        <dd class="col-sm-8">{{ $booking->customer_email }}</dd>
                        <dt class="col-sm-4">Telefon</dt>
                        <dd class="col-sm-8">{{ $booking->customer_phone }}</dd>
                        <dt class="col-sm-4">Pakej</dt>
                        <dd class="col-sm-8">{{ $booking->package?->name ?? '—' }}</dd>
                        <dt class="col-sm-4">Tarikh &amp; Slot</dt>
                        <dd class="col-sm-8">{{ $booking->booking_date->toFormattedDateString() }} — {{ $booking->slotLabel() }}</dd>
                        @if ($booking->notes)
                            <dt class="col-sm-4">Nota</dt>
                            <dd class="col-sm-8">{{ $booking->notes }}</dd>
                        @endif
                    </dl>
                </div>
            </div>

            @if ($booking->addons->isNotEmpty())
                <div class="card mt-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Add-on Dipilih</h5>
                        <table class="table table-sm mb-2">
                            <thead>
                                <tr><th>Add-on</th><th class="text-end">Kuantiti</th><th class="text-end">Harga Seunit</th><th class="text-end">Jumlah</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->addons as $addon)
                                    <tr>
                                        <td>{{ $addon->name }}</td>
                                        <td class="text-end">{{ $addon->pivot->quantity }}</td>
                                        <td class="text-end">RM {{ number_format($addon->pivot->unit_price_cents / 100, 2) }}</td>
                                        <td class="text-end">RM {{ number_format($addon->pivot->quantity * $addon->pivot->unit_price_cents / 100, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p class="text-muted small mb-0">Jumlah add-on RM {{ number_format($booking->addonTotalCents() / 100, 2) }} — akan dibilkan bersama baki, hari sesi. Bukan sebahagian deposit yang dibayar.</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Pembayaran</h5>
                    <dl class="row mb-3">
                        <dt class="col-sm-6">Status</dt>
                        <dd class="col-sm-6">
                            @if ($booking->status === \App\Models\Booking::STATUS_PAID)
                                <span class="badge bg-success-subtle text-success">Dibayar</span>
                            @elseif ($booking->status === \App\Models\Booking::STATUS_EXPIRED)
                                <span class="badge bg-secondary-subtle text-secondary">Luput</span>
                            @elseif ($booking->status === \App\Models\Booking::STATUS_CANCELLED)
                                <span class="badge bg-danger-subtle text-danger">Dibatalkan</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning">Menunggu Bayaran</span>
                            @endif
                        </dd>
                        <dt class="col-sm-6">Deposit</dt>
                        <dd class="col-sm-6">{{ $booking->deposit_amount_cents->format() }}</dd>
                        @if ($booking->paid_at)
                            <dt class="col-sm-6">Dibayar Pada</dt>
                            <dd class="col-sm-6">{{ $booking->paid_at->format('d/m/Y H:i') }}</dd>
                        @endif
                        @if ($booking->cancelled_at)
                            <dt class="col-sm-6">Dibatalkan Pada</dt>
                            <dd class="col-sm-6">{{ $booking->cancelled_at->format('d/m/Y H:i') }}</dd>
                        @endif
                    </dl>

                    @if ($booking->isPaid())
                        <a href="{{ route('admin.bookings.invoice', $booking) }}" class="btn btn-success w-100">
                            <i class="ri-download-2-line align-bottom me-1"></i>
                            Muat Turun Invois {{ $booking->invoice?->invoice_number }}
                        </a>
                    @elseif ($booking->isPendingPayment())
                        <p class="text-muted">Deposit belum disahkan oleh gateway pembayaran. Jika pelanggan bayar terus (bank transfer/tunai), tandakan manual di bawah.</p>
                        <div class="d-flex gap-2">
                            <form method="POST" action="{{ route('admin.bookings.mark-paid', $booking) }}" class="flex-grow-1" onsubmit="return confirm('Sahkan deposit tempahan ini telah diterima?')">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">Tandakan Dibayar</button>
                            </form>
                            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" class="flex-grow-1" onsubmit="return confirm('Batalkan tempahan ini? Slot akan terbuka semula.')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100">Batalkan</button>
                            </form>
                        </div>
                    @else
                        <p class="text-muted mb-0">Tiada invois untuk tempahan yang luput/dibatalkan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
