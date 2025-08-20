@extends('layouts.frontend')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Pembayaran</h2>

    <!-- Back Button -->
    <a href="{{ route('keranjang.index') }}" class="btn btn-secondary mb-4">Kembali ke Keranjang</a>

    <!-- Payment Information -->
    <div class="alert alert-info">
        <h5>Informasi Pembayaran:</h5>
        <p><strong>Metode Pembayaran:</strong> Pilih metode pembayaran Anda dari pilihan berikut.</p>
        <div id="payment-details" class="mt-3"></div>
    </div>

    <!-- Cart Summary -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Ringkasan Pembelian</h5>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Produk</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $grandTotal = 0;
                    @endphp
                    @foreach($produk as $item)
                        @php
                            $cartItem = $keranjang[$item->id] ?? ['quantity' => 0, 'price' => 0];
                            $quantity = $cartItem['quantity'] ?? 0;
                            $price = $cartItem['price'] ?? 0;
                            $itemTotal = $quantity * $price;
                            $grandTotal += $itemTotal;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ isset($item->gambar) ? url('fotoproduk/' . $item->gambar) : asset('path/to/placeholder-image.jpg') }}" alt="{{ $item->name }}" class="img-thumbnail" style="width: 100px;">
                                </div>
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $quantity }}</td>
                            <td>Rp{{ number_format($price, 0, ',', '.') }}</td>
                            <td>Rp{{ number_format($itemTotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right"><strong>Total Belanja</strong></td>
                        <td><strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
                    </tr>
                </tfoot>
            </table>

            <!-- Payment Form -->
            <form id="payment-form" action="{{ route('pembayaran.bayar') }}" method="POST">
                @csrf

                <!-- Payment Method Selection -->
                <div class="form-group">
                    <label for="payment_method"><strong>Pilih Metode Pembayaran</strong></label>
                    <select name="payment_method" id="payment_method" class="form-control" onchange="updatePaymentDetails()">
                        <option value="bank_transfer">Transfer Bank</option>
                        <option value="credit_card">Kartu Kredit</option>
                        <option value="e_wallet">E-Wallet</option>
                    </select>
                </div>

                <!-- Jasa Ekspedisi -->
                <div class="form-group mt-3">
                    <label for="jasa_ekspedisi"><strong>Pilih Jasa Ekspedisi</strong></label>
                    <select name="jasa_ekspedisi" id="jasa_ekspedisi" class="form-control" required>
                        <option value="">Pilih Jasa Ekspedisi</option>
                        <option value="jne">JNE</option>
                        <option value="jnt">J&T</option>
                        <option value="pos">POS Indonesia</option>
                    </select>
                </div>

                <!-- Buyer Account Number -->
                <div class="form-group mt-3">
                    <label for="buyer_account"><strong>Nomor Rekening Pembeli</strong></label>
                    <input type="text" name="buyer_account" id="buyer_account" class="form-control" placeholder="Masukkan nomor rekening Anda" required>
                </div>

                <!-- Destination Account Details -->
                <div class="form-group mt-3" id="destination-account-group" style="display: none;">
                    <label for="destination_account"><strong>Nomor Rekening Tujuan</strong></label>
                    <input type="text" name="destination_account" id="destination_account" class="form-control" placeholder="Masukkan nomor rekening tujuan" required>
                </div>

                <div class="form-group mt-3" id="destination-bank-group" style="display: none;">
                    <label for="destination_bank"><strong>Bank Tujuan</strong></label>
                    <select name="bank" id="destination_bank" class="form-control" required>
                        <option value="">Pilih Bank</option>
                        <option value="bca">BCA</option>
                        <option value="mandiri">Mandiri</option>
                        <option value="bni">BNI</option>
                    </select>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="form-group mt-3">
                    <label for="alamat"><strong>Alamat Pengiriman</strong></label>
                    <textarea name="alamat" id="alamat" class="form-control" placeholder="Masukkan alamat pengiriman" required></textarea>
                </div>

                <!-- Pesan untuk Penjual -->
                <div class="form-group mt-3">
                    <label for="pesan_untuk_penjual"><strong>Pesan untuk Penjual (Opsional)</strong></label>
                    <textarea name="pesan_untuk_penjual" id="pesan_untuk_penjual" class="form-control" placeholder="Tulis pesan untuk penjual (opsional)"></textarea>
                </div>

                <button type="submit" class="btn btn-success btn-lg mt-3" id="pay-button">Bayar Sekarang</button>
            </form>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="confirmationModalLabel">Konfirmasi Pembayaran</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-check-circle fa-3x text-success"></i>
                </div>
                <p>Terima kasih! Pembayaran Anda telah berhasil.</p>
                <p><strong>Detail Pembayaran:</strong></p>
                <ul class="list-unstyled">
                    <li><strong>Metode Pembayaran:</strong> <span id="modal-payment-method"></span></li>
                    <li><strong>Nomor Rekening Pembeli:</strong> <span id="modal-buyer-account"></span></li>
                    <li><strong>Nomor Rekening Tujuan:</strong> <span id="modal-destination-account"></span></li>
                    <li><strong>Bank Tujuan:</strong> <span id="modal-destination-bank"></span></li>
                    <li><strong>Jasa Ekspedisi:</strong> <span id="modal-jasa-ekspedisi"></span></li>
                    <li><strong>Alamat Pengiriman:</strong> <span id="modal-alamat"></span></li>
                    <li><strong>Pesan untuk Penjual:</strong> <span id="modal-pesan-penjual"></span></li>
                </ul>
                <div class="mt-4">
                    <strong>Terima kasih atas kepercayaan Anda!</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="confirm-payment">Konfirmasi Pembayaran</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('payment-form').addEventListener('submit', function (event) {
        event.preventDefault(); // Prevent the default form submission

        // Gather payment details
        var paymentMethod = document.getElementById('payment_method').value;
        var buyerAccount = document.getElementById('buyer_account').value;
        var destinationAccount = document.getElementById('destination_account').value;
        var destinationBank = document.getElementById('destination_bank').value;
        var jasaEkspedisi = document.getElementById('jasa_ekspedisi').value;
        var alamat = document.getElementById('alamat').value;
        var pesanPenjual = document.getElementById('pesan_untuk_penjual').value;

        // Update modal content
        document.getElementById('modal-payment-method').innerText = paymentMethod;
        document.getElementById('modal-buyer-account').innerText = buyerAccount;
        document.getElementById('modal-destination-account').innerText = destinationAccount;
        document.getElementById('modal-destination-bank').innerText = destinationBank;
        document.getElementById('modal-jasa-ekspedisi').innerText = jasaEkspedisi;
        document.getElementById('modal-alamat').innerText = alamat;
        document.getElementById('modal-pesan-penjual').innerText = pesanPenjual;

        // Show confirmation modal
        $('#confirmationModal').modal('show');
    });

    document.getElementById('confirm-payment').addEventListener('click', function () {
        $('#confirmationModal').modal('hide');
        document.getElementById('payment-form').submit(); // Submit the form after confirmation
    });

    // Function to update payment details dynamically
    function updatePaymentDetails() {
        var selectedMethod = document.getElementById('payment_method').value;
        var detailsDiv = document.getElementById('payment-details');

        switch (selectedMethod) {
            case 'bank_transfer':
                detailsDiv.innerHTML = 'Silakan transfer ke rekening yang akan diberikan.';
                document.getElementById('destination-account-group').style.display = 'block';
                document.getElementById('destination-bank-group').style.display = 'block';
                break;
            case 'credit_card':
                detailsDiv.innerHTML = 'Masukkan informasi kartu kredit Anda.';
                document.getElementById('destination-account-group').style.display = 'none';
                document.getElementById('destination-bank-group').style.display = 'none';
                break;
            case 'e_wallet':
                detailsDiv.innerHTML = 'Masukkan informasi akun e-wallet Anda.';
                document.getElementById('destination-account-group').style.display = 'none';
                document.getElementById('destination-bank-group').style.display = 'none';
                break;
            default:
                detailsDiv.innerHTML = '';
                document.getElementById('destination-account-group').style.display = 'none';
                document.getElementById('destination-bank-group').style.display = 'none';
                break;
        }
    }
</script>
@endsection
