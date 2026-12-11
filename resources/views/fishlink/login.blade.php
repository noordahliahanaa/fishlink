@extends('fishlink.layout')
@section('title','Log in')
@section('content')
<div class="auth-wrap"><form class="auth-card" method="POST" action="{{ route('login.submit') }}">@csrf
    <div class="brand"><span class="brand-mark">🐟</span> FishLink</div><h1>Welcome aboard!</h1><p class="muted">Enter demo details to explore the marketplace.</p>
    <div class="field"><label>Your name</label><input name="name" value="{{ old('name') }}" placeholder="e.g. Aina" required></div>
    <div class="field"><label>Email address</label><input type="email" name="email" value="{{ old('email') }}" placeholder="aina@email.com" required></div>
    <div class="field"><label>Continue as</label><select name="role"><option value="buyer">Buyer</option><option value="seller">Seller</option></select></div>
    <button class="btn primary full">Continue to FishLink</button><p class="notice">Prototype login uses a Laravel session. It is not a production authentication system and does not use passwords.</p>
</form></div>
@endsection
