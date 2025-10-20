@extends('front.layout')
@section('content')
@include('front.layout.header')

<div class="container py-4">
    <style>
        .product-card {
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            border: 1px solid #eee;
            transition: box-shadow 0.2s;
        }
        .product-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.13);
            border-color: #b3e5fc;
        }
        .product-img {
            border-radius: 12px 12px 0 0;
            background: #f8f9fa;
            object-fit: cover;
            height: 140px;
            width: 100%;
        }
        .product-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            color: #222;
        }
        .product-price {
            font-weight: 700;
            font-size: 1.1rem;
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
            margin-left: 8px;
            box-shadow: 0 1px 4px rgba(67,233,123,0.13);
        }
        .product-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
        }
        .btn-cart {
            display: flex;
            align-items: center;
            gap: 6px;
        }
    </style>
    <form action="{{ route('product.search') }}" method="get" class="mb-4">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search for products" value="{{ request('q') }}">
            <button class="btn btn-outline-secondary" type="submit"><i class="fa fa-search"></i></button>
        </div>
    </form>
    @if($products->count())
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="product-card h-100">
                        <img src="{{ asset('front/images/products/' . ($product->main_image ?? 'default.jpg')) }}" class="product-img" alt="{{ $product->product_name }}">
                        <div class="card-body">
                            <div class="product-title">{{ $product->product_name }}</div>
                            <p class="card-text">{{ Str::limit($product->description, 60) }}</p>
                            <div class="mb-2">
                                <span class="product-price">৳{{ $product->product_price }}</span>
                                @if($product->product_discount > 0)
                                    <span class="discount-badge">{{ $product->product_discount }}% OFF</span>
                                @endif
                            </div>
                            <div class="product-actions">
                                <a href="{{ url('product/' . $product->id) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                                <form action="{{ url('cart/add') }}" method="post" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="btn btn-success btn-sm btn-cart">
                                        <i class="fa fa-shopping-cart"></i> Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning text-center">No product found</div>
    @endif
</div>
@endsection
