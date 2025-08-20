@extends('layouts.apps')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<style>
    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .table th, .table td {
        vertical-align: middle;
        font-size: 14px;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f5f9;
        transition: 0.2s;
    }

    .badge-info {
        background-color: #0d6efd;
    }

    .search-input {
        max-width: 300px;
    }

    .total-summary {
        font-size: 1.1rem;
        font-weight: 600;
    }

    .highlight {
        background: #e7f3ff !important;
    }
</style>

<div class="container mt-5">
    <h1 class="mb-4 text-center text-primary"><i class="fas fa-file-invoice-dollar"></i> Sales Report</h1>

    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Sales Data</h5>
            <div class="d-flex align-items-center gap-2">
                <input type="text" id="searchInput" class="form-control form-control-sm search-input" placeholder="Search...">
                <a href="{{ route('seller.sales.report.export') }}" class="btn btn-light btn-sm"><i class="fas fa-print"></i> Print</a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0" id="salesTable">
                    <thead class="table-light">
                        <tr>
                            <th onclick="sortTable(0)">ID</th>
                            <th>Product</th>
                            <th>Address</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                            <th>Payment Method</th>
                            <th>Shipping Service</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th style="display:none;">Buyer Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualans as $penjualan)
                            <tr>
                                <td>{{ $penjualan->id }}</td>
                                <td>{{ $penjualan->produk->nama_produk ?? '-' }}</td>
                                <td>{{ $penjualan->alamat ?? '-' }}</td>
                                <td>{{ $penjualan->produk->kategori->nama_kategori ?? '-' }}</td>
                                <td><span class="badge bg-secondary">{{ $penjualan->jumlah }}</span></td>
                                <td>Rp{{ number_format($penjualan->harga_satuan, 0, ',', '.') }}</td>
                                <td class="text-success fw-bold">Rp{{ number_format($penjualan->total, 0, ',', '.') }}</td>
                                <td><span class="badge badge-info">{{ ucfirst($penjualan->payment_method) }}</span></td>
                                <td>{{ $penjualan->jasa_ekspedisi ?? '-' }}</td>
                                <td>{{ $penjualan->pesan_untuk_penjual ?? '-' }}</td>
                                <td style="display:none;">{{ $penjualan->pembayaran->buyer_name ?? '-' }}</td>
                                <td>{{ $penjualan->created_at->format('d-m-Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="text-center text-muted">No sales data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center bg-light">
            <span class="total-summary">
                Total Sales: <span class="text-danger">Rp{{ number_format($penjualans->sum('total'), 0, ',', '.') }}</span>
            </span>
            {{ $penjualans->links() }}
        </div>
    </div>
</div>

<script>
    // Filter Search
    document.getElementById("searchInput").addEventListener("keyup", function () {
        let filter = this.value.toUpperCase();
        let table = document.getElementById("salesTable");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let found = false;
            let td = tr[i].getElementsByTagName("td");

            for (let j = 0; j < td.length; j++) {
                if (td[j] && td[j].innerText.toUpperCase().includes(filter)) {
                    found = true;
                    break;
                }
            }

            tr[i].style.display = found ? "" : "none";
        }
    });

    // Sort Table (Simple for ID Column)
    function sortTable(colIndex) {
        let table = document.getElementById("salesTable");
        let rows = Array.from(table.rows).slice(1);
        let sorted = rows.sort((a, b) => {
            return a.cells[colIndex].innerText - b.cells[colIndex].innerText;
        });

        for (let row of sorted) table.tBodies[0].appendChild(row);
    }
</script>
@endsection
