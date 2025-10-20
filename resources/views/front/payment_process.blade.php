    <script>
        // Detect page reload
        if (performance.navigation.type === 1) {
            alert('Payment cancelled due to page refresh.');
            window.location.href = "{{ url('payment') }}";
        } else {
            setTimeout(function() {
                window.location.href = "{{ url('payment/success') }}?amount={{ $amount }}&selected_offer={{ $selectedOffer }}";
            }, 10000);
        }
    </script>
<!DOCTYPE html>
<html>
<head>
    <title>Processing Payment</title>
    <style>
        .processing-box {
            max-width: 400px;
            margin: 80px auto;
            padding: 32px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            text-align: center;
        }
        .loader {
            border: 6px solid #f3f3f3;
            border-top: 6px solid #3498db;
            border-radius: 50%;
            width: 48px;
            height: 48px;
            animation: spin 1s linear infinite;
            margin: 0 auto 24px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="processing-box">
        <div class="loader"></div>
        <h2>Processing your payment...</h2>
        <p>Amount: ₹{{ number_format($amount, 0) }}</p>
        @if($selectedOffer > 0)
            <p>Offer Applied: ₹{{ number_format($selectedOffer, 0) }} Off</p>
        @endif
        <p>Please wait. Do not refresh or close this page.</p>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = "{{ url('payment/success') }}?amount={{ $amount }}&selected_offer={{ $selectedOffer }}";
        }, 10000);
    </script>
</body>
</html>
