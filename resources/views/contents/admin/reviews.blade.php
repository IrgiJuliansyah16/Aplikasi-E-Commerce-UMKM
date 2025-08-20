@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
    .table-hover tbody tr:hover {
        background-color: #f5f5f5;
    }
    .star {
        color: #ffc107;
        font-size: 1.1rem;
    }
    .btn-sm i {
        margin-right: 4px;
    }
</style>

<div class="container mt-4">
    <h2 class="mb-4 text-primary animate__animated animate__fadeInLeft">{{ $title }}</h2>

    @if(session('success'))
        <div class="alert alert-success animate__animated animate__fadeInDown">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm animate__animated animate__fadeInUp">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Reviewer</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                            <tr>
                                <td>{{ $review->id }}</td>
                                <td>{{ $review->produk->nama_produk ?? 'Product not found' }}</td>
                                <td>{{ $review->user->name ?? 'User not found' }}</td>
                                <td>
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star star {{ $i <= $review->rating ? '' : 'text-muted' }}"></i>
                                    @endfor
                                    <span class="ms-1">({{ $review->rating }})</span>
                                </td>
                                <td>{{ $review->review_text }}</td>
                                <td>
                                    @if($review->status == 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $review->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        @if($review->status == 'pending')
                                            <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success" title="Approve" onclick="return confirm('Approve this review?')">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.reviews.delete', $review->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Delete this review?')">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">No reviews found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $reviews->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('[title]').tooltip();
        $('form').on('submit', function () {
            $(this).closest('tr').addClass('table-warning');
        });
    });
</script>
@endpush
