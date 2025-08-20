@extends('layouts.dashboard')

@section('content')
<link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .summary-cards {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .summary-card {
        flex: 1 1 250px;
        background: linear-gradient(135deg, #007bff, #0056b3);
        color: white;
        padding: 1.2rem;
        border-radius: 10px;
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        text-align: center;
        transition: transform 0.3s ease;
    }

    .summary-card:hover {
        transform: translateY(-5px);
    }

    .summary-card h4 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .summary-card p {
        font-size: 1.1rem;
        font-weight: 500;
        margin: 0;
        line-height: 1.5;
    }

    .table thead th {
        background-color: #0056b3;
        color: #fff;
        text-align: center;
        vertical-align: middle;
    }

    .table tbody td {
        vertical-align: middle;
        font-size: 0.95rem;
        text-align: center;
    }

    .table tbody tr:nth-child(odd) {
        background-color: #f8f9fa;
    }

    .table tbody tr:hover {
        background-color: #e0f0ff;
    }

    #searchInput {
        margin-bottom: 1.5rem;
        max-width: 300px;
        margin-left: auto;
        margin-right: auto;
        display: block;
        padding: 0.6rem 1rem;
        border-radius: 8px;
        border: 1px solid #ced4da;
    }

    .card-header h3 {
        font-weight: bold;
        font-size: 1.2rem;
    }

    .card-footer {
        font-size: 0.95rem;
        padding: 1rem;
        background-color: #e9ecef;
        border-top: 1px solid #dee2e6;
    }

    .btn-light {
        font-weight: 500;
    }

    @media (max-width: 768px) {
        .summary-card {
            flex: 1 1 100%;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .card-header h3 {
            font-size: 1rem;
        }
    }
</style>

<div class="container mt-5">
    <h1 class="mb-4 text-center text-primary">Payment Report</h1>

    <input type="text" id="searchInput" class="form-control" placeholder="Search payment data...">

    <div class="summary-cards">
        <div class="summary-card">
            <h4>Total Payments</h4>
            <p>{{ $pembayarans->total() }}</p>
        </div>
        <div class="summary-card">
            <h4>Payment Methods</h4>
            <p>
                Credit Card: {{ $pembayarans->where('payment_method', 'creditcard')->count() }}<br>
                E-Wallet: {{ $pembayarans->where('payment_method', 'ewallet')->count() }}<br>
                Bank Transfer: {{ $pembayarans->where('payment_method', 'banktransfer')->count() }}
            </p>
        </div>
    </div>

    <div class="card shadow-sm border-primary card-rounded">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white card-header">
            <h3><i class="fas fa-credit-card"></i> Payment & Sales Data</h3>
            <a href="{{ route('customer.sales.report.export') }}" class="btn btn-light"><i class="fas fa-print"></i> Print Report</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="salesTable">
                    <thead>
                        <tr>
                            <th>Payment ID</th>
                            <th>Method</th>
                            <th>Buyer Name</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th>Address</th>
                            <th>Shipping Service</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pembayarans as $pembayaran)
                            @foreach($pembayaran->penjualans as $penjualan)
                                <tr>
                                    <td>{{ $pembayaran->id }}</td>
                                    <td>{{ ucfirst($pembayaran->payment_method) }}</td>
                                    <td>{{ $pembayaran->buyer_name ?? 'N/A' }}</td>
                                    <td>{{ $penjualan->produk->nama_produk ?? 'N/A' }}</td>
                                    <td>{{ $penjualan->jumlah }}</td>
                                    <td>{{ number_format($penjualan->harga_satuan, 0, ',', '.') }}</td>
                                    <td>{{ number_format($penjualan->total, 0, ',', '.') }}</td>
                                    <td>{{ $pembayaran->alamat }}</td>
                                    <td>{{ $pembayaran->jasa_ekspedisi }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center bg-light">
            <span>Total Payments: <strong class="text-danger">{{ $pembayarans->total() }}</strong></span>
            {{ $pembayarans->links() }}
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function () {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#salesTable tbody tr');
        rows.forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.indexOf(filter) > -1 ? '' : 'none';
        });
    });
</script>
@endsection
