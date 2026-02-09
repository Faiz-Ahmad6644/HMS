<!DOCTYPE html>
<html>
<head>
    <title>Invoice - {{ $booking->id }}</title>
    <style>
        body { font-family: 'sans-serif'; color: #333; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #444; padding-bottom: 20px; }
        .details-table { width: 100%; text-align: left; border-collapse: collapse; margin: 20px 0; }
        .details-table th, .details-table td { padding: 12px; border-bottom: 1px solid #eee; }
        .total { font-size: 20px; font-weight: bold; text-align: right; margin-top: 20px; }
        .footer { text-align: center; font-size: 12px; color: #777; margin-top: 50px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <div>
                <h1>INVOICE</h1>
                <p>Booking ID: #{{ $booking->id }}</p>
                <p>Date: {{ date('d M, Y') }}</p>
            </div>
            <div style="text-align: right;">
                <h3>{{ auth()->user()->hotel_name ?? 'Hotel Management System' }}</h3>
                <p>Guest: {{ $booking->customer_name }}</p>
            </div>
        </div>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Details</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Room Type</td>
                    <td>{{ $booking->room->room_type }} (Room {{ $booking->room->room_number }})</td>
                    <td>-</td>
                </tr>
                <tr>
                    <td>Stay Duration</td>
                    <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} to {{ \Carbon\Carbon::parse($booking->check_out)->format('d M, Y') }}</td>
                    <td>-</td>
                </tr>
            </tbody>
        </table>

        <div class="total">
            Total Paid: Rs {{ number_format($booking->total_price, 2) }}
        </div>

        <div class="footer">
            <p>Thank you for staying with us!</p>
        </div>
    </div>
</body>
</html>