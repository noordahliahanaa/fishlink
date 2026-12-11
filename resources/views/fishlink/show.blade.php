@extends('fishlink.layout')
@section('title',$product->name)
@section('content')
<div class="section-head"><div><h1>Product details</h1><p>Review the product and seller information.</p></div><a class="btn soft" href="{{ route('home') }}">← Marketplace</a></div>
<div class="detail-grid"><div class="detail-art">{{ $product->emoji }}</div><section class="panel detail-panel"><span class="status">{{ $product->stock > 0 ? 'Available' : 'Sold out' }}</span><h1>{{ $product->name }}</h1><div class="detail-price">RM {{ number_format($product->price,2) }} / {{ $product->unit }}</div><p>{{ $product->description }}</p><p>📍 {{ $product->location }}</p><p>Seller: <strong>{{ $product->seller_name }}</strong></p><p>Stock: {{ $product->stock }} {{ $product->unit }}</p><p>{{ $product->delivery_available ? '🚚 Delivery available' : '📍 Pickup only' }}</p>
@if($product->stock > 0)
<form method="POST" action="{{ route('orders.store',$product) }}">@csrf
<div class="field"><label>Quantity ({{ $product->unit }})</label><input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" required></div>
<div class="field"><label>Delivery / pickup location</label><input name="delivery_address" placeholder="Enter your area or address" required></div>
<div class="field"><label>Note to seller (optional)</label><textarea name="note"></textarea></div>
<button class="btn primary full">Request order</button></form>
@else<p class="muted">This item is currently sold out.</p>@endif
</section></div>
@endsection
