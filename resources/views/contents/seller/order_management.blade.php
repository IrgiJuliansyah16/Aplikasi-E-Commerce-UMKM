@extends('layouts.apps')

@section('content')
    <div class="container">
        <h1 class="mb-4 text-primary fw-bold"><i class="fas fa-box"></i> {{ $title }}</h1>

        <div class="mb-3">
            <form method="GET" action="{{ route('seller.orders') }}">
                <label for="status" class="me-2">Filter Order Status:</label>
                <select name="status" id="status" class="form-select d-inline-block w-auto" onchange="this.form.submit()">
                    <option value="">All</option>
                    <option value="belum dikirim" {{ request('status') == 'belum dikirim' ? 'selected' : '' }}>Not Shipped
                    </option>
                    <option value="sedang dikemas" {{ request('status') == 'sedang dikemas' ? 'selected' : '' }}>Being Packed
                    </option>
                    <option value="sudah dikirim" {{ request('status') == 'sudah dikirim' ? 'selected' : '' }}>Shipped
                    </option>
                </select>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive shadow rounded">
            <table class="table table-bordered table-striped align-middle table-hover">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Buyer Name</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}
                                    </td>
                                    <td>{{ $order->produk->nama_produk ?? '-' }}</td>
                                    <td class="text-center">{{ $order->jumlah }}</td>
                                    <td>Rp {{ number_format($order->harga_satuan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td>{{ $order->buyer_name ?? ($order->user->name ?? 'N/A') }}</td>
                                    <td>{{ $order->alamat }}</td>
                                    <td class="text-center">
                                        <span class="badge 
                                {{ $order->status == 'belum dikirim' ? 'bg-warning text-dark' :
                                    ($order->status == 'sedang dikemas' ? 'bg-info text-dark' : 'bg-success') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <form method="POST" action="{{ route('seller.orders.updateStatus', $order->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" class="form-select mb-2" onchange="this.form.submit()">
                                                <option value="belum dikirim" {{ $order->status == 'belum dikirim' ? 'selected' : '' }}>
                                                    Not Shipped</option>
                                                <option value="sedang dikemas" {{ $order->status == 'sedang dikemas' ? 'selected' : '' }}>
                                                    Being Packed</option>
                                                <option value="sudah dikirim" {{ $order->status == 'sudah dikirim' ? 'selected' : '' }}>
                                                    Shipped</option>
                                            </select>
                                        </form>
                                        <a href="{{ route('seller.orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary w-100 d-flex justify-content-center align-items-center"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="View order details">
                                            <i class="fas fa-eye me-1"></i> Details
                                        </a>
                                    </td>
                                </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>
@endsection

@section('javascript')
    <script>
        // Bootstrap tooltip
        document.addEventListener('DOMContentLoaded', function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection