@extends('layouts.dashboard')

@php
    use App\Models\Produk;
@endphp

@section('content')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        .success-notice {
            animation: fadeInSlide 0.6s ease-out forwards;
            border-left: 5px solid #28a745;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-radius: 0.5rem;
            position: relative;
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.2);
            padding: 1.5rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        @keyframes fadeInSlide {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-icon i {
            animation: pop 0.8s ease-in-out forwards;
            color: #28a745;
            font-size: 2.5rem;
        }

        @keyframes pop {
            0% { transform: scale(0.5); opacity: 0; }
            60% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(1); }
        }

        .table th,
        .table td {
            vertical-align: middle;
            padding: 1rem 1.5rem;
        }

        .img-product {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 0.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }
        .img-product:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .payment-details li strong {
            width: 180px;
            display: inline-block;
            color: #155724;
        }

        .btn-print {
            transition: all 0.3s ease;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            background-color: #28a745;
            color: white;
            border: none;
            box-shadow: 0 4px 8px rgba(40, 167, 69, 0.3);
        }
        .btn-print:hover {
            background-color: #218838;
            color: white;
            box-shadow: 0 6px 12px rgba(33, 136, 56, 0.4);
        }

        .btn-print:hover {
            transform: scale(1.02);
            background-color: #343a40;
            color: #fff;
        }
    </style>

    <div class="container mt-5">

        <!-- Notification -->
        <div class="d-flex justify-content-center mb-4">
            <div id="successNotice" class="alert success-notice px-5 py-4 shadow-sm w-100 text-center position-relative">
                <button type="button" class="btn-close position-absolute top-0 end-0 mt-3 me-3" aria-label="Close"></button>
                <h4 class="mb-2 text-success animate-icon">
                    <i class="fas fa-circle-check me-2"></i> Payment Successful
                </h4>
                <p class="mb-0 text-muted">Thank you, your payment has been successfully processed.</p>
            </div>
        </div>

        <!-- Product Details Table -->
        <h4 class="mb-3 text-dark"><i class="fas fa-receipt me-2 text-success"></i>Purchase Details</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover shadow-sm">
                <thead class="table-secondary text-center">
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp

                    @forelse($keranjang as $productId => $productData)
                        @php
                            $produk = Produk::find($productId);
                            $itemTotal = $productData['quantity'] * $produk->harga_jual;
                            $grandTotal += $itemTotal;
                        @endphp
                        <tr class="text-center">
                            <td>
                                <img src="{{ $produk->gambar ? url('fotoproduk/' . $produk->gambar) : url('placeholder-image.jpg') }}"
                                    alt="{{ $produk->nama_produk }}" class="img-product">
                            </td>
                            <td>{{ $produk->nama_produk }}</td>
                            <td>{{ $productData['quantity'] }}</td>
                            <td>Rp{{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-success fw-bold">Rp{{ number_format($itemTotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No products in the cart.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-end fw-semibold">Total Purchase:</td>
                        <td class="text-success fw-bold fs-5">Rp{{ number_format($grandTotal, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Payment Details -->
        <div class="card mt-5 border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3 text-primary"><i class="fas fa-credit-card me-2"></i>Payment Details</h5>
                <ul class="list-group list-group-flush payment-details">
                    <li class="list-group-item"><strong>Payment Method:</strong> {{ $paymentMethod }}</li>
                    <li class="list-group-item"><strong>Shipping Service:</strong> {{ $jasaEkspedisi }}</li>
                    <li class="list-group-item"><strong>Shipping Address:</strong> {{ $alamat }}</li>
                    <li class="list-group-item"><strong>Message to Seller:</strong> {{ $pesanUntukPenjual ?? '-' }}</li>
                </ul>
            </div>
        </div>

        <!-- Print Button -->
        <div class="text-end mt-4">
            <a href="#" onclick="window.print();" class="btn btn-outline-dark btn-print">
                <i class="fas fa-print me-2"></i>Print Payment Receipt
            </a>
        </div>

    </div>

    <script>
        // Notification close animation
        const notice = document.getElementById('successNotice');
        const closeBtn = notice.querySelector('.btn-close');

        closeBtn.addEventListener('click', () => {
            notice.style.transition = 'all 0.5s ease';
            notice.style.opacity = '0';
            notice.style.transform = 'translateY(-20px)';
            setTimeout(() => notice.remove(), 500);
        });

        // Auto hide after 5 seconds
        setTimeout(() => {
            if (notice) {
                notice.style.transition = 'all 0.5s ease';
                notice.style.opacity = '0';
                notice.style.transform = 'translateY(-20px)';
                setTimeout(() => notice.remove(), 500);
            }
        }, 5000);
    </script>
@endsection
