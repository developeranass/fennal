<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Invoice FR-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</title>
<style>
*{box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact}
body{margin:0 auto;max-width:800px;padding:24px;font:15px/1.5 sans-serif;color:#18231d}
header{background:#1f4d36;color:#fff;border-bottom:8px solid #e3b23c;padding:20px;display:flex;justify-content:space-between;align-items:center}
table{width:100%;border-collapse:collapse;margin:24px 0}
th,td{padding:12px;border-bottom:1px solid #ccc;text-align:left}
.right{text-align:right}
.total{font-size:1.4rem;font-weight:bold}
@media print{.no-print{display:none}body{padding:0}}
</style>
</head>
<body>
<header>
  <img src="{{ asset('images/logo.png') }}" alt="Fennel Premium Rice" width="160">
  <div class="right">
    <h1>INVOICE</h1>
    FR-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}<br>
    {{ $order->created_at->timezone('Asia/Karachi')->format('d M Y') }}
  </div>
</header>

<p><strong>Bill to</strong><br>
  {{ $order->customer_name }}<br>
  {{ $order->phone }}<br>
  {{ $order->address }}
</p>

<table>
  <tr><th>Item</th><th>Bags</th><th>Bag size</th><th>Rate per kg</th><th class="right">Amount</th></tr>
  @foreach ($order->items as $item)
    <tr>
      <td>{{ $item->product }}</td>
      <td>{{ $item->quantity }}</td>
      <td>{{ $item->bag_kg }} kg</td>
      <td>Rs. {{ number_format($item->rate_per_kg, 2) }}</td>
      <td class="right">Rs. {{ number_format($item->amount, 2) }}</td>
    </tr>
  @endforeach



</table>

<p class="right total">Total: Rs. {{ number_format($order->total, 2) }}</p>

<p><strong>Payment:</strong>
  {{ $order->payment_received ? 'Received' : 'Not received' }}
  @if ($order->payment_date)
    ({{ $order->payment_received ? 'on' : 'due' }} {{ $order->payment_date->format('d M Y') }})
  @endif
</p>

@if ($order->status === 'cancelled')
  <p class="total">ORDER CANCELLED</p>
@endif

<p>Thank you for your order.</p>


@php
    $phone = preg_replace('/\D/', '', $order->phone);                 // digits only
    $phone = preg_replace('/^00/', '', $phone);                       // 0092... to 92...
    $phone = preg_replace('/^(0(?=3)|(?=3\d{9}$))/', '92', $phone);   // 03xx or 3xx to 923xx

    $payment = $order->payment_received ? 'Received' : 'Not received';
    if ($order->payment_date) {
        $payment .= ($order->payment_received ? ' on ' : ', due ') . $order->payment_date->format('d M Y');
    }

    $message = implode("\n", array_filter([
        '*Fennel Premium Rice*',
        'Invoice: FR-' . str_pad($order->id, 5, '0', STR_PAD_LEFT),
        'Date: ' . $order->created_at->timezone('Asia/Karachi')->format('d M Y'),
        '',
        'Customer: ' . $order->customer_name,
        'Address: ' . $order->address,
        '',
      ...$order->items->map(fn ($i) => $i->product . "\n" . $i->quantity . ' x ' . $i->bag_kg
      . ' kg @ Rs. ' . number_format($i->rate_per_kg, 2) . '/kg = Rs. ' . number_format($i->amount, 2))->all(),

        '*Total: Rs. ' . number_format($order->total, 2) . '*',
        '',
        'Payment: ' . $payment,
        $order->status === 'cancelled' ? '*ORDER CANCELLED*' : null,
        'Thank you for your order.',
    ], fn ($line) => $line !== null));   // keeps the blank lines

    $whatsappUrl = 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
@endphp





<div class="no-print">
  <button id="jpeg">Download JPEG</button>
  <button onclick="window.print()">Print / Save PDF</button>
  <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Send on WhatsApp</a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
document.getElementById('jpeg').addEventListener('click', async () => {
  // wait until html2canvas has drawn the page
  const canvas = await html2canvas(document.body, {
    scale: 1.5,
    backgroundColor: '#ffffff',
    windowWidth: 800, // same layout on phone and desktop
    onclone: (copy) => { copy.body.style.width = '800px'; },
    ignoreElements: (el) => el.classList.contains('no-print'),
  });

  const link = document.createElement('a');
  link.href = canvas.toDataURL('image/jpeg', 0.9);
  link.download = 'invoice-FR-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}.jpg';
  link.click();
});
</script>

</body>
</html>