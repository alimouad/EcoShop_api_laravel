<h1>Order Confirmation</h1>
<p>Thank you for your order #{{ $order->id }}.</p>
<p>Status: {{ $order->status }}</p>
<p>Total: ${{ number_format((float) $order->total_amount, 2) }}</p>

<ul>
    @foreach ($order->products as $product)
        <li>
            {{ $product->name }} x {{ $product->pivot->quantity }}
            (${{ number_format((float) $product->pivot->unit_price, 2) }})
        </li>
    @endforeach
</ul>
