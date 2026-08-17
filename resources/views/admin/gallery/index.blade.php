@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    <div class="mb-4">
        <h4 class="mb-1">Galeri</h4>
        <p class="text-muted mb-0">Gambar yang dipapar dalam seksyen "Our Work" di website public.</p>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Muat Naik Gambar</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-select" required>
                        <option value="{{ \App\Models\GalleryImage::CATEGORY_SOLO }}">Solo Photography</option>
                        <option value="{{ \App\Models\GalleryImage::CATEGORY_GROUP }}">Group Photography</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Gambar (JPG/PNG/WEBP, maks 8MB)</label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">Muat Naik</button>
                </div>
            </form>
        </div>
    </div>

    @foreach (\App\Models\GalleryImage::CATEGORIES as $category)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $category === 'solo' ? 'Solo Photography' : 'Group Photography' }}</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @forelse ($images->get($category, collect()) as $image)
                        <div class="col-6 col-md-3 col-lg-2">
                            <div class="position-relative">
                                <div class="ratio ratio-1x1 rounded overflow-hidden bg-light">
                                    <img src="{{ $image->url() }}" alt="" style="object-fit: cover;">
                                </div>
                                <form method="POST" action="{{ route('admin.gallery.destroy', $image) }}" class="position-absolute top-0 end-0 m-1" onsubmit="return confirm('Buang gambar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="ri-delete-bin-line"></i></button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Tiada gambar dimuat naik lagi untuk kategori ini — website akan papar placeholder.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endforeach
@endsection
