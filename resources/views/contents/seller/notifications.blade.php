@extends('layouts.apps')

@section('content')
<style>
    .notification-item {
        transition: all 0.3s ease;
        transform: translateY(10px);
        opacity: 0;
        cursor: pointer;
    }

    .notification-item.show {
        transform: translateY(0);
        opacity: 1;
    }

    .unread {
        background-color: #fff9e6 !important;
    }

    .notification-item:hover {
        background-color: #f1f1f1 !important;
        border-color: #0d6efd !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .notification-time {
        font-size: 0.85rem;
        color: #6c757d;
    }

    .badge-new {
        background-color: #ffc107;
        color: #212529;
        font-size: 0.75rem;
    }

    .card-title {
        font-weight: 600;
    }

    .notification-header {
        font-weight: bold;
        font-size: 1.25rem;
        margin-bottom: 20px;
    }
</style>

<div class="container py-4">
    <h3 class="notification-header">
        <i class="fas fa-bell me-2 text-warning"></i>Notification
    </h3>

    @if($notifications->isEmpty())
        <div class="alert alert-info shadow-sm rounded-pill">
            <i class="fas fa-info-circle me-2"></i> No new notifications
        </div>
    @else
        <div id="notificationList">
            @foreach($notifications as $notification)
                <div class="card shadow-sm mb-3 notification-item 
                    {{ $notification->is_read ? 'border-start border-success' : 'border-start border-warning unread' }}" 
                    data-id="{{ $notification->id }}"
                    style="display: none;">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-1">
                                <i class="fas fa-receipt text-primary me-2"></i>{{ $notification->message }}
                            </h6>
                            <div class="notification-time">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                        @if(!$notification->is_read)
                            <span class="badge badge-new rounded-pill">Baru</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <form action="{{ route('seller.notifications.markRead') }}" method="POST" class="mt-4 text-end">
            @csrf
            <button type="submit" class="btn btn-outline-primary">
                <i class="fas fa-check-double me-1"></i> Read All
            </button>
        </form>
    @endif
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Animasi muncul
        const items = document.querySelectorAll('.notification-item');
        items.forEach((el, i) => {
            setTimeout(() => {
                el.style.display = 'block';
                el.classList.add('show');
            }, i * 100);
        });

        // Klik notifikasi = tandai sudah dibaca
        document.querySelectorAll('.notification-item').forEach(item => {
            item.addEventListener('click', function () {
                const notifId = this.getAttribute('data-id');
                const self = this;

                fetch("{{ route('seller.notifications.markSingleRead') }}", {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ id: notifId })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        self.classList.remove('unread', 'border-warning');
                        self.classList.add('border-success');
                        const badge = self.querySelector('.badge-new');
                        if (badge) badge.remove();
                    }
                })
                .catch(error => console.error(error));
            });
        });
    });
</script>
@endsection
