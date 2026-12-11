@extends('fishlink.layout')
@section('title','Marketplace')
@section('content')
<section class="hero">
    <div><span class="eyebrow">LOCAL CATCH · LOCAL COMMUNITY</span><h1>Fresh seafood,<br>closer to you.</h1>
    <p>Connect directly with local fishermen and discover fresh catches from your community.</p>
    <a class="btn hero-button" href="#products">Explore marketplace →</a></div><div class="hero-art">🦐🐟</div>
</section>
<div class="section-head" id="products"><div><h2>Discover fresh seafood</h2><p>Find trusted local sellers and available catches.</p></div>
@if(session('fishlink_user.role')==='seller')<a class="btn primary" href="{{ route('products.create') }}">＋ Add listing</a>@endif
</div>
<form class="toolbar" method="GET" action="{{ route('home') }}">
    <input class="search-input" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="⌕  Search fish, seller or location...">
    <select name="category"><option value="All">All categories</option>@foreach($categories as $category)<option value="{{ $category }}" @selected(($filters['category'] ?? 'All')===$category)>{{ $category }}</option>@endforeach</select>
    <select name="location"><option value="All">All locations</option>@foreach(['Kedah','Perlis','Penang','Perak','Selangor','Johor','Kelantan','Terengganu','Sabah','Sarawak'] as $place)<option value="{{ $place }}" @selected(($filters['location'] ?? 'All')===$place)>{{ $place }}</option>@endforeach</select>
    <label class="delivery-check"><input type="checkbox" name="delivery" value="1" @checked(($filters['delivery'] ?? false))> Delivery available</label>
    <button class="btn primary">Filter</button><a class="btn soft" href="{{ route('home') }}">Reset</a>
</form>
<div class="product-grid">
@forelse($products as $product)
    <article class="product-card">
        <div class="product-art"><span class="stock-tag">{{ $product->delivery_available ? '🚚 Delivery' : '📍 Pickup' }}</span>{{ $product->emoji }}</div>
        <div class="product-body"><div class="product-title"><h3>{{ $product->name }}</h3><strong class="price">RM {{ number_format($product->price,2) }}</strong></div>
        <p class="meta">per {{ $product->unit }} · {{ $product->location }}</p><p class="seller-line">♟ {{ $product->seller_name }}</p>
        <p class="meta">Available: {{ $product->stock }} {{ $product->unit }}</p>
        <a class="btn primary full" href="{{ route('products.show',$product) }}">View details</a></div>
    </article>
@empty
    <div class="empty-state">🐟<h3>No available seafood found</h3><p>Try another search or remove some filters.</p></div>
@endforelse
</div>
@endsection
