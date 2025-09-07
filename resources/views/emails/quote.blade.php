<!-- resources/views/emails/quote.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your LED Sign Quote</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .logo {
            max-width: 200px;
            height: auto;
        }
        h1 {
            color: #333;
            font-size: 24px;
            margin-top: 0;
        }
        .contact-info {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
        }
        .product-list {
            margin: 20px 0;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 4px;
        }
        .product-item {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .product-item:last-child {
            border-bottom: none;
        }
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #777;
        }
        @media only screen and (max-width: 480px) {
            .container {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('images/led-sign-city-logo.svg') }}" alt="LED Sign City" class="logo">
            <h1>Your LED Sign Quote</h1>
        </div>
        
        <p>Hello {{ $emailData['recipient']['name'] ?: 'Valued Customer' }},</p>
        
        <p>{{ $emailData['message'] ?: 'Thank you for your interest in LED Sign City. Please find your custom quote attached to this email.' }}</p>
        
        @if(!empty($emailData['products']))
        <div class="product-list">
            <h3>Quote Summary:</h3>
            @foreach($emailData['products'] as $product)
            <div class="product-item">
                <strong>{{ $product['title'] }}</strong>
                @if(!empty($product['price']))
                <span style="float: right;">{{ $product['price'] }}</span>
                @endif
            </div>
            @endforeach
        </div>
        @endif
        
        <p>If you have any questions about your quote or would like to make changes, please don't hesitate to contact us.</p>
        
        <div class="contact-info">
            <p><strong>LED Sign City</strong></p>
            <p>Phone: 866-343-4011</p>
            <p>Email: sales@ledsigncity.com</p>
            <p>Website: <a href="https://ledsigncity.com">ledsigncity.com</a></p>
            <p>Address: 3422 Old Capitol Trail #568, Wilmington DE 19808</p>
        </div>
        
        <div class="footer">
            <p>This quote is valid until {{ $emailData['customerDetails']['validUntil'] ?: date('m/d/Y', strtotime('+7 days')) }}</p>
            <p>&copy; {{ date('Y') }} LED Sign City. All rights reserved.</p>
        </div>
    </div>
</body>
</html>