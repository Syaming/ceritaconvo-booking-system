@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-1">Dashboard</h4>
            <p class="text-muted">Ringkasan pakej dan add-on.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted mb-3">Jumlah Pakej</p>
                    <h4 class="mb-0">{{ $totalPackages }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <p class="text-uppercase fw-medium text-muted mb-3">Jumlah Add-on</p>
                    <h4 class="mb-0">{{ $totalAddons }}</h4>
                </div>
            </div>
        </div>
    </div>
@endsection
