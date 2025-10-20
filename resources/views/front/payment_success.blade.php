<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
    <style>
        .success-box {
            max-width: 400px;
            margin: 80px auto;
            padding: 32px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            text-align: center;
        }
        .checkmark {
            font-size: 48px;
            color: #27ae60;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="success-box">
        <div class="checkmark">&#10004;</div>
        <h2>Payment Successful!</h2>
        <p>Your payment has been processed.</p>
        <p>Amount Paid: ₹{{ number_format($amount, 0) }}</p>
        @if($selectedOffer > 0)
            <p>Offer Applied: ₹{{ number_format($selectedOffer, 0) }} Off</p>
        @endif
        <a href="/" class="btn btn-success mt-3">Return to Home</a>
    </div>
</body>
</html>
