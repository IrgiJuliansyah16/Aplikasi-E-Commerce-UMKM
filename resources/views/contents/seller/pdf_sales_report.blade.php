<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 20px;
            background: #fff;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .actions {
            text-align: right;
            margin-bottom: 10px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            margin-left: 8px;
            cursor: pointer;
        }

        .btn-print {
            background-color: #2c3e50;
            color: #fff;
        }

        .btn-export {
            background-color: #27ae60;
            color: #fff;
        }

        .search-input {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-right: 8px;
            width: 200px;
        }

        .table-wrapper {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            table-layout: fixed;
            word-wrap: break-word;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            font-size: 12px;
            text-align: left;
            white-space: normal;
        }

        th {
            background-color: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .footer {
            text-align: right;
            font-weight: bold;
            margin-top: 30px;
            font-size: 14px;
            color: #c0392b;
        }

        @media print {
            html, body {
                margin: 0;
                padding: 0;
                font-size: 9px;
                width: 100%;
                overflow-x: visible;
            }

            .actions,
            .search-input {
                display: none !important;
            }

            .table-wrapper {
                overflow: visible !important;
            }

            table {
                font-size: 9px;
                table-layout: fixed;
                word-wrap: break-word;
                width: 100%;
            }

            th, td {
                border: 1px solid #000;
                padding: 5px;
            }

            th {
                background-color: #2980b9 !important;
                color: white !important;
            }

            tr, thead, tbody {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
        }
    </style>
</head>

<body>

    <h1>Laporan Penjualan</h1>

    <div class="actions">
        <input type="text" class="search-input" id="searchInput" placeholder="Cari data...">
        <button class="btn btn-print" onclick="window.print()">Cetak</button>
        <button class="btn btn-export" onclick="exportToExcel()">Export Excel</button>
    </div>

    <div class="table-wrapper">
        <table id="salesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Alamat</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Rek. Pembeli</th>
                    <th>Rek. Tujuan</th>
                    <th>Ekspedisi</th>
                    <th>Pesan</th>
                    <th>Bank</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualans as $penjualan)
                    <tr>
                        <td>{{ $penjualan->id }}</td>
                        <td>{{ $penjualan->produk->nama_produk ?? '-' }}</td>
                        <td>{{ $penjualan->alamat ?? '-' }}</td>
                        <td>{{ $penjualan->produk->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $penjualan->jumlah }}</td>
                        <td>Rp{{ number_format($penjualan->harga_satuan, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($penjualan->total, 0, ',', '.') }}</td>
                        <td>{{ ucfirst($penjualan->payment_method) }}</td>
                        <td>{{ $penjualan->jasa_ekspedisi ?? '-' }}</td>
                        <td>{{ $penjualan->pesan_untuk_penjual ?? '-' }}</td>
                        <td>{{ $penjualan->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Total Penjualan: Rp{{ number_format($penjualans->sum('total'), 0, ',', '.') }}
    </div>

    <script>
        // Filter search
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#salesTable tbody tr');
            rows.forEach(row => {
                const match = Array.from(row.cells).some(td =>
                    td.textContent.toLowerCase().includes(searchTerm)
                );
                row.style.display = match ? '' : 'none';
            });
        });

        // Export to Excel (CSV)
        function exportToExcel() {
            const table = document.getElementById("salesTable");
            let csv = [];
            const rows = table.querySelectorAll("tr");
            for (let row of rows) {
                let cols = row.querySelectorAll("th, td");
                let rowData = Array.from(cols).map(col => `"${col.innerText}"`).join(",");
                csv.push(rowData);
            }
            const blob = new Blob([csv.join("\n")], { type: "text/csv" });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.setAttribute("href", url);
            a.setAttribute("download", "laporan_penjualan.csv");
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }
    </script>

</body>
</html>
