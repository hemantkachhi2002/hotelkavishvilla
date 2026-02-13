<!DOCTYPE html>
<html>
<head>
  <title>Hotel Inventory Bill</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    h2 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #999; padding: 8px; text-align: center; }
    th { background: #0d6efd; color: white; }
    .total { text-align: right; font-weight: bold; margin-top: 15px; }
  </style>
</head>
<body>

    
  <h2>Hotel Inventory Bill Receipt</h2>
  <p><strong>Date:</strong> {{ date('d-m-Y') }}</p>

  <table>
    <tr><th>#</th><th>Item</th><th>Category</th><th>Worker</th><th>Qty</th><th>Price</th><th>Total</th></tr>
    @foreach ($inventories as $i => $item)
    <tr>
      <td>{{ $i + 1 }}</td>
      <td>{{ $item->item_name }}</td>
      <td>{{ $item->category }}</td>
      <td>{{ $item->worker }}</td>
      <td>{{ $item->quantity }}</td>
      <td>{{ number_format($item->unit_price, 2) }}</td>
      <td>{{ number_format($item->total, 2) }}</td>
    </tr>
    @endforeach
  </table>

  <p class="total">Total: ₹{{ number_format($grandTotal, 2) }}</p>
  <p style="text-align:center; margin-top:30px;">Thank you for managing with us!</p>

  <script>window.print();</script>
</body>
</html>
