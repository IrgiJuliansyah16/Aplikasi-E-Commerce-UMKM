@extends('layouts.frontend')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Keranjang Belanja</h2>


    @if(session('keranjang') && count(session('keranjang')) > 0)
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Produk</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grandTotal = 0;
                @endphp
                @foreach(session('keranjang') as $id => $item)
                    @php
                        $itemTotal = $item['quantity'] * $item['price'];
                        $grandTotal += $itemTotal;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <!-- Use a placeholder image if `gambar` is not available -->
                                <img src="{{ isset($item['gambar']) ? url('fotoproduk/' . $item['gambar']) : 'path/to/placeholder-image.jpg' }}" alt="{{ $item['name'] }}" class="img-thumbnail" style="width: 100px;">
                                <span class="ml-3">{{ $item['name'] }}</span>
                            </div>
                        </td>
                        <td>
                            <form action="{{ route('keranjang.update') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $id }}">
                                <div class="input-group">
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control" style="max-width: 80px;">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </div>
                            </form>
                        </td>
                        <td>Rp{{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($itemTotal, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('keranjang.hapus', $id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-right"><strong>Total Belanja</strong></td>
                    <td>
                        <strong>Rp{{ number_format($grandTotal, 0, ',', '.') }}</strong>
                    </td>
                </tr>
            </tfoot>
        </table>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-success btn-lg">Proceed to Payment</a>
    @else
        <div class="alert alert-info" role="alert">
            Keranjang Anda kosong.
        </div>
    @endif
</div>
@endsection
