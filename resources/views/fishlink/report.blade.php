@extends('fishlink.layout')
@section('title','Report an issue')
@section('content')
<div class="section-head"><div><h1>Report an issue</h1><p>Help keep FishLink safe and trustworthy.</p></div></div>
@if(!session('fishlink_user'))<div class="notice">Please <a href="{{ route('login') }}">log in</a> before submitting a report.</div>@else
<form class="panel form-panel" method="POST" action="{{ route('reports.store') }}">@csrf
<h2>Submit a report</h2><div class="field"><label>What are you reporting?</label><select name="type"><option>Suspicious seller</option><option>Incorrect product information</option><option>Scam or payment issue</option><option>Inappropriate content</option><option>Other</option></select></div>
<div class="field"><label>Description</label><textarea name="description" required placeholder="Tell us what happened..."></textarea></div><button class="btn primary">Submit report</button></form>@endif
@endsection
