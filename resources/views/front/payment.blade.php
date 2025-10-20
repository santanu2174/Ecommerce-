@extends('front.layout.layout')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-7">
            <div class="card mb-3">
                <div class="card-header bg-white fw-bold" style="font-size:1.2rem;">Complete Payment <span class="float-end"><i class="fa fa-lock"></i> 100% Secure</span></div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="fw-bold mb-2">UPI</div>
                        <div class="text-muted mb-1">Pay by any UPI app</div>
                        <div class="text-success mb-2">
                            <span id="offers-toggle" style="cursor:pointer;">Save upto ₹1,000 • <span id="offers-count">3</span> offers available ▼</span>
                            <div id="offers-dropdown" style="display:none; background:#fff; border:1px solid #ddd; border-radius:4px; margin-top:5px; position:absolute; z-index:10; width:250px;">
                                <ul class="list-unstyled mb-0">
                                    <li><button type="button" class="dropdown-item offer-btn" data-discount="1000">₹1,000 Off - UPI Offer</button></li>
                                    <li><button type="button" class="dropdown-item offer-btn" data-discount="500">₹500 Off - Card Offer</button></li>
                                    <li><button type="button" class="dropdown-item offer-btn" data-discount="250">₹250 Off - Festive Offer</button></li>
                                </ul>
                            </div>
                        </div>
                        <form method="POST" action="{{ url('payment/verify') }}" class="d-flex align-items-center mb-3">
                            @csrf
                            <input type="text" name="upi_id" class="form-control me-2" placeholder="Enter your UPI ID" style="max-width:220px;" value="{{ old('upi_id') }}">
                            <button type="submit" class="btn btn-primary">Verify</button>
                        </form>
                        @if(session('upi_name'))
                            <div class="alert alert-success py-2">UPI Verified! Name: <b>{{ session('upi_name') }}</b></div>
                        @elseif(session('upi_error'))
                            <div class="alert alert-danger py-2">{{ session('upi_error') }}</div>
                        @endif
                        <!-- Payment selection: UPI (existing) + new Razorpay option -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="pm_upi" value="upi" checked>
                                <label class="form-check-label" for="pm_upi">Pay with UPI (verified above)</label>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" name="payment_method" id="pm_razorpay" value="razorpay">
                                <label class="form-check-label" for="pm_razorpay">Pay with Razorpay</label>
                            </div>
                        </div>

                        <!-- Existing PAY form (used for UPI flow) -->
                        <form id="payForm" method="GET" action="{{ url('payment/process') }}">
                            <input type="hidden" name="amount" id="pay-amount" value="{{ $totalPayable }}">
                            <input type="hidden" name="selected_offer" id="selected-offer" value="0">
                            <button id="payBtn" class="btn btn-dark w-100 mb-3" type="submit">Pay ₹{{ number_format($totalPayable, 0) }}</button>
                            <div id="upiErrorMsg" class="alert alert-danger py-2 mt-2" style="display:none;">Please enter UPI ID and verify before payment.</div>
                            <!-- Razorpay diagnostics -->
                            <div id="razorpay-error" style="display:none;" class="mt-2"></div>
                            <div id="razorpay-retry" style="display:none;" class="mt-2">
                                <button id="razorpay-retry-btn" type="button" class="btn btn-outline-secondary btn-sm">Retry loading payment gateway</button>
                            </div>
                        </form>
                        <!-- single hidden input for selected offer exists inside the form above -->
