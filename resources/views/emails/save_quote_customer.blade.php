<!DOCTYPE html>
<html>
<head>
    <title>Saved and Downloaded: New Quote</title>
</head>
<body>
    <p>Hello {{ $lead->customer_name }},</p>
    <p>A new quote has been saved in the system. Please find the details below</p>
    <!-- <p>Quote Link: {{ $quote_link }}</p> -->
    <a href="{{ $quote_link }}">View Quote</a>
    <p>Thank you,</p>
    <p>LED Sign City</p>
</body>
</html>
