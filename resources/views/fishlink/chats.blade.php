@extends('fishlink.layout')
@section('title','Chats')
@section('content')
<div class="section-head"><div><h1>Chats</h1><p>Buyer and seller communication.</p></div></div>
<section class="panel"><div class="empty-state">💬<h2>Start a conversation</h2><p>Messaging is part of the proposed FishLink experience. Real-time chat requires a messaging backend or a service such as Laravel Reverb.</p><a class="btn primary" href="{{ route('home') }}">Browse marketplace</a></div></section>
@endsection
