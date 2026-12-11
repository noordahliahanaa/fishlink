@extends('fishlink.layout')
@section('title','Seller dashboard')
@section('content')
<div class="section-head"><div><h1>Seller dashboard</h1><p>Manage your seafood listings and incoming orders.</p></div><a class="btn primary" href="{{ route('products.create') }}">＋ Add listing</a></div>
<div class="stats"><div class="stat"><small>Active listings</small><strong>{{ $products->where('stock','>',0)->count() }}</strong></div><div class="stat"><small>Sold out</small><strong>{{ $products->where('stock',0)->count() }}</strong></div><div class="stat"><small>Orders received</small><strong>{{ $orders->count() }}</strong></div></div>
<section class="panel"><h2>My listings</h2><div class="table-wrap"><table><thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($products as $product)<tr><td>{{ $product->emoji }} {{ $product->name }}</td><td>RM {{ number_format($product->price,2) }}</td><td>{{ $product->stock }} {{ $product->unit }}</td><td><span class="status {{ $product->stock ? '' : 'out' }}">{{ $product->stock ? 'Available' : 'Sold out' }}</span></td><td class="actions"><a class="btn soft small" href="{{ route('products.edit',$product) }}">Edit</a><form method="POST" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('Delete this listing?')">@csrf @method('DELETE')<button class="btn danger small">Delete</button></form></td></tr>
@empty<tr><td colspan="5">You have not added any listings yet.</td></tr>@endforelse
</tbody></table></div><p class="muted small-text">Listings with zero stock are automatically hidden from the buyer marketplace.</p></section>

<section class="panel">
    <h2>Recent order requests</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Buyer</th>
                    <th>Quantity</th>
                    <th>Delivery location</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->product_name }}</td>
                        <td>{{ $order->buyer_name }}</td>
                        <td>{{ $order->quantity }} {{ $order->unit }}</td>
                        <td>{{ $order->delivery_address }}</td>

                        <td>
                            <span class="status">
                                {{ $order->status }}
                            </span>
                        </td>

                        <td class="actions">
                            @if($order->status === 'Requested')

                                <form method="POST"
                                    action="{{ route('orders.updateStatus', $order) }}">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden"
                                        name="status"
                                        value="Accepted">

                                    <button type="submit"
                                        class="btn soft small">
                                        Accept
                                    </button>
                                </form>

                                <form method="POST"
                                    action="{{ route('orders.updateStatus', $order) }}"
                                    onsubmit="return confirm('Are you sure you want to reject this order?')">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden"
                                        name="status"
                                        value="Rejected">

                                    <button type="submit"
                                        class="btn danger small">
                                        Reject
                                    </button>
                                </form>

                            @else
                                <span class="muted small-text">
                                    Processed
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6">No orders received yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
