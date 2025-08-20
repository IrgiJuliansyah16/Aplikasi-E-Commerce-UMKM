@extends('layouts.dashboard')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

<style>
    body {
        background: linear-gradient(to right, #f8f9fa, #eef1f6);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h1 {
        font-weight: 700;
    }

    .card-rounded {
        border-radius: 1rem;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table thead {
        background: #ffffff;
        color: #333;
        font-weight: 600;
    }

    .table th, .table td {
        vertical-align: middle;
        text-align: center;
        border-color: #dee2e6;
    }

    .badge-info {
        background-color: #17a2b8;
        font-size: 0.9rem;
        padding: 5px 10px;
        border-radius: 0.5rem;
    }

    .star {
        color: #ffc107;
        transition: transform 0.2s;
        font-size: 1.1rem;
    }

    .star:hover {
        transform: scale(1.2);
        cursor: pointer;
    }

    .btn-primary {
        background-color: #0069d9;
        border: none;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .modal-header {
        background-color: #0056b3;
        color: #fff;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        font-weight: 500;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f9ff;
        transition: 0.3s;
    }
</style>

<div class="container py-4">
    <h1 class="text-center text-primary mb-4">
        <i class="fas fa-star"></i> Rating & Review
    </h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- INI SELALU DIDEFINISIKAN --}}
    @php $modals = []; @endphp

    <div class="card card-rounded border-0">
        <div class="card-header bg-white border-bottom text-primary fw-bold">
            <i class="fas fa-receipt me-2"></i> Payment & Review List
        </div>
        <div class="card-body">
            @if($pembayarans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-bordered shadow-sm">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembayarans as $pembayaran)
                                @foreach($pembayaran->penjualans ?? [] as $penjualan)
                                    @php
                                        $currentReview = $userReviews->get($pembayaran->id . '_' . $penjualan->produk_id);
                                        $rating = $currentReview ? $currentReview->rating : 0;
                                        $modalId = 'reviewModal' . $pembayaran->id . '_' . $penjualan->produk_id;
                                    @endphp
                                    <tr class="fade-in-row">
                                        <td><span class="badge badge-info">{{ $pembayaran->id }}</span></td>
                                        <td>{{ $pembayaran->nama_produk }}</td>
                                        <td>{{ $pembayaran->created_at->format('d-m-Y H:i:s') }}</td>
                                        <td>{{ $penjualan->produk->nama_produk ?? '-' }}</td>
                                        <td>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fa-star {{ $i <= $rating ? 'fas star' : 'far text-muted' }}"></i>
                                            @endfor
                                        </td>
                                        <td>{{ $currentReview->review_text ?? '-' }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                                                <i class="fas fa-edit"></i> {{ $currentReview ? 'Edit' : 'Add' }}
                                            </button>
                                        </td>
                                    </tr>

                                    @php ob_start(); @endphp
                                    <!-- Modal Review -->
                                    <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form method="POST" action="{{ route('customer.rating_review.submit') }}">
                                                @csrf
                                                <input type="hidden" name="produk_id" value="{{ $penjualan->produk_id }}">
                                                <input type="hidden" name="pembayaran_id" value="{{ $pembayaran->id }}">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Product Review: {{ $penjualan->produk->nama_produk ?? '-' }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label>Rating</label>
                                                            <select name="rating" class="form-select" required>
                                                                <option value="">Select rating</option>
                                                                @for ($i = 1; $i <= 5; $i++)
                                                                    <option value="{{ $i }}" {{ $currentReview && $currentReview->rating == $i ? 'selected' : '' }}>
                                                                        {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                                                    </option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label>Review</label>
                                                            <textarea name="review_text" class="form-control" rows="3">{{ $currentReview->review_text ?? '' }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Save Review</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    @php $modals[] = ob_get_clean(); @endphp
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $pembayarans->links() }}
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-box-open fa-2x mb-2"></i><br>
                    No payment data available for review.
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Render all modals below -->
@foreach($modals as $modal)
    {!! $modal !!}
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rows = document.querySelectorAll('.fade-in-row');
        rows.forEach((row, index) => {
            row.style.opacity = 0;
            row.style.transform = 'translateY(20px)';
            setTimeout(() => {
                row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                row.style.opacity = 1;
                row.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endsection
