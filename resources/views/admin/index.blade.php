@extends('layouts.app')
@section('title', 'Admin')
@section('content')
<main class="container admin-container">
    <div class="admin-heading">
        <div><p class="eyebrow">KEZELŐPULT</p><h1>Webshop kezelése</h1></div>
        <a class="btn btn-outline btn-small" href="{{ route('home') }}">Weboldal megtekintése</a>
    </div>

    <div class="admin-tabs">
        <a href="{{ route('admin') }}" @class(['selected' => $tab === 'overview'])>Áttekintés</a>
        <a href="{{ route('admin', ['tab' => 'products']) }}" @class(['selected' => $tab === 'products'])>Termékek</a>
        <a href="{{ route('admin', ['tab' => 'orders']) }}" @class(['selected' => $tab === 'orders'])>Rendelések</a>
    </div>

    @if ($tab === 'overview')
        @include('admin._overview')
    @elseif ($tab === 'products')
        @include('admin._products')
    @else
        @include('admin._orders')
    @endif
</main>
@endsection
