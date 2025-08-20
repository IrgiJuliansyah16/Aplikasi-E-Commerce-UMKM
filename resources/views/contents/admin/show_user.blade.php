@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-primary border-bottom pb-2">{{ $title }}</h1>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h4 class="mb-0">
                <i class="bi bi-person-circle me-2"></i>Profil Pengguna
            </h4>
        </div>
        <div class="card-body">
            <h5 class="card-title fw-bold text-secondary mb-3">{{ $user->name }}</h5>
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-envelope-fill text-primary me-2"></i>Email</span>
                    <span class="text-muted">{{ $user->email }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-badge-fill text-primary me-2"></i>Role</span>
                    <span class="text-capitalize text-muted">{{ $user->role }}</span>
                </li>
                @if($user->role === 'seller')
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-shop-window text-primary me-2"></i>Nama Usaha</span>
                        <span class="text-muted">{{ $user->nama_usaha }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-tags-fill text-primary me-2"></i>Kategori Usaha</span>
                        <span class="text-muted">{{ $user->kategori_usaha }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-file-earmark-check-fill text-primary me-2"></i>Izin Usaha</span>
                        <span class="text-muted">{{ $user->izin_usaha }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-phone-fill text-primary me-2"></i>No HP</span>
                        <span class="text-muted">{{ $user->no_hp }}</span>
                    </li>
                @endif
            </ul>

            <div class="d-flex gap-3">
                <a href="{{ route('admin.edit_user_form', ['id' => $user->id]) }}" class="btn btn-success flex-fill">
                    <i class="bi bi-pencil-square me-2"></i>Edit Profil
                </a>
                <a href="{{ route('admin.users', ['role' => $user->role]) }}" class="btn btn-outline-secondary flex-fill">
                    <i class="bi bi-arrow-left-circle me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
