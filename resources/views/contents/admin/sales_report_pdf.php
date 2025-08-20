<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 10px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
            font-size: 12px; /* Smaller font size to reduce space */
        }
        th {
            background-color: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }
        
        /* Styles for printing */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            h1 {
                font-size: 18px;
                margin-bottom: 10px;
            }
            table {
                border: 1px solid #000;
            }
            th, td {
                border: 1px solid #000;
                padding: 6px;
            }
            th {
                background-color: #2980b9;
            }
            .footer {
                display: none; /* Hide footer when printing */
            }

            /* Prevent page breaks inside the table rows */
            tr, thead, tbody {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <h1>Sales Report</h1>
    
    <table>
        <thead>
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
            @foreach($penjualans as $penjualan)
                <tr>
                    <td>{{ $penjualan->id }}</td>
                    <td>{{ $penjualan->produk->nama_produk }}</td>
                    <td>{{ $penjualan->alamat ?: 'Address not available' }}</td> <!-- Show address data, if empty show default -->
                    <td>{{ $penjualan->produk->kategori->nama_kategori }}</td>
                    <td>{{ $penjualan->jumlah }}</td>
                    <td>{{ number_format($penjualan->harga_satuan, 2, ',', '.') }}</td>
                    <td>{{ number_format($penjualan->total, 2, ',', '.') }}</td>
                    <td>{{ ucfirst($penjualan->payment_method) }}</td>
                    <td>{{ $penjualan->jasa_ekspedisi ?: 'Shipping service not available' }}</td>
                    <td>{{ $penjualan->pesan_untuk_penjual ?: 'No message for seller' }}</td>
                    <td>{{ $penjualan->created_at->format('d-m-Y H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        Total Sales: {{ number_format($penjualans->sum('total'), 2, ',', '.') }}
    </div>
</body>
</html>
