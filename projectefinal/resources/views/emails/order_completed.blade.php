<h2>Gràcies per la teva comanda!</h2>

<p><strong>Número de comanda:</strong> {{ $order->order_number }}</p>
<p><strong>Total:</strong> {{ $order->total_price }} €</p>
<p><strong>Data:</strong> {{ $order->created_at }}</p>

<p>La teva comanda ha estat finalitzada correctament 🍕</p>