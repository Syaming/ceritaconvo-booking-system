@extends('layouts.app')

@section('title', $user->exists ? 'Edit Akaun' : 'Akaun Baharu')

@section('content')
    <h4 class="mb-4">{{ $user->exists ? 'Edit Akaun' : 'Akaun Baharu' }}</h4>

    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="card">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Emel</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Peranan</label>
                        <select name="role" class="form-select">
                            @foreach (\App\Models\User::ROLES as $role)
                                <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check">
                            <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $user->is_active ?? true))>
                            <label class="form-check-label" for="is_active">Aktif</label>
                        </div>
                    </div>
                </div>

                @unless ($user->exists)
                    <p class="text-muted mt-3 mb-0">
                        <i class="ri-information-line align-bottom me-1"></i>
                        Tiada kata laluan ditetapkan di sini — pengguna baharu perlu guna "Lupa Kata Laluan" pada skrin log masuk untuk tetapkan kata laluan sendiri.
                    </p>
                @endunless
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
@endsection
