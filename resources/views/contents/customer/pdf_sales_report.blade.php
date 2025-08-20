<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Report</title>
    <style>
        @page {
            margin: 20px;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            color: #2c3e50;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 18px;
        }

        h3 {
            margin-top: 30px;
            font-size: 14px;
            color: #34495e;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            page-break-inside: auto;
        }

        th, td {
            border: 1px solid #aaa;
            padding: 5px 6px;
            font-size: 10px;
            vertical-align: top;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-weight: bold;
            font-size: 12px;
        }

        .pembayaran-block {
            page-break-inside: avoid;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

    <h1>Payment Report</h1>

    @php $grandTotal = 0; @endphp

    @foreach($pembayarans as $pembayaran)
        <div class="pembayaran-block">
            <h3>Payment ID: {{ $pembayaran->id }} | Date: {{ $pembayaran->created_at->format('d-m-Y H:i:s') }}</h3>

            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Address</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Total</th>
                        <th>Payment Method</th>
                        <th>Shipping Service</th>
                        <th>Message</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pembayaran->penjualans as $penjualan)
                        @php $grandTotal += $penjualan->total; @endphp
                        <tr>
                            <td>{{ $penjualan->produk->nama_produk ?? '-' }}</td>
                            <td>{{ $penjualan->produk->kategori->nama_kategori ?? '-' }}</td>
                            <td>{{ $penjualan->alamat ?? '-' }}</td>
                            <td>{{ $penjualan->jumlah }}</td>
                            <td>Rp{{ number_format($penjualan->harga_satuan, 2, ',', '.') }}</td>
                            <td>Rp{{ number_format($penjualan->total, 2, ',', '.') }}</td>
                            <td>{{ ucfirst($penjualan->payment_method ?? '-') }}</td>
                            <td>{{ $penjualan->jasa_ekspedisi ?? '-' }}</td>
                            <td>{{ $penjualan->pesan_untuk_penjual ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <div class="footer">
        Grand Total: Rp{{ number_format($grandTotal, 2, ',', '.') }}
    </div>

</body>
</html>
