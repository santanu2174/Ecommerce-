@extends('front.layout.layout')

@section('content')
<style>
    .subcategory-card {
        border-radius: 12px;
        transition: box-shadow 0.2s;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        border: 1px solid #eee;
    }
    .subcategory-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.13);
        border-color: #b3e5fc;
    }
    .subcategory-img {
        border-radius: 12px 12px 0 0;
        background: #f8f9fa;
        object-fit: cover;
        height: 140px;
        width: 100%;
    }
    .subcategory-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        color: #222;
    }
    .discount-badge {
        display: inline-block;
        background: linear-gradient(90deg,#43e97b 0,#38f9d7 100%);
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        padding: 4px 12px;
        font-size: 0.95rem;
        margin-top: 6px;
        box-shadow: 0 1px 4px rgba(67,233,123,0.13);
    }
</style>
<div class="container py-4">
    <h2 class="fw-bold mb-4" style="color:#222;">{{ $category->name }}</h2>
    @if(strtolower($category->name) == 'electronics' || strtolower($category->name) == 'appliances')
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="fw-semibold mb-3">Subcategories</h4>
                <div class="row">
                    @forelse($category->subcategories as $subcategory)
                        <div class="col-md-3 col-sm-6 mb-4">
                            <a href="{{ url('category/' . $subcategory->url) }}" class="text-decoration-none">
                                <div class="subcategory-card h-100 text-center">
                                    <img src="{{ asset('front/images/categories/' . ($subcategory->image ?? 'default.jpg')) }}" class="subcategory-img" alt="{{ $subcategory->name }}">
                                    <div class="card-body">
                                        <div class="subcategory-title">{{ $subcategory->name }}</div>
                                        @if($subcategory->discount > 0)
                                            <span class="discount-badge">{{ $subcategory->discount }}% OFF</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-center text-muted">No subcategories found.</div>
                    @endforelse
                </div>
            </div>
        </div>
    @else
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
                <div class="col-12 text-center text-muted">No products found in this category.</div>
            @endforelse
        </div>
    @endif
</div>
@endsection