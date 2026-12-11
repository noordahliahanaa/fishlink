@extends('fishlink.layout')
@section('title','Reviews')
@section('content')
<div class="section-head"><div><h1>Seller reviews</h1><p>Feedback from the FishLink community.</p></div></div>
@if(session('fishlink_user'))
<form class="panel" method="POST" action="{{ route('reviews.store') }}">@csrf<h2>Write a review</h2>
<div class="form-grid"><div class="field"><label>Seller name</label><input name="seller_name" required placeholder="Seller name"></div><div class="field"><label>Rating</label><select name="rating">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ str_repeat('★',$i) }} ({{ $i }}/5)</option>@endfor</select></div><div class="field full"><label>Your feedback</label><textarea name="comment" required></textarea></div></div><button class="btn primary">Publish review</button></form>
@else<div class="notice">Log in to submit a review.</div>@endif
<section class="panel">@forelse($reviews as $review)<div class="review-item"><strong>{{ $review->buyer_name }}</strong> · <span class="muted">{{ $review->seller_name }}</span><div class="stars">{{ str_repeat('★',$review->rating) }}{{ str_repeat('☆',5-$review->rating) }}</div><p>{{ $review->comment }}</p></div>@empty<p class="muted">No reviews yet. Be the first to share feedback.</p>@endforelse</section>
@endsection
