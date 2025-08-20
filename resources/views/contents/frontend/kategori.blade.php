@extends('layouts.frontend')
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-sm-9 mx-auto">
            <h4 class="mb-4"><b>{{ $title }}</b></h4>
            @foreach($storesWithProducts as $store)
                <div class="store-section mb-5">
                    @include('components.frontend.produk_list_by_store', ['produk' => $store->produk_in_category])
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
@section('javascript')

@endsection
