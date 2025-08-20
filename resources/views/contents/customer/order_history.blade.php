@extends('layouts.dashboard')

@section('content')

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
    body {
        background: linear-gradient(to bottom, #f8fafc, #e0f2fe);
    }

    .card-custom {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.05);
        background: #ffffff;
        transition: all 0.3s ease-in-out;
    }

    .card-custom:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 40px rgba(0, 0, 0, 0.08);
    }

    .table thead {
        background: #3b82f6;
        color: white;
    }

    .badge-status {
        font-size: 0.85rem;
        padding: 0.4em 0.7em;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>

<div class="container py-5">
    <div class="card card-custom p-4">
        <h2 class="mb-4 text-primary text-center">{{ $title }}</h2>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table id="ordersTable" class="table table-hover align-middle">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment Method</th>
                        <th>Address</th>
                        <th>Shipping Service</th>
                        <th>Message to Seller</th>
                        <th>Date</th>
                        <th>Action</th> <!-- Added Action Column -->
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $index => $order)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $order->produk->nama_produk ?? '-' }}</td>
                            <td class="text-center">{{ $order->jumlah }}</td>
                            <td>Rp {{ number_format($order->harga_satuan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-{{ $order->status == 'selesai' ? 'success' : 'warning' }} badge-status">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->pembayaran->payment_method ?? '-' }}</td>
                            <td>{{ $order->pembayaran->alamat ?? '-' }}</td>
                            <td>{{ $order->pembayaran->jasa_ekspedisi ?? '-' }}</td>
                            <td>{{ $order->pembayaran->pesan_untuk_penjual ?? '-' }}</td>
                            <td>{{ $order->created_at->format('d-m-Y H:i') }}</td>
                            <td class="text-center">
                                @if($order->status == 'sudah dikirim')
                                    <form action="{{ route('customer.order_history.received', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary" onclick="return confirm('Are you sure you have received this order?')">
                                            Received
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="text-center">No order history found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#ordersTable').DataTable({
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                paginate: {
                    next: "Next",
                    previous: "Previous"
                },
                zeroRecords: "No data found"
            },
            pageLength: 10,
            responsive: true,
            order: [[10, 'desc']]
        });

        $('html, body').animate({
            scrollTop: $(".card-custom").offset().top - 80
        }, 800);
    });
</script>

@endsection
