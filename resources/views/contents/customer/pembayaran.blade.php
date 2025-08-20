@extends('layouts.dashboard')

@section('content')

<style>
    body {
        background: #f5f8fb;
    }

    h2, h5 {
        font-weight: 600;
    }

    .alert-info {
        background: #e7f3fe;
        border-left: 4px solid #0d6efd;
    }

    .btn {
        border-radius: 50px;
    }

    .btn-lg {
        padding: 12px 30px;
    }

    .card {
        border-radius: 12px;
    }

    .card-title {
        font-weight: 600;
    }

    table {
        border-radius: 8px;
        overflow: hidden;
    }

    .table th {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        color: #fff;
    }

    .table tbody tr:hover {
        background: #f9f9f9;
        transition: 0.2s;
    }

    .form-label strong {
        font-weight: 600;
    }

    .img-thumbnail {
        border-radius: 8px;
    }

    #payment-details {
        background: #f8f9fa;
        padding: 10px 15px;
        border-radius: 6px;
    }
</style>

<div class="container mt-5 mb-5">
    <h2 class="mb-4"><i class="fas fa-wallet text-success me-2"></i>Checkout Payment</h2>

    @if(session('failed'))
        <div class="alert alert-danger">
            {{ session('failed') }}
        </div>
    @endif

    <a href="{{ route('customer.keranjang') }}" class="btn btn-outline-primary mb-4">
        <i class="fas fa-arrow-left me-1"></i> Back to Cart
    </a>

    <div class="alert alert-info">
        <h5>💳 Payment Information</h5>
        <p>Please select your preferred payment method below.</p>
        <div id="payment-details" class="mt-2"></div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-4">🧾 Purchase Summary</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach($produk as $item)
                            @php
                                $cartItem = $keranjang[$item->id] ?? null;
                                if ($cartItem) {
                                    $quantity = $cartItem['quantity'] ?? 0;
                                    $price = $cartItem['price'] ?? 0;
                                } else {
                                    $quantity = 1;
                                    $price = $item->harga_jual;
                                }
                                $itemTotal = $quantity * $price;
                                $grandTotal += $itemTotal;
                            @endphp
                            <tr>
                                <td>
                                    <img src="{{ isset($item->gambar) ? url('fotoproduk/' . $item->gambar) : asset('path/to/placeholder-image.jpg') }}"
                                        alt="{{ $item->nama_produk }}" class="img-thumbnail" style="width: 100px;">
                                </td>
                                <td><strong>{{ $item->nama_produk }}</strong></td>
                                <td>{{ $quantity }}</td>
                                <td>Rp{{ number_format($price, 0, ',', '.') }}</td>
                                <td>Rp{{ number_format($itemTotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total Purchase</td>
                            <td class="fw-bold">Rp{{ number_format($grandTotal, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <form id="payment-form" action="{{ route('pembayaran.bayar') }}" method="POST" class="mt-4">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6">
                        <label for="payment_method" class="form-label">
                            💳 <strong>Payment Method</strong>
                        </label>
                        <select name="payment_method" id="payment_method" class="form-select" onchange="updatePaymentDetails()" required>
                            <option value="">-- Select Payment Method --</option>
                            <option value="bank_transfer">🏦 Bank Transfer</option>
                            <option value="credit_card">💳 Credit Card</option>
                            <option value="e_wallet">📱 E-Wallet</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="buyer_name" class="form-label">👤 <strong>Buyer Name</strong></label>
                        <input type="text" name="buyer_name" id="buyer_name" class="form-control"
                            placeholder="Example: Dinda Arifani" required>
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="form-label">📍 <strong>Shipping Address</strong></label>
                        <textarea name="alamat" id="alamat" class="form-control" rows="3"
                            placeholder="Jl. Mawar No.12, Bandung" required></textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="jasa_ekspedisi" class="form-label">🚚 <strong>Shipping Service</strong></label>
                        <select name="jasa_ekspedisi" id="jasa_ekspedisi" class="form-select" required>
                            <option value="">-- Select Shipping --</option>
                            <option value="JNE">JNE</option>
                            <option value="J&T">J&T</option>
                            <option value="SiCepat">SiCepat</option>
                            <option value="Ninja">Ninja Express</option>
                            <option value="Pos">Gojek</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label for="pesan_untuk_penjual" class="form-label">💬 <strong>Message for Seller</strong> (Optional)</label>
                        <textarea name="pesan_untuk_penjual" id="pesan_untuk_penjual" class="form-control" rows="2"
                            placeholder="Example: Please wrap it carefully!"></textarea>
                    </div>

                    <div class="col-12 text-end">
                        @if($outOfStock)
                            <button type="button" class="btn btn-secondary btn-lg mt-3" disabled>Out of Stock</button>
                        @else
                            <button type="button" id="pay-button" class="btn btn-success btn-lg mt-3 shadow">
                                💰 Pay Now
                            </button>
                        @endif
                        <div id="result-json" class="mt-3 small text-muted"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        const method = document.getElementById('payment_method').value;
        if (method === 'cod') {
            document.getElementById('payment-form').submit();
            return;
        }

        const productIds = [];
        @foreach($produk as $item)
            productIds.push({{ $item->id }});
        @endforeach

        const alamat = document.getElementById('alamat').value.trim();
        const jasaEkspedisi = document.getElementById('jasa_ekspedisi').value.trim();
        const pesanUntukPenjual = document.getElementById('pesan_untuk_penjual').value.trim();

        if (!alamat || !jasaEkspedisi) {
            alert('Please complete the address and shipping service.');
            return;
        }

        fetch("{{ route('pembayaran.generate_snap_token') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                product_ids: productIds,
                alamat: alamat,
                jasa_ekspedisi: jasaEkspedisi,
                pesan_untuk_penjual: pesanUntukPenjual
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.snap_token) {
                snap.pay(data.snap_token, {
                    onSuccess: function (result) {
                        document.getElementById('result-json').innerText = JSON.stringify(result, null, 2);
                        window.location.href = "{{ route('pembayaran.sukses') }}";
                    },
                    onPending: function (result) {
                        document.getElementById('result-json').innerText = JSON.stringify(result, null, 2);
                        window.location.href = "{{ route('pembayaran.sukses') }}";
                    },
                    onError: function (result) {
                        alert('Payment failed: ' + result.status_message);
                        console.error(result);
                    },
                    onClose: function () {
                        alert('You closed the payment popup without completing the payment.');
                    }
                });
            } else {
                alert('Failed to get Snap Token.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while processing the payment.');
        });
    });

    function updatePaymentDetails() {
        const method = document.getElementById('payment_method').value;
        const detailsDiv = document.getElementById('payment-details');

        const detailsMap = {
            cod: 'You will pay directly to the courier upon delivery.',
            bank_transfer: 'You will be redirected to the Midtrans payment page for bank transfer.',
            credit_card: 'You will be redirected to the Midtrans payment page for credit card payment.',
            e_wallet: 'You will be redirected to the Midtrans payment page for e-wallet payment.'
        };

        detailsDiv.innerHTML = detailsMap[method] || '';
    }
</script>
@endsection
