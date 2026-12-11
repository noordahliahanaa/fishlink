@extends('fishlink.layout')
@section('title','Profile')
@section('content')
<div class="section-head"><div><h1>Profile</h1><p>Your FishLink account details.</p></div></div>
<section class="panel">
@if(session('fishlink_user'))
<div class="profile-row"><div class="avatar large">{{ strtoupper(substr(session('fishlink_user.name'),0,1)) }}</div><div><h2>{{ session('fishlink_user.name') }}</h2><p class="muted">{{ session('fishlink_user.email') }}</p></div></div>
<p><strong>Current mode:</strong> {{ ucfirst(session('fishlink_user.role')) }}</p>
<form method="POST" action="{{ route('mode',['mode'=>session('fishlink_user.role')==='seller'?'buyer':'seller']) }}">@csrf<button class="btn soft">Switch to {{ session('fishlink_user.role')==='seller'?'Buyer':'Seller' }} mode</button></form>
<form method="POST" action="{{ route('logout') }}" class="top-gap">@csrf<button class="btn danger">Log out</button></form>
@else<p>You are browsing as a guest.</p><a class="btn primary" href="{{ route('login') }}">Log in</a>@endif
</section>
@endsection