<script>
    // Toggle offers dropdown
    document.getElementById('offers-toggle').onclick = function() {
        var dropdown = document.getElementById('offers-dropdown');
        dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
    };
    // Offer selection logic
    var offerBtns = document.querySelectorAll('.offer-btn');
    var payBtn = document.getElementById('payBtn');
    var selectedOffer = document.getElementById('selected-offer');
    var payAmount = document.getElementById('pay-amount');
    var baseAmount = {{ $totalPayable }};
    offerBtns.forEach(function(btn) {
        btn.onclick = function() {
            var discount = parseInt(btn.getAttribute('data-discount'));
            selectedOffer.value = discount;
            payAmount.value = baseAmount - discount;
            payBtn.innerText = 'Pay ₹' + (baseAmount - discount);
            document.getElementById('offers-dropdown').style.display = 'none';
        };
    });

    // UPI verification logic and payment method gating
    var payForm = document.getElementById('payForm');
    var upiErrorMsg = document.getElementById('upiErrorMsg');
    var pmUpi = document.getElementById('pm_upi');
    var pmRazer = document.getElementById('pm_razorpay');

    function updatePayButtonState() {
        var method = document.querySelector('input[name="payment_method"]:checked').value;
        if (method === 'upi') {
            @if(!session('upi_name'))
            payBtn.disabled = true;
            @else
            payBtn.disabled = false;
            @endif
        } else {
            // Razorpay selected - enable button regardless of UPI verification
            payBtn.disabled = false;
            upiErrorMsg.style.display = 'none';
        }
    }
    document.querySelectorAll('input[name="payment_method"]').forEach(function(el){ el.addEventListener('change', updatePayButtonState); });
    // initial state
    updatePayButtonState();

    // Razorpay integration: when Razorpay selected, intercept Pay click and open Razorpay Checkout
    (function(){
        // Load Razorpay checkout script dynamically (if not already present)
        // load the Razorpay script with one retry on failure
        function loadRazorpayScript(cb) {
            if (window.Razorpay) return cb();
            var attempts = 0;
            var lastError = null;
            function doLoad() {
                attempts++;
                var script = document.createElement('script');
                script.src = 'https://checkout.razorpay.com/v1/checkout.js';
                script.onload = function(){
                    // hide any previous diagnostics
                    document.getElementById('razorpay-error').style.display = 'none';
                    document.getElementById('razorpay-retry').style.display = 'none';
                    cb();
                };
                script.onerror = function(e){
                    lastError = e || new Error('load_failed');
                    console.warn('Failed to load Razorpay script, attempt ' + attempts, lastError);
                    if (attempts < 2) {
                        setTimeout(doLoad, 500);
                        return;
                    }
                    // show diagnostic message and retry button
                    var errEl = document.getElementById('razorpay-error');
                    errEl.className = 'alert alert-warning';
                    errEl.innerText = 'Payment gateway failed to load. Check browser extensions/CSP or try refresh.';
                    errEl.style.display = 'block';
                    document.getElementById('razorpay-retry').style.display = 'block';
                    cb(lastError);
                };
                document.head.appendChild(script);
            }
            doLoad();
        }

    function createOrderOnServer(amount, selectedOffer, cb) {
            // Try POST to server endpoint which should create Razorpay order and return {id, amount, currency, key}
            fetch('{{ url('payment/razorpay/create-order') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ amount: amount, selected_offer: selectedOffer })
            }).then(function(res){
                if (!res.ok) throw res;
                return res.json();
            }).then(function(json){
                cb(null, json);
            }).catch(function(err){
                console.warn('Create order failed, will fallback to client-only checkout', err);
                cb(err);
            });
        }

        payBtn.addEventListener('click', function(e){
            var method = document.querySelector('input[name="payment_method"]:checked').value;
            var amount = parseInt(payAmount.value) || baseAmount;
            var offer = parseInt(selectedOffer.value) || 0;

            if (method === 'razorpay') {
                e.preventDefault();
                // If user hasn't verified UPI, that's fine for Razorpay. Open checkout.
                    loadRazorpayScript(function(err){
                    if (err) {
                        console.warn('Razorpay script failed to load', err);
                        // diagnostics handled by loader (razorpay-error & retry button)
                        return;
                    }
                    createOrderOnServer(amount, offer, function(createErr, order){
                        if (!createErr && order && order.id) {
                            // server-created order available
                            var options = {
                                key: order.key,
                                amount: order.amount, // in paise
                                currency: order.currency || 'INR',
                                name: 'Site Makers',
                                description: 'Order Payment',
                                order_id: order.id,
                                handler: function (response){
                                    var query = '?amount=' + amount + '&selected_offer=' + offer + '&razorpay_payment_id=' + response.razorpay_payment_id + '&razorpay_order_id=' + response.razorpay_order_id + '&razorpay_signature=' + response.razorpay_signature;
                                    window.location.href = '{{ url('payment/success') }}' + query;
                                },
                                modal: { ondismiss: function(){ console.log('Checkout closed'); } }
                            };
                            var rzp = new window.Razorpay(options);
                            rzp.open();
                            return;
                        }

                        // fallback: client-only checkout (no server order). Works in test mode if you set a publishable key.
                        var publishableKey = '{{ env('RAZORPAY_KEY') }}';
                        if (!publishableKey) {
                            // As a last resort fallback to existing server flow
                            window.location.href = '{{ url('payment/process') }}?amount=' + amount + '&selected_offer=' + offer;
                            return;
                        }
                        var options = {
                            key: publishableKey,
                            amount: amount * 100,
                            currency: 'INR',
                            name: 'Site Makers',
                            description: 'Order Payment (client mode)',
                            handler: function(response){
                                var query = '?amount=' + amount + '&selected_offer=' + offer + '&razorpay_payment_id=' + response.razorpay_payment_id + '&razorpay_order_id=' + (response.razorpay_order_id || '') + '&razorpay_signature=' + (response.razorpay_signature || '');
                                window.location.href = '{{ url('payment/success') }}' + query;
                            },
                            modal: { ondismiss: function(){ console.log('Checkout closed'); } }
                        };
                        var rzp = new window.Razorpay(options);
                        rzp.open();
                    });
                });
                // Retry button handler (tries to load script again)
                document.getElementById('razorpay-retry-btn').addEventListener('click', function(){
                    document.getElementById('razorpay-error').style.display = 'none';
                    document.getElementById('razorpay-retry').style.display = 'none';
                    // re-run the click flow by programmatically clicking Pay
                    payBtn.click();
                });
            }
            // else default UPI form submission proceeds
        });
    })();
</script>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <div class="card mb-3">
                <div class="card-header bg-light fw-bold">Price Details</div>
                <div class="card-body">
                    <div>Price ({{ $cartCount }} item{{ $cartCount > 1 ? 's' : '' }}): <span class="float-end">₹{{ number_format($totalPrice, 0) }}</span></div>
                    <div>Protect Promise Fee: <span class="float-end">₹{{ number_format($promiseFee, 0) }}</span></div>
                    <hr>
                    <div class="fw-bold">Total Amount: <span class="float-end text-primary" style="font-size:1.2rem;">₹{{ number_format($totalPayable, 0) }}</span></div>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body bg-success bg-opacity-10">
                    <div class="fw-bold text-success">₹1,000 Off</div>
                    <div class="text-muted">Claim now with payment offers</div>
                    <div class="mt-2">
                        <span class="badge bg-success">&#10003;</span>
                        <span class="badge bg-primary">+3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
