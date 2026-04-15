<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thai Orchid</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<nav>
    <div class="container nav-container">
        <div class="logo">
            <a href="{{ route('home') }}">Thai Orchid</a>
        </div>

        <div class="nav-links">
            <a href="{{ route('menu.index') }}">Menu</a>
            <a href="{{ route('contact.index') }}">Contact</a>


            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>

@yield('content')

<footer class="footer">
    <div class="container">
        <p>© {{ date('Y') }} Thai Orchid. Fresh flavours, warm service.</p>
    </div>
</footer>
</body>
</html>
