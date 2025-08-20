@extends('layouts.frontend')

@php
    use App\Models\Produk; // Ensure the correct namespace for your model
@endphp

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Pembayaran Berhasil</h2>

    <div class="alert alert-success">
        Terima kasih, pembayaran Anda telah berhasil diproses.
    </div>

    <h4>Rincian Pembayaran:</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Produk</th>
                <th>Quantity</th>
                <th>Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grandTotal = 0;
            @endphp

            @if(count($keranjang) === 0)
                <tr>
                    <td colspan="5" class="text-center">Tidak ada produk dalam keranjang.</td>
                </tr>
            @else
                @foreach($keranjang as $productId => $productData)
                    @php
                        $produk = Produk::find($productId); // Get the product details from the database
                        $itemTotal = $productData['quantity'] * $produk->harga_jual;
                        $grandTotal += $itemTotal;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ isset($produk->gambar) ? url('fotoproduk/' . $produk->gambar) : 'path/to/placeholder-image.jpg' }}" 
                                     alt="{{ $produk->name }}" class="img-thumbnail" style="width: 100px;">
                            </div>
                        </td>
                        <td>{{ $produk->name }}</td>
                        <td>{{ $productData['quantity'] }}</td>
                        <td>Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($itemTotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>Total Belanja</strong></td>
                <td><strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <!-- Payment Details -->
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">Detail Pembayaran</h5>
            <p><strong>Metode Pembayaran:</strong> {{ $paymentMethod }}</p>
            <p><strong>Nomor Rekening Pengirim:</strong> {{ $buyerAccount }}</p>
            <p><strong>Nomor Rekening Tujuan:</strong> {{ $destinationAccount }}</p>
            <p><strong>Bank Tujuan:</strong> {{ $bank }}</p>
            <p><strong>Jasa Ekspedisi:</strong> {{ $jasaEkspedisi }}</p>
            <p><strong>Alamat Pengiriman:</strong> {{ $alamat }}</p>
            <p><strong>Pesan untuk Penjual:</strong> {{ $pesanUntukPenjual }}</p>
        </div>
    </div>

    <a href="#" onclick="window.print();" class="btn btn-secondary mt-4">Cetak Bukti Pembayaran</a>
</div>
@endsection
