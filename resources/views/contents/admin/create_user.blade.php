@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $title }}</h1>

    @php
        $isEdit = isset($user);
        $viewOnly = isset($viewOnly) && $viewOnly;
        $formAction = $isEdit ? route('admin.update_user', ['id' => $user->id]) : route('admin.create_user', ['role' => $role]);
        $submitText = $isEdit ? 'Update' : 'Add';
    @endphp

    <form method="POST" action="{{ $formAction }}">
        @csrf
        @if(!$isEdit)
            <input type="hidden" name="role" value="{{ $role }}">
        @endif
        @if($isEdit)
            <input type="hidden" name="role" value="{{ $role }}">
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $isEdit ? $user->name : '') }}" {{ $viewOnly ? 'readonly' : '' }} required>
            @error('name')
                <div class="text-danger">{{ $errors->first('name') }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $isEdit ? $user->email : '') }}" {{ $viewOnly ? 'readonly' : '' }} required>
            @error('email')
                <div class="text-danger">{{ $errors->first('email') }}</div>
            @enderror
        </div>

        @if($role === 'seller')
        <div class="mb-3">
            <label for="nama_usaha" class="form-label">Business Name</label>
            <input type="text" class="form-control" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $isEdit ? $user->nama_usaha : '') }}" {{ $viewOnly ? 'readonly' : '' }} required>
            @error('nama_usaha')
                <div class="text-danger">{{ $errors->first('nama_usaha') }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="kategori_usaha" class="form-label">Business Category</label>
            <select class="form-control" id="kategori_usaha" name="kategori_usaha" {{ $viewOnly ? 'disabled' : '' }} required>
                <option value="">Select Business Category</option>
                @foreach($kategori_usaha as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_usaha', $isEdit ? $user->kategori_usaha : '') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
            @error('kategori_usaha')
                <div class="text-danger">{{ $errors->first('kategori_usaha') }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="izin_usaha" class="form-label">Business License</label>
            <input type="text" class="form-control" id="izin_usaha" name="izin_usaha" value="{{ old('izin_usaha', $isEdit ? $user->izin_usaha : '') }}" {{ $viewOnly ? 'readonly' : '' }} required>
            @error('izin_usaha')
                <div class="text-danger">{{ $errors->first('izin_usaha') }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="no_hp" class="form-label">Phone Number</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp', $isEdit ? $user->no_hp : '') }}" {{ $viewOnly ? 'readonly' : '' }} required>
            @error('no_hp')
                <div class="text-danger">{{ $errors->first('no_hp') }}</div>
            @enderror
        </div>
        @endif

        <div class="mb-3">
            <label for="password" class="form-label">{{ $isEdit ? 'New Password (leave blank if not changing)' : 'Password' }}</label>
            <input type="password" class="form-control" id="password" name="password" {{ $viewOnly ? 'readonly' : '' }}>
            @error('password')
                <div class="text-danger">{{ $errors->first('password') }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">{{ $isEdit ? 'Confirm New Password' : 'Confirm Password' }}</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" {{ $viewOnly ? 'readonly' : '' }}>
        </div>

        @if(!$viewOnly)
        <button type="submit" class="btn btn-primary">{{ $submitText }} {{ ucfirst($role) }}</button>
        @endif
        <a href="{{ route('admin.users', ['role' => $role]) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
