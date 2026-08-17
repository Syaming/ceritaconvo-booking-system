@extends('layouts.app')

@section('title', $package->exists ? 'Edit Pakej' : 'Pakej Baharu')

@section('content')
    <h4 class="mb-4">{{ $package->exists ? 'Edit Pakej' : 'Pakej Baharu' }}</h4>

    <form method="POST" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}">
        @csrf
        @if ($package->exists) @method('PUT') @endif

        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nama Pakej</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $package->name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Slug (URL)</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug', $package->slug) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tagline</label>
                        <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $package->tagline) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nota Harga</label>
                        <input type="text" name="price_note" class="form-control" value="{{ old('price_note', $package->price_note) }}" placeholder="cth: harga mula dari">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Penerangan</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $package->description) }}</textarea>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Harga (RM)</label>
                        <input type="number" step="0.01" name="price_ringgit" class="form-control" value="{{ old('price_ringgit', $package->price_cents?->ringgit()) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Harga Asal (RM, opsyenal)</label>
                        <input type="number" step="0.01" name="was_price_ringgit" class="form-control" value="{{ old('was_price_ringgit', $package->was_price_cents?->ringgit()) }}">
                    </div>
                    @can('view-profit')
                        <div class="col-md-3">
                            <label class="form-label">Kos (RM, untuk kira profit — tak dipapar public)</label>
                            <input type="number" step="0.01" name="cost_ringgit" class="form-control" value="{{ old('cost_ringgit', $package->cost_cents?->ringgit()) }}">
                        </div>
                    @endcan
                    <div class="col-md-3">
                        <label class="form-label">Tempoh Sesi (minit)</label>
                        <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $package->duration_minutes) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Susunan Papar</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $package->sort_order) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Max Pax</label>
                        <input type="number" name="max_pax" class="form-control" value="{{ old('max_pax', $package->max_pax) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Bil. Gambar Edit</label>
                        <input type="number" name="edited_photos_count" class="form-control" value="{{ old('edited_photos_count', $package->edited_photos_count) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tempoh Siap (hari)</label>
                        <input type="number" name="delivery_days" class="form-control" value="{{ old('delivery_days', $package->delivery_days) }}">
                    </div>

                    <div class="col-12 d-flex gap-4 mt-2">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $package->is_active ?? true))>
                            <label class="form-check-label" for="is_active">Aktif</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="is_featured" value="1" class="form-check-input" id="is_featured" @checked(old('is_featured', $package->is_featured))>
                            <label class="form-check-label" for="is_featured">Paling Popular</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="published_at" value="1" class="form-check-input" id="published_at" @checked(old('published_at', $package->published_at))>
                            <label class="form-check-label" for="published_at">Terbitkan (papar di website)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php
            $selectedAddons = $package->exists ? $package->addons->keyBy('id') : collect();
        @endphp
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Add-on Ditawarkan</h5>
                <p class="text-muted small mb-0">Pilih add-on yang boleh dipilih customer semasa booking pakej ini. Harga override opsyenal — kosongkan untuk guna harga asal add-on.</p>
            </div>
            <div class="card-body">
                @forelse ($addons as $addon)
                    @php $pivot = $selectedAddons->get($addon->id)?->pivot; @endphp
                    <div class="row g-3 align-items-center border-bottom py-2">
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="checkbox" name="addons[{{ $addon->id }}][selected]" value="1" class="form-check-input" id="addon-{{ $addon->id }}" @checked(old('addons.'.$addon->id.'.selected', $pivot !== null))>
                                <label class="form-check-label" for="addon-{{ $addon->id }}">{{ $addon->name }} <span class="text-muted">({{ $addon->price_cents->format() }}/{{ $addon->unit }})</span></label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <input type="number" step="0.01" name="addons[{{ $addon->id }}][price_override_ringgit]" class="form-control form-control-sm" placeholder="Harga override (RM)" value="{{ old('addons.'.$addon->id.'.price_override_ringgit', $pivot?->price_override_cents ? $pivot->price_override_cents / 100 : '') }}">
                        </div>
                        <div class="col-md-4">
                            <div class="form-check">
                                <input type="checkbox" name="addons[{{ $addon->id }}][is_recommended]" value="1" class="form-check-input" id="addon-rec-{{ $addon->id }}" @checked(old('addons.'.$addon->id.'.is_recommended', $pivot?->is_recommended))>
                                <label class="form-check-label" for="addon-rec-{{ $addon->id }}">Disyorkan</label>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">Tiada add-on lagi — cipta di skrin Add-on dahulu.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
@endsection
