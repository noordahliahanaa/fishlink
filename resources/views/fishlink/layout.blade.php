<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FishLink') | Seafood Marketplace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/fishlink.css') }}">
</head>
<body>
<header class="topbar">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark">🐟</span> FishLink</a>
    <div class="top-actions">
        <form action="{{ route('language', ['language' => 'en']) }}" method="POST" class="inline-form">@csrf
            <select class="language-select" onchange="this.form.action='/language/'+this.value;this.form.submit()">
                <option value="en" @selected(app()->getLocale()==='en')>English</option>
                <option value="ms" @selected(app()->getLocale()==='ms')>Bahasa Melayu</option>
                <option value="zh" @selected(app()->getLocale()==='zh')>中文</option>
            </select>
        </form>
        @if(session('fishlink_user'))
            <form method="POST" action="{{ route('mode', ['mode' => session('fishlink_user.role') === 'seller' ? 'buyer' : 'seller']) }}" class="inline-form">@csrf
                <button class="btn soft small">⇄ {{ session('fishlink_user.role') === 'seller' ? 'Buyer mode' : 'Seller mode' }}</button>
            </form>
            <span class="avatar">{{ strtoupper(substr(session('fishlink_user.name'),0,1)) }}</span>
        @else
            <a class="btn primary small" href="{{ route('login') }}">Log in</a>
        @endif
    </div>
</header>
<div class="layout">
    <aside class="sidebar">
        <div class="nav-label">MENU</div>
        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">⌂ <span>Home / Marketplace</span></a>
        <a class="nav-link {{ request()->routeIs('chats') ? 'active' : '' }}" href="{{ route('chats') }}">▤ <span>Chats</span></a>
        <a class="nav-link {{ request()->routeIs('orders') ? 'active' : '' }}" href="{{ route('orders') }}">▣ <span>My orders</span></a>
        @if(session('fishlink_user.role') === 'seller')
            <a class="nav-link {{ request()->routeIs('seller') ? 'active' : '' }}" href="{{ route('seller') }}">▦ <span>Seller dashboard</span></a>
        @endif
        <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">● <span>Profile</span></a>
        <div class="nav-divider"></div>
        <a class="nav-link {{ request()->routeIs('reviews*') ? 'active' : '' }}" href="{{ route('reviews') }}">★ <span>Reviews</span></a>
        <a class="nav-link {{ request()->routeIs('reports*') ? 'active' : '' }}" href="{{ route('reports.create') }}">⚑ <span>Report</span></a>
        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">ⓘ <span>About us</span></a>
        @if(session('fishlink_user'))
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link nav-button">↪ <span>Log out</span></button></form>
        @endif
    </aside>
    <main class="content">
        @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert error"><strong>Please check the form:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('content')
    </main>
</div>
<nav class="mobile-nav">
    <a href="{{ route('home') }}">⌂<small>Home</small></a>
    <a href="{{ route('orders') }}">▣<small>Orders</small></a>
    <a href="{{ route('reviews') }}">★<small>Reviews</small></a>
    <a href="{{ route('profile') }}">●<small>Profile</small></a>
    @if(session('fishlink_user.role')==='seller')<a href="{{ route('seller') }}">▦<small>Seller</small></a>@endif
</nav>
<script src="{{ asset('js/fishlink.js') }}"></script>
</body>
</html>
