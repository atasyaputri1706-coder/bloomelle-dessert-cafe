
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Bloomelle Dessert Café')</title>
    @unless (request()->routeIs('admin.*'))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endunless

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">

    @unless (request()->routeIs('admin.*'))
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @endunless
</head>

<body class="{{ request()->routeIs('admin.*') ? 'admin-page' : (request()->routeIs('home') ? 'home-page' : 'inner-page') }}">

    @unless (request()->routeIs('admin.*'))
        <header class="navbar">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-name">Bloomelle</span>
                <span class="logo-subtitle">DESSERT CAFÉ</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>

                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about') ? 'active' : '' }}">
                    About Us
                </a>

                <a href="{{ route('menu') }}"
                   class="{{ request()->routeIs('menu') || request()->routeIs('detail') ? 'active' : '' }}">
                    Our Menu
                </a>

                <a href="{{ route('contact') }}"
                   class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                    Contact
                </a>
            </nav>
        </header>
    @endunless

    @if (request()->routeIs('admin.*'))
        @yield('content')
    @else
        <main class="site-main">
            @yield('content')
        </main>

        @unless (request()->routeIs('home'))
            <footer class="footer">
                <a href="{{ route('home') }}" class="footer-logo">
                    Bloomelle
                </a>

                <p>A little sweetness in every bloom.</p>

                <div class="footer-line"></div>

                <small>
                    © 2026 Bloomelle Dessert Café. All rights reserved.
                </small>
                <a href="{{ route('admin.login') }}" class="admin-login-link">
                    Admin Login
                </a>
            </footer>
        @endunless
    @endif

</body>
</html>
