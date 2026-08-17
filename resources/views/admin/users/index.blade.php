@extends('layouts.app')

@section('title', 'Staf')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-1">Staf</h4>
            <p class="text-muted mb-0">Akaun yang boleh log masuk ke panel admin ini.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">
            <i class="ri-add-line align-bottom me-1"></i> Akaun Baharu
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Emel</th>
                        <th>Peranan</th>
                        <th>Status</th>
                        <th class="text-end">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-xs">
                                        <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                            {{ mb_substr($user->name, 0, 1) }}
                                        </span>
                                    </div>
                                    {{ $user->name }}
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->role === \App\Models\User::ROLE_OWNER)
                                    <span class="badge bg-info-subtle text-info">Owner</span>
                                @elseif ($user->role === \App\Models\User::ROLE_ADMIN)
                                    <span class="badge bg-primary-subtle text-primary">Admin</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Staff</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Dinyahaktifkan</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-soft-primary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Tiada akaun lagi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
