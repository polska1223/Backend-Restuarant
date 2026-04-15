@extends('layouts.app')

@section('content')
<section class="section-spacing">
    <div class="container detail-grid">
        <div>
            @if($dish->image)
                <img class="detail-image" src="{{ $dish->image }}" alt="{{ $dish->name }}">
            @endif
        </div>
        <div class="detail-card">
            <span class="eyebrow">{{ $dish->category }}</span>
            <h1>{{ $dish->name }}</h1>
            <p class="detail-price">€{{ number_format($dish->price, 2) }}</p>
            <p>{{ $dish->description }}</p>
            <a class="button-primary" href="{{ route('contact.index') }}">Order information</a>
        </div>
    </div>
</section>
@endsection
