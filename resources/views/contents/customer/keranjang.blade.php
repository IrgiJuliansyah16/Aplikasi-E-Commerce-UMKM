@extends('layouts.dashboard')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f5f7fa;
        margin-bottom: 120px;
    }

    .cart-section {
        padding: 40px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    h2, h4 {
        font-weight: 600;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        transition: 0.3s ease;
    }

    .table thead {
        background: linear-gradient(45deg, #0d6efd, #0dcaf0);
        color: #fff;
    }

    .table tbody tr:hover {
        background: #f1f1f1;
        transition: 0.2s;
    }

    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .img-thumbnail {
        border-radius: 8px;
    }

    .form-check-label {
        font-size: 0.95rem;
    }

    .shadow-sm {
        transition: all 0.3s;
    }

    .shadow-sm:hover {
        transform: scale(1.02);
    }

    .btn-update, .btn-delete {
        transition: 0.3s ease;
    }

    .btn-update:hover, .btn-delete:hover {
        transform: scale(1.1);
    }

    .alert-info {
        border: 2px dashed #0d6efd;
        background: #e7f1ff;
    }
</style>

<div class="container mt-5 mb-5">
    <div class="cart-section">
        <h2 class="mb-4"><i class="fas fa-shopping-cart text-success me-2"></i>Shopping Cart</h2>

        @if(isset($cartByToko) && count($cartByToko) > 0)
            <!-- PAYMENT FORM -->
            <form action="{{ route('pembayaran.index') }}" method="GET" id="payment-selection-form">
                <div class="mb-4">
                    <label class="form-label fs-5 fw-semibold">🛍 Select Products to Pay:</label>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="selectAllProducts" />
                        <label class="form-check-label fw-medium text-primary" for="selectAllProducts">Select All Products</label>
                    </div>

                    @foreach($cartByToko as $tokoId => $items)
                        <div class="border rounded p-4 mb-4 bg-light">
                            <h5 class="mb-3">
                                <i class="fas fa-store text-secondary me-2"></i>{{ $storeNames[$tokoId] ?? 'Store Name Unknown' }}
                            </h5>

                            <div class="row">
                                @foreach($items as $productId => $item)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="card h-100 shadow-sm border-0">
                                            <div class="card-body d-flex align-items-start">
                                                <div class="form-check me-3">
                                                    <input class="form-check-input product-checkbox" type="checkbox" name="product_ids[]" value="{{ $productId }}" id="product_{{ $productId }}" checked>
                                                </div>
                                                <div>
                                                    <label class="form-check-label fw-semibold" for="product_{{ $productId }}">
                                                        {{ $item['name'] }}<br>
                                                        <small class="text-muted">{{ $item['quantity'] }} x Rp{{ number_format($item['price'], 0, ',', '.') }}</small>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success btn-lg shadow-sm px-5 py-3">
                        <i class="fas fa-credit-card me-2"></i>Proceed to Payment
                    </button>
                </div>
            </form>

            <script>
                // Select all products with smooth toggle
                const selectAll = document.getElementById('selectAllProducts');
                if (selectAll) {
                    selectAll.addEventListener('change', function () {
                        const checkboxes = document.querySelectorAll('.product-checkbox');
                        checkboxes.forEach(cb => {
                            cb.checked = selectAll.checked;
                            cb.parentElement.parentElement.parentElement.classList.toggle('bg-light', cb.checked);
                        });
                    });
                }

                // Highlight selected products
                document.querySelectorAll('.product-checkbox').forEach(cb => {
                    cb.addEventListener('change', function () {
                        this.parentElement.parentElement.parentElement.classList.toggle('bg-light', this.checked);
                    });
                });
            </script>

            <!-- PRODUCTS TABLE PER STORE -->
            @foreach($cartByToko as $tokoId => $items)
                <h4 class="mt-5 mb-3"><i class="fas fa-store me-2 text-primary"></i>{{ $storeNames[$tokoId] ?? 'Store Name Unknown' }}</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle bg-white shadow-sm rounded">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $grandTotal = 0; @endphp
                            @foreach($items as $id => $item)
                                @php
                                    $itemTotal = $item['quantity'] * $item['price'];
                                    $grandTotal += $itemTotal;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ isset($item['gambar']) ? url('fotoproduk/' . $item['gambar']) : url('placeholder-image.jpg') }}"
                                                 alt="{{ $item['name'] }}" 
                                                 class="img-thumbnail me-3"
                                                 style="width: 100px; height: 100px; object-fit: cover;">
                                            <div><strong>{{ $item['name'] }}</strong></div>
                                        </div>
                                    </td>
                                    <td>
                                        <form action="{{ route('keranjang.update') }}" method="POST" class="d-flex form-update">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control me-2" style="max-width: 80px;">
                                            <button type="submit" class="btn btn-sm btn-primary btn-update" title="Update">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td>Rp{{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($itemTotal, 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('keranjang.hapus', $id) }}" method="POST" class="form-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endforeach
        @else
            <div class="alert alert-info text-center p-4">
                <h5><i class="fas fa-info-circle me-2"></i>Your cart is still empty</h5>
                <a href="{{ route('customer.home') }}" class="btn btn-outline-primary mt-3">
                    <i class="fas fa-store me-1"></i> Start Shopping Now
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    // Spinner on quantity update
    document.querySelectorAll('.form-update').forEach(form => {
        form.addEventListener('submit', function () {
            const button = form.querySelector('.btn-update');
            button.classList.add('btn-loading');
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        });
    });

    // Spinner on delete
    document.querySelectorAll('.form-delete').forEach(form => {
        form.addEventListener('submit', function () {
            const button = form.querySelector('.btn-delete');
            button.classList.add('btn-loading');
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        });
    });

    // Select all products with smooth toggle
    const selectAll = document.getElementById('selectAllProducts');
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.product-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = selectAll.checked;
                cb.parentElement.parentElement.parentElement.classList.toggle('bg-light', cb.checked);
            });
        });
    }

    // Highlight selected products
    document.querySelectorAll('.product-checkbox').forEach(cb => {
        cb.addEventListener('change', function () {
            this.parentElement.parentElement.parentElement.classList.toggle('bg-light', this.checked);
        });
    });
</script>
@endsection
