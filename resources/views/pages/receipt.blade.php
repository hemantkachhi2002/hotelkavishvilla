<!DOCTYPE html>
<html>
<head>
    <title>Receipt #{{ $order->id }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; color: #333; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; font-weight: bold; }
        .footer { text-align: center; margin-top: 30px; font-size: 14px; }
    </style>
</head>
<body>
    <h1>Hotel Booking Receipt</h1>
    <p><strong>Receipt ID:</strong> #{{ $order->id }}</p>
    <p><strong>Date:</strong> {{ $order->created_at->format('d M Y') }}</p>

    <table>
        <tr>
            <th>Room Name</th>
            <td>{{ $order->room->roomtype->name }}</td>
        </tr>
        <tr>
            <th>Check-in</th>
            <td>{{ $order->check_in }}</td>
        </tr>
        <tr>
            <th>Check-out</th>
            <td>{{ $order->check_out }}</td>
        </tr>
        <tr>
            <th>Total Stay (Days)</th>
            <td>{{ $order->stayDays }}</td>
        </tr>
        <tr>
            <th>Price per Day</th>
            <td>₹{{ $order->room->price }}</td>
        </tr>
        <tr>
            <th>Total Amount</th>
            <td><strong>₹{{ $order->room->price * $order->stayDays }}</strong></td>
        </tr>
    </table>

    <div class="footer">
        <p>Thank you for booking with us!</p>
    </div>
</body>
</html>