@extends('front.layout.layout')

@section('content')
<div class="container py-4">
    @if($order)
        @if(!empty($order->shared_by))
            <div class="mb-2"><span class="badge" style="background:#fff3cd; color:#856404;">{{ $order->shared_by }} shared this order with you.</span></div>
        @endif
        <div class="row">
            <div class="col-md-8">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ $order->product_image ? asset('front/images/products/' . $order->product_image) : asset('front/images/products/default.jpg') }}" alt="{{ $order->product_name }}" style="width:80px; height:80px; object-fit:cover; border-radius:8px; margin-right:18px;">
                    <div>
                        <div class="fw-bold" style="font-size:1.2rem;">{{ $order->product_name }}</div>
                        <div class="text-muted small mb-1">Seller: {{ $order->seller ?? 'N/A' }}</div>
                        <div class="fw-bold" style="font-size:1.1rem;">₹{{ number_format($order->payment_amount ?? $order->product_price, 0) }}</div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-success me-2" style="width:22px; height:22px; border-radius:50%;"><i class="fa fa-check"></i></span>
                        <span>Order Confirmed, {{ optional($order->created_at)->format('M d') }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-success me-2" style="width:22px; height:22px; border-radius:50%;"><i class="fa fa-check"></i></span>
                        <span>Delivered, {{ optional($order->updated_at)->format('M d') }}</span>
                    </div>
                    <a href="#" class="text-primary small">See All Updates <i class="fa fa-chevron-right"></i></a>
                </div>
                <div class="mb-2 text-muted small">Product has no-return policy <a href="#">Know more</a></div>
            </div>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="fw-bold mb-2">Delivery details</div>
                        @php $addr = $order->address ? json_decode($order->address, true) : null; @endphp
                        <div class="mb-1"><i class="fa fa-home me-2"></i> <span>{{ $addr['address'] ?? '' }} {{ $addr['city'] ?? '' }} {{ $addr['state'] ?? '' }}</span></div>
                        <div class="mb-1"><i class="fa fa-user me-2"></i> <span>{{ $order->user_name ?? '' }}</span> <span>{{ $addr['phone'] ?? '' }}</span></div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold mb-2">Price details</div>
                        <div class="d-flex justify-content-between small mb-1"><span>Listing price</span> <span class="text-decoration-line-through">₹{{ number_format(($order->product_price ?? 0) + 13, 0) }}</span></div>
                        <div class="d-flex justify-content-between small mb-1"><span>Selling price</span> <span>₹{{ number_format($order->product_price ?? 0, 0) }}</span></div>
                        <div class="d-flex justify-content-between fw-bold"><span>Total amount</span> <span>₹{{ number_format($order->payment_amount ?? $order->product_price, 0) }}</span></div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-danger">Order not found.</div>
    @endif
</div>
@endsection
