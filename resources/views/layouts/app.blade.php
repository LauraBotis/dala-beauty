<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <title>{{ config('app.name', 'DALA') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap" rel="stylesheet">


    <script>
        window.routes = {
            favoriteToggle: "{{ route('favorite.toggle') }}",
            login: "{{ route('login') }}"
        };
    </script>

    <!-- Vite -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app">
        @include('user.partials.discount_banner')

        @if (request()->is('cart'))
            @include('user.partials.navbar_cart')
        @else
            @include('user.partials.user_navbar')
        @endif

        @if (!request()->is('cart') && !request()->is('comenzile-mele'))
            @include('user.partials.category_menu')
        @endif

        <main class="py-4">
            <div class="dala-container">
                @yield('content')
            </div>
        </main>
        
        @include('user.partials.shipping_cost_banner')
        @include('user.partials.footer')
    </div>

    <!-- Bootstrap JS (dropdowns, collapse etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scripturi injectate din pagini -->
    @stack('scripts')
</body>
</html>
