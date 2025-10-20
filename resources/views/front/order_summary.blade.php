@extends('front.layout.layout')

@section('content')
<div class="container mt-4" style="background:#f8f9fa;min-height:100vh;">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4 shadow-sm" style="border-radius:10px;">
                <div class="card-header bg-primary text-white" style="border-radius:10px 10px 0 0;font-size:1.2rem;font-weight:700;">
                    <span>3</span> ORDER SUMMARY
                    @php
                        $productsList = $products ?? [];
                    @endphp
                    @if(is_array($productsList) && count($productsList) === 1)
                        <span class="badge bg-info ms-2">Buy Now</span>
                    @elseif(is_array($productsList) && count($productsList) > 1)
                        <span class="badge bg-warning ms-2">Cart Order</span>
                    @endif
                </div>
                <div class="card-body">
        {{-- LOGIN & DELIVERY ADDRESS --}}
        <div class="container mb-3">
            <div class="row">
                <div class="col-12">
                    <div class="card mb-2" style="border-radius:8px;border:1px solid #e0e0e0;">
                        <div class="card-body p-3" style="background:#fff;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-secondary" style="font-weight:600;">1</span>
                                    <span class="ms-2" style="font-weight:600;">LOGIN <span class="text-primary">&#10003;</span></span>
                                    <br>
                                    <span style="font-weight:700;font-size:1.1rem;">{{ $user->name ?? 'User Name' }}</span>
                                    <span class="ms-2" style="font-size:1rem;">{{ $user->phone ?? '' }}</span>
                                </div>
                                <a href="{{ url('address/list') }}" class="btn btn-outline-primary btn-sm">CHANGE</a>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-2" style="border-radius:8px;border:1px solid #e0e0e0;">
                        <div class="card-body p-3" style="background:#fff;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="text-secondary" style="font-weight:600;">2</span>
                                    <span class="ms-2" style="font-weight:600;">DELIVERY ADDRESS <span class="text-primary">&#10003;</span></span>
                                    <br>
                                    @if(isset($selectedAddress))
                                        <span style="font-weight:700;font-size:1.1rem;">{{ $selectedAddress->name }}</span>
                                        {{ $selectedAddress->address }}, {{ $selectedAddress->city }}, {{ $selectedAddress->state }} - <span style="font-weight:700;">{{ $selectedAddress->pincode }}</span>
                                    @else
                                        <span style="font-weight:600;">No address selected</span>
                                    @endif
                                </div>
                                <a href="#" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('addressDropdown').classList.toggle('d-none');return false;">CHANGE</a>
                            </div>
                            <div id="addressDropdown" class="d-none mt-3">
                                <form method="POST" action="{{ url('order/summary') }}">
                                    @csrf
                                    <select name="address_id" class="form-select mb-2">
                                        @foreach($addresses as $address)
                                            <option value="{{ $address['id'] }}" {{ isset($selectedAddress) && $selectedAddress->id == $address['id'] ? 'selected' : '' }}>
                                                {{ $address['name'] }}, {{ $address['address'] }}, {{ $address['city'] }}, {{ $address['state'] }} - {{ $address['pincode'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-primary btn-sm">Select</button>
                                </form>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

                    @php
                        // If $cartItems is a single product (Buy Now), handle accordingly
                        if (isset($cartItems) && count($cartItems) === 1 && isset($cartItems[0]['id'])) {
                            $products = [\App\Models\Product::find($cartItems[0]['id'])];
                        } else {
                            $productIds = array_map(function($item) { return $item['id']; }, $cartItems ?? []);
                            $products = \App\Models\Product::whereIn('id', $productIds)->get();
                        }
                    @endphp
                    @foreach($products as $product)
                    <div class="row align-items-center mb-3" style="background:#fff;border-radius:8px;border:1px solid #e0e0e0;">
                        <div class="col-2">
                            <img src="{{ $product->main_image ? asset('front/images/products/' . $product->main_image) : 'https://via.placeholder.com/80x100?text=Product' }}" alt="{{ $product->product_name }}" style="width:80px; height:100px; object-fit:cover;">
                        </div>
                        <div class="col-7">
                            <div class="fw-bold" style="font-size:1.1rem;">{{ $product->product_name }}</div>
                            <div class="text-muted">{{ $product->ram ?? '6 GB RAM' }}</div>
                            <div class="text-muted">Seller: XONIGHT E-Commerce <span class="text-primary fw-bold">&#10004; Assured</span></div>
                            <div class="d-flex align-items-center mt-2">
                                <span class="text-muted" style="text-decoration:line-through;">₹{{ $product->product_price }}</span>
                                <span class="h5 fw-bold ms-2">₹{{ $product->final_price }}</span>
                                @if($product->product_discount > 0)
                                    <span class="badge bg-success ms-2">{{ $product->product_discount }}% Off</span>
                                @endif
                                <span class="ms-2 text-success">8 offers available <i class="fa fa-info-circle"></i></span>
                            </div>
                            <div class="mt-2">+ ₹{{ $promiseFee }} Protect Promise Fee <i class="fa fa-info-circle"></i></div>
                            <div class="mt-1">Or Pay ₹{{ $product->final_price - 100 }} + <i class="fa fa-coin"></i> 100</div>
                        </div>
                        <div class="col-3 text-end">
                            <div class="text-muted">Delivery in 2 days, Fri</div>
                            <div class="mt-2 text-warning">
                                <i class="fa fa-box"></i> Open Box Delivery is eligible for this item. You will receive a confirmation post payment.<br>
                                <a href="#" class="text-primary">Know More</a>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <button class="btn btn-light border">-</button>
                        <span class="mx-2">1</span>
                        <button class="btn btn-light border">+</button>
                        <form action="{{ url('cart/remove/' . $product->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="ms-3 text-danger fw-bold btn btn-link p-0" style="font-size:1.1rem;" onclick="return confirm('Remove this item?');">REMOVE</button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-light">
                    PRICE DETAILS
                </div>
                <div class="card-body">
                    @php
                        $totalPrice = 0;
                        $totalDiscount = 0;
                        foreach($products as $product) {
                            $totalPrice += $product->final_price;
                            $totalDiscount += round($product->product_price * $product->product_discount / 100);
                        }
                        $promiseFee = 79;
                        $totalPayable = $totalPrice + $promiseFee;
                    @endphp
                    <div>Price ({{ count($products) }} item): <span class="float-end">&#8377;{{ $totalPrice }}</span></div>
                    <div>Protect Promise Fee: <span class="float-end">&#8377;{{ $promiseFee }}</span> <i class="fa fa-info-circle"></i></div>
                    <hr>
                    <div class="fw-bold">Total Payable: <span class="float-end">&#8377;{{ $totalPayable }}</span></div>
                    <div class="text-success mt-2">Your Total Savings on this order &#8377;{{ $totalDiscount }}</div>
                    <div class="mt-3 small">
                        <i class="fa fa-shield"></i> Safe and Secure Payments. Easy returns. 100% Authentic products.
                    </div>
                    <div class="mt-2 small">
                        By continuing with the order, you confirm that you are above 18 years of age, and you agree to the Terms of Use and Privacy Policy.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <form action="{{ url('payment') }}" method="GET">
                <button type="submit" class="btn btn-success btn-lg px-5 py-2 fw-bold" style="font-size:1.2rem;">SUBMIT ORDER</button>
            </form>
        </div>
    </div>
    
</div>
@endsection


