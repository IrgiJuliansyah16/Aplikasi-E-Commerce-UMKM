@extends('layouts.app')

@section('content')
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <div class="container mt-5">
        <h1 class="mb-4 text-center text-primary">Sales Report</h1>

        <div class="card shadow-sm border-primary">
            <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                <h3><i class="fas fa-shopping-cart"></i> Sales Data</h3>
                <a href="{{ route('sales.export') }}" class="btn btn-light"><i class="fas fa-print"></i> Print Report</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>Sale ID</th>
                                <th>Product Name</th>
                                <th>Address</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                                <th>Payment Method</th>
                                <th>Shipping Service</th>
                                <th>Message to Seller</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penjualans as $penjualan)
                                <tr>
                                    <td>{{ $penjualan->id }}</td>
                                    <td>{{ $penjualan->produk->nama_produk ?? 'Product not available' }}</td>
                                    <td>{{ $penjualan->alamat ?? 'No address' }}</td>
                                    <td>{{ $penjualan->produk->kategori->nama_kategori ?? 'Category not available' }}</td>
                                    <td>{{ $penjualan->jumlah }}</td>
                                    <td>Rp{{ number_format($penjualan->harga_satuan, 2, ',', '.') }}</td>
                                    <td>Rp{{ number_format($penjualan->total, 2, ',', '.') }}</td>
                                    <td><span class="badge badge-info">{{ ucfirst($penjualan->payment_method) }}</span></td>
                                    <td>{{ $penjualan->jasa_ekspedisi ?? 'No shipping service' }}</td>
                                    <td>{{ $penjualan->pesan_untuk_penjual ?? 'No message for seller' }}</td>
                                    <td>{{ $penjualan->created_at->format('d-m-Y H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center">No sales data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between align-items-center bg-light">
                <span>Total Sales: <strong
                        class="text-danger">Rp{{ number_format($penjualans->sum('total'), 2, ',', '.') }}</strong></span>
                {{ $penjualans->links() }}
            </div>
        </div>
    </div>
@endsection
