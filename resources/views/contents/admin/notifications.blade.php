@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $title }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($notifications->isEmpty())
        <p>No new notifications.</p>
    @else
        <ul class="list-group">
            @foreach($notifications as $notification)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $notification->message }}
                    @php
                        // Check if notification message contains "requested a password reset"
                        $isPasswordResetRequest = str_contains($notification->message, 'requested a password reset');
                        // Extract email from message
                        preg_match('/email ([^\s]+)/', $notification->message, $matches);
                        $userEmail = $matches[1] ?? null;
                        $user = null;
                        if ($userEmail) {
                            $user = \App\Models\User::where('email', $userEmail)->first();
                        }
                    @endphp

                    @if($isPasswordResetRequest && $user)
                        <a href="{{ route('admin.show_reset_password_form', $user->id) }}" class="btn btn-sm btn-warning me-2">Reset Password</a>
                    @endif
                    <a href="{{ route('admin.notifications.read', $notification->id) }}" class="btn btn-sm btn-primary">Mark as Read</a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
