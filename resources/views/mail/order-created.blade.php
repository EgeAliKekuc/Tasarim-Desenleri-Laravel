<p>Merhaba {{ $order->customer_name }},</p>
<p>#{{ $order->id }} numaralı siparişiniz alındı. Tutar: {{ number_format($order->amount, 2) }} TL
   ({{ $order->payment_method->label() }}).</p>
