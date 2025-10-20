@extends('front.layout.layout')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4" style="color:#222;">{{ $brand->name }} Products</h2>
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="featured-product-card h-100">
                    <a href="{{ url('product/' . $product->id) }}">
                        <img src="{{ asset('front/images/products/' . ($product->main_image ?? 'default.jpg')) }}" class="card-img-top w-100" alt="{{ $product->product_name }}">
                    </a>
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-2">{{ $product->product_name }}</h5>
                        <div class="mb-2">
                            <span class="price">₹{{ $product->final_price }}</span>
                            @if($product->product_price > $product->final_price)
                                <span class="old-price">₹{{ $product->product_price }}</span>
                            @endif
                            @if($product->product_discount > 0)
                                <span class="badge bg-success ms-2">{{ $product->product_discount }}% OFF</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ url('product/' . $product->id) }}" class="text-decoration-none">
                                <i class="fa fa-eye"></i> View Detail
                            </a>
                            <a href="{{ url('cart/add/' . $product->id) }}" class="text-decoration-none">
                                <i class="fa fa-shopping-cart"></i> Add To Cart
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">No products found for this brand.</div>
        @endforelse
    </div>
</div>
@endsection
