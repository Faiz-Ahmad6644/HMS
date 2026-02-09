<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; color: #333; }
        .container { width: 90%; margin: 0 auto; border: 1px solid #ddd; padding: 20px; border-radius: 8px; }
        .header { background-color: #007bff; color: white; padding: 10px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 20px; }
        .footer { font-size: 12px; color: #888; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Booking Confirmed!</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $booking->customer_name }}</strong>,</p>
            <p>Thank you for choosing our hotel. Your reservation is confirmed.</p>
            <hr>
            <p><strong>Booking ID:</strong> #{{ $booking->id }}</p>
            <p><strong>Room:</strong> {{ $booking->room->room_number }} ({{ $booking->room->type }})</p>
            <p><strong>Check-in:</strong> {{ \Carbon\Carbon::parse($booking->check_in)->format('d M, Y') }}</p>
            <p><strong>Check-out:</strong> {{ \Carbon\Carbon::parse($booking->check_out)->format('d M, Y') }}</p>
            <p><strong>Total Price:</strong> Rs. {{ number_format($booking->total_price, 2) }}</p>
            <hr>
            <p>We look forward to your visit!</p>
        </div>
        <div class="footer">
            <p>This is an automatically generated email. Please do not reply.</p>
        </div>
    </div>
</body>
</html>