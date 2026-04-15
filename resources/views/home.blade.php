@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="container hero-content">
            <h1>Authentic Thai Cuisine</h1>
            <p>
                Fresh flavours, warm service and a complete Laravel restaurant website.
                Discover our handcrafted dishes, explore the menu and contact the restaurant directly.
            </p>
            <a href="{{ route('menu.index') }}" class="btn">View Menu</a>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Why this project fits the case</h2>
                <p>Dynamic menu, admin management and customer contact features.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <h3>Dynamic Menu</h3>
                    <p>The dishes are loaded directly from the database using Laravel.</p>
                </div>

                <div class="feature-card">
                    <h3>Admin Management</h3>
                    <p>The restaurant owner can add, edit and delete dishes in the backend.</p>
                </div>

                <div class="feature-card">
                    <h3>Contact Messages</h3>
                    <p>Customers can send a message through the contact form and the admin can view it.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Featured Dishes</h2>
                <p>Popular choices from our menu.</p>
            </div>

            <div class="card-grid">
                @foreach($featuredDishes as $dish)
                    <div class="card">
                        <img
                            class="card-image"
                            src="{{ $dish->image ? $dish->image : 'https://images.unsplash.com/photo-1559847844-5315695dadae?auto=format&fit=crop&w=900&q=80' }}"
                            alt="{{ $dish->name }}"
                        >

                        <div class="card-body">
                            <span class="card-category">{{ $dish->category }}</span>
                            <h3>{{ $dish->name }}</h3>
                            <p>{{ $dish->description }}</p>
                            <div class="price">€{{ number_format($dish->price, 2) }}</div>
                            <a href="{{ route('menu.index') }}" class="btn-outline">See Full Menu</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
