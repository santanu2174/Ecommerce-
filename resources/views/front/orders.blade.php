@extends('front.layout.layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">My Orders</h2>

    @if(!isset($orders) || $orders->isEmpty())
        <div class="alert alert-info">You have not placed any orders yet.</div>
    @else
        <div class="orders-list">
            @foreach($orders as $order)
                @php
                    $title = $order->product_name ?? 'Product';
                    $img = $order->product_image ?? '';
                    $price = $order->payment_amount ?? $order->product_price ?? 0;
                    $placedAt = optional($order->created_at)->format('M d');
                    $delivery = $order->delivery_status ?? 'Pending';
                    $payment = $order->payment_status ?? '';
                    $qty = $order->quantity ?? 1;
                    $dotColor = strtolower($delivery) === 'delivered' ? 'success' : 'secondary';
                @endphp

                <div class="card mb-3" style="border-radius:6px;">
                    <div class="card-body p-3">
                        @if(!empty($order->shared_by))
                            <div class="badge shared-badge mb-2">{{ $order->shared_by }} shared this order with you.</div>
                        @endif
                        <div class="d-flex align-items-center">
                            <a href="{{ route('front.order.details', ['order_id' => $order->id]) }}" style="text-decoration:none; color:inherit; display:flex; align-items:center;">
                                <div style="width:90px; flex:0 0 90px;">
                                    <img src="{{ $img ? asset('front/images/products/' . $img) : asset('front/images/products/default.jpg') }}" alt="{{ $title }}" style="width:72px; height:72px; object-fit:cover; border-radius:6px;">
                                </div>
                                <div class="flex-grow-1 px-3">
                                    <div class="fw-bold">{{ \Illuminate\Support\Str::limit($title, 80) }}</div>
                                    @if(isset($order->product_details) && $order->product_details)
                                        <div class="text-muted small">{{ \Illuminate\Support\Str::limit($order->product_details, 80) }}</div>
                                    @endif
                                    @if($qty > 1)
                                        <div class="mt-2"><span class="badge bg-light text-dark">{{ $qty - 1 }} More Items</span></div>
                                    @endif
                                </div>
                            </a>

                            <div style="width:110px; text-align:center;">
                                <div class="fw-bold">₹{{ number_format($price, 0) }}</div>
                            </div>

                            <div style="width:260px; text-align:right;">
                                <div class="d-flex align-items-center justify-content-end">
                                    <span style="width:10px; height:10px; border-radius:50%; display:inline-block; background-color: #198754; margin-right:8px;"></span>
                                    <div>
                                        <div class="fw-semibold">{{ ucfirst($delivery) }}@if($placedAt) on {{ $placedAt }}@endif</div>
                                        <div class="small text-muted">Your item has been delivered</div>
                                        @if(!empty($order->tracking_number))
                                            <div class="small text-muted d-flex align-items-center gap-2 mt-2">
                                                Tracking: <span class="fw-bold">{{ $order->tracking_number }}</span>
                                                <button type="button" class="btn btn-sm btn-outline-primary track-btn" data-tracking="{{ $order->tracking_number }}">Track</button>
                                            </div>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-primary track-btn" data-tracking="">Track</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Track Modal -->
<div class="modal fade" id="trackModal" tabindex="-1" aria-labelledby="trackModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="trackModalLabel">Track Shipment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="trackModalBody">
                <!-- Tracking info will be inserted here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.track-btn').forEach(function(btn) {
                btn.addEventListener('click', function() {
                        var tracking = btn.getAttribute('data-tracking');
                        var modalBody = document.getElementById('trackModalBody');
                        if (tracking) {
                                modalBody.innerHTML = '<div class="mb-2">Tracking Number: <span class="fw-bold">' + tracking + '</span></div>' +
                                        '<div class="text-muted">Your shipment is in transit. For real tracking, integrate with courier API.</div>';
                        } else {
                                modalBody.innerHTML = '<div class="mb-2 text-danger">No tracking number available yet.</div>';
                        }
                        var modal = new bootstrap.Modal(document.getElementById('trackModal'));
                        modal.show();
                });
        });
});
</script>

<style>
    .shared-badge { background: #fff3cd; color: #856404; padding: 6px 10px; border-radius: 8px; display:inline-block; }
    .orders-list .card { border: 1px solid #e9ecef; }
    .badge.bg-light { background: #f8f9fa; color: #333; }
    @media (max-width: 768px) {
        .orders-list .card .d-flex { flex-direction:column; align-items:flex-start !important; }
        .orders-list .card img { margin-bottom:8px; }
        .orders-list .card [style*="text-align:right"] { text-align:left !important; width:100% !important; margin-top:8px; }
    }
</style>

@endsection
