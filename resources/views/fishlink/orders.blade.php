@extends('fishlink.layout')
@section('title','My orders')
@section('content')
<div class="section-head"><div><h1>My orders</h1><p>Track your order requests.</p></div></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Product</th><th>Seller</th><th>Buyer</th><th>Quantity</th><th>Delivery location</th><th>Status</th></tr></thead><tbody>
@forelse($orders as $order)<tr><td>{{ $order->product_name }}</td><td>{{ $order->seller_name }}</td><td>{{ $order->buyer_name }}</td><td>{{ $order->quantity }} {{ $order->unit }}</td><td>{{ $order->delivery_address }}</td><td><span class="status">{{ $order->status }}</span></td></tr>@empty<tr><td colspan="6">No orders yet. Explore the marketplace to request seafood.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
