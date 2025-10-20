@extends('front.layout.layout')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            @forelse($cart as $item)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $item['image'] ? asset('front/images/products/' . $item['image']) : 'https://via.placeholder.com/80x100?text=Product' }}" alt="{{ $item['name'] }}" class="me-3" style="width:80px; height:100px; object-fit:cover;">
                        <div>
                            <div class="fw-bold">{{ $item['name'] ?? 'Product Name' }}</div>
                            <div class="text-muted">Category: {{ $item['category'] }}</div>
                            <div class="text-muted">Color: {{ $item['color'] }}</div>
                            <div class="text-muted">Price: &#8377;{{ $item['price'] ?? '0' }}</div>
                            <div class="text-muted">RAM: {{ $item['ram'] ?? 'N/A' }}</div>
                            <div class="text-muted">{{ $item['details'] }}</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <!-- SAVE FOR LATER removed -->
                        <a href="{{ url('cart/remove/' . $item['id']) }}" class="text-decoration-none fw-bold text-danger">REMOVE</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info">Your cart is empty.</div>
            @endforelse
            <div class="d-flex justify-content-end mt-4">
                <a href="{{ url('buy') }}" class="btn btn-warning px-5 fw-bold" style="font-size:1.2em;">PLACE ORDER</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">PRICE DETAILS</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Price ({{ count($cart) }} items)</span>
                        <span>&#8377;{{ array_sum(array_column($cart, 'price')) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <span class="text-success">- &#8377;{{ isset($discount) ? $discount : 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Coupons for you</span>
                        <span class="text-success">- &#8377;{{ isset($coupon) ? $coupon : 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Platform Fee</span>
                        <span>&#8377;{{ isset($platformFee) ? $platformFee : 7 }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2 fw-bold">
                        <span>Total Amount</span>
                        <span>&#8377;{{ array_sum(array_column($cart, 'price')) - (isset($discount) ? $discount : 0) - (isset($coupon) ? $coupon : 0) + (isset($platformFee) ? $platformFee : 7) }}</span>
                    </div>
                    <div class="text-success fw-bold mb-2">You will save &#8377;{{ isset($discount) ? $discount : 0 }} on this order</div>
                    <div class="mt-3 small text-muted">
                        <i class="fas fa-shield-alt"></i> Safe and Secure Payments. Easy returns. 100% Authentic products.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
