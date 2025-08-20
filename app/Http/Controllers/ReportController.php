<?php

namespace App\Http\Controllers;

use App\Models\Penjualan; // Pastikan ini adalah model yang sesuai
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function showSalesReport()
    {
        // Mengambil data penjualan dengan relasi yang sesuai
        $penjualans = Penjualan::with(['produk', 'produk.kategori']) // Memastikan relasi ini sesuai dengan model Anda
            ->paginate(10); // Menggunakan pagination

        // Mengirim data ke view
        return view('contents.admin.sales_report', compact('penjualans'));
    }
}

