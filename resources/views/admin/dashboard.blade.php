@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-1">Dashboard</h4>
            <p class="text-muted">Ringkasan tempahan bulan ini.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Tempahan Bulan Ini</p>
                            <h4 class="mb-0">{{ $bookingsThisMonth }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="avatar-title bg-primary-subtle rounded-circle fs-3">
                                <i class="ri-calendar-2-line text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Deposit Diterima Bulan Ini</p>
                            <h4 class="mb-0">{{ $revenueThisMonth->format() }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="avatar-title bg-success-subtle rounded-circle fs-3">
                                <i class="ri-wallet-3-line text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Menunggu Bayaran</p>
                            <h4 class="mb-0">{{ $pendingPaymentCount }}</h4>
                        </div>
                        <div class="flex-shrink-0">
                            <span class="avatar-title bg-warning-subtle rounded-circle fs-3">
                                <i class="ri-time-line text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @can('view-profit')
            <div class="col-md-6 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 overflow-hidden">
                                <p class="text-uppercase fw-medium text-muted text-truncate mb-3">Profit Anggaran Bulan Ini</p>
                                <h4 class="mb-0">{{ $profitThisMonth->format() }}</h4>
                                @if ($profitUnknownCount > 0)
                                    <p class="text-muted small mb-0 mt-1">{{ $profitUnknownCount }} tempahan tak dikira — kos pakej belum ditetapkan.</p>
                                @endif
                            </div>
                            <div class="flex-shrink-0">
                                <span class="avatar-title bg-info-subtle rounded-circle fs-3">
                                    <i class="ri-line-chart-line text-info"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    </div>

    <div class="row">
        <div class="col-xl-5">
            <div class="card card-height-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Deposit 6 Bulan Terakhir</h5>
                </div>
                <div class="card-body">
                    <div id="revenue-trend-chart" dir="ltr"></div>
                </div>
            </div>
        </div>
        <div class="col-xl-7">
            <div class="card card-height-100">
                <div class="card-header">
                    <h5 class="card-title mb-0">Tempahan Akan Datang</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pelanggan</th>
                                <th>Pakej</th>
                                <th>Tarikh &amp; Slot</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingBookings as $booking)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-xs">
                                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                    {{ mb_substr($booking->customer_name, 0, 1) }}
                                                </span>
                                            </div>
                                            <a href="{{ route('admin.bookings.show', $booking) }}" class="text-body fw-medium">{{ $booking->customer_name }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $booking->package?->name ?? '—' }}</td>
                                    <td>
                                        {{ $booking->booking_date->toFormattedDateString() }}
                                        <div class="small text-muted">{{ $booking->slotLabel() }}</div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Tiada tempahan akan datang.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('velzon/assets/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script>
        (function () {
            const labels = @json($revenueTrend['labels']);
            const values = @json($revenueTrend['values']);

            new ApexCharts(document.querySelector('#revenue-trend-chart'), {
                chart: { type: 'bar', height: 300, toolbar: { show: false } },
                series: [{ name: 'Deposit (RM)', data: values }],
                xaxis: { categories: labels },
                colors: ['#67b173'],
                plotOptions: { bar: { columnWidth: '45%', borderRadius: 4 } },
                dataLabels: { enabled: false },
                grid: { borderColor: '#f1f1f1' },
                tooltip: { y: { formatter: (val) => 'RM ' + val.toFixed(2) } },
            }).render();
        })();
    </script>
@endpush
