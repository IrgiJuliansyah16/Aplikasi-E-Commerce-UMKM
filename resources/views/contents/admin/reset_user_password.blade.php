@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $title }}</h1>

    <form action="{{ route('admin.reset_user_password', $user->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">User Email</label>
            <input type="email" class="form-control" id="email" value="{{ $user->email }}" disabled>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button type="submit" class="btn btn-primary">Reset Password</button>
        <a href="{{ route('admin.users', ['role' => $user->role]) }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
