@extends('fishlink.layout')
@section('title', $product->exists ? 'Edit listing' : 'Add listing')
@section('content')
<div class="section-head"><div><h1>{{ $product->exists ? 'Edit listing' : 'Add a new listing' }}</h1><p>Share your fresh catch with the community.</p></div><a class="btn soft" href="{{ route('seller') }}">← Back</a></div>
<form class="panel form-panel" method="POST" action="{{ $product->exists ? route('products.update',$product) : route('products.store') }}">
@csrf @if($product->exists) @method('PUT') @endif
<div class="form-grid">
<div class="field full"><label>Fish / seafood name</label><input name="name" value="{{ old('name',$product->name) }}" placeholder="e.g. Fresh siakap" required></div>
<div class="field"><label>Category</label><select name="category">@foreach(['Seafood','Prawn','Crab','Shellfish'] as $c)<option @selected(old('category',$product->category)===$c)>{{ $c }}</option>@endforeach</select></div>
<div class="field"><label>Price (RM)</label><input type="number" min="0.01" step="0.01" name="price" value="{{ old('price',$product->price) }}" required></div>
<div class="field"><label>Available stock</label><input type="number" min="0" name="stock" value="{{ old('stock',$product->stock ?? 0) }}" required></div>
<div class="field"><label>Unit</label><select name="unit">@foreach(['kg','pack','piece'] as $u)<option @selected(old('unit',$product->unit ?? 'kg')===$u)>{{ $u }}</option>@endforeach</select></div>
<div class="field"><label>Product icon</label><select name="emoji">@foreach(['🐟','🐠','🦐','🦑','🦀','🦪'] as $e)<option @selected(old('emoji',$product->emoji ?? '🐟')===$e)>{{ $e }}</option>@endforeach</select></div>
<div class="field full"><label>Seller location</label><input name="location" value="{{ old('location',$product->location) }}" placeholder="Town, State" required></div>
<div class="field full"><label>Description</label><textarea name="description" placeholder="Describe your seafood...">{{ old('description',$product->description) }}</textarea></div>
<div class="field full checkbox-field"><label><input type="checkbox" name="delivery_available" value="1" @checked(old('delivery_available',$product->delivery_available))> Delivery available</label></div>
</div><button class="btn primary">Save listing</button>
</form>
@endsection
