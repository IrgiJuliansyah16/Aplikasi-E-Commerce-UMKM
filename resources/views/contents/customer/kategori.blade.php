@extends('layouts.dashboard')
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-sm-9 mx-auto">
            <h4 class="mb-4"><b>{{ $title }}</b></h4>

            <form method="GET" action="{{ url()->current() }}" class="mb-4">
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" name="search_product" class="form-control" placeholder="Search Product Name" value="{{ old('search_product', $searchProduct ?? '') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </div>
            </form>

            @if($storesWithProducts->isEmpty())
                <div class="alert alert-warning">No stores or products match your search.</div>
            @else
                @foreach($storesWithProducts as $store)
                    <div class="store-section mb-5">
                        @include('components.customer.produk_list_by_store', ['produk' => $store->produk_in_category])
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
@section('javascript')

@endsection
