@extends('layouts.app')

@section('content')
    <section class="page-header">
        <div class="container">
            <h1>Our Menu</h1>
            <p>Explore our freshly prepared Thai dishes.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="menu-grid">
                @foreach($dishes as $dish)
                    <div class="menu-card">
                        <img
                            class="card-image"
                            src="{{ $dish->image ? $dish->image : 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=900&q=80' }}"
                            alt="{{ $dish->name }}"
                        >

                        <div class="card-body">
                            <span class="card-category">{{ $dish->category }}</span>
                            <h3>{{ $dish->name }}</h3>
                            <p>{{ $dish->description }}</p>
                            <div class="price">€{{ number_format($dish->price, 2) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
