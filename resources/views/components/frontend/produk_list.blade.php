<div class="d-none d-lg-block">
    <div class="row">
        @foreach($produk as $r)
        <div class="col-sm-3 mb-3 d-none d-lg-block">
            @include('components.frontend.produk_card', ['produk' => $r])
        </div>  
        @endforeach
    </div>
</div>
<div class="d-lg-none">
    <div class="row">
        @foreach($produk as $r)
        <div class="col-6 mb-3 d-lg-none">
            @include('components.frontend.produk_card', ['produk' => $r])
        </div>  
        @endforeach
    </div>  
</div>
