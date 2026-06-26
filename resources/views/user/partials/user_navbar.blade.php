<nav class="navbar custom-navbar sticky-top">
    <div class="container d-flex align-items-center justify-content-between">

        <a href="{{ route('welcome') }}" class="navbar-logo d-flex align-items-center">
            <img src="{{ asset('images/logo-dala6.png') }}" alt="DALA Logo" class="logo-img">
        </a>

        <form action="{{ route('search') }}" method="GET" class="search-wrapper">
            <i class="bi bi-search search-icon"></i>
            <input
                type="text"
                name="query"
                class="form-control search-input"
                placeholder="Caută produse, branduri..."
                value="{{ request('query') }}"
            >
        </form>

        <div class="nav-icons d-flex align-items-center">

            @guest
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="bi bi-person-circle me-1"></i>
                    <span>Autentificare</span>
                </a>
            @else
                <div class="nav-account-wrapper">
                    <a href="#" class="dropdown-toggle nav-account-link " id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle me-1"></i>
                        <span>Contul meu</span>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="{{ route('profil.show') }}">Profilul meu</a></li>
                        <li><a class="dropdown-item" href="{{ route('profil.orders') }}">Comenzile mele</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item" type="submit">Deconectare</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endguest

            @auth
                @php
                    $favoritesCount = auth()->user()->favorites()->count() ?? 0;
                @endphp
                <a href="{{ route('profil.favorite') }}" class="nav-link position-relative">
                    <i class="bi bi-heart"></i>
                    <span id="favorite-badge"
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger 
                        {{ $favoritesCount == 0 ? 'd-none' : '' }}">
                        {{ $favoritesCount }}
                    </span>
                </a>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="bi bi-heart"></i>
                </a>
            @endguest

            @auth
                @php
                    $cart = auth()->user()->cart;
                    $cartCount = $cart && $cart->items ? $cart->items->sum('quantity') : 0;
                @endphp
                <a href="{{ route('cart.index') }}" class="nav-link position-relative d-flex align-items-center">
                    <i class="bi bi-bag"></i>
                    <span id="cart-badge"
                          class="cart-badge position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger
                          {{ $cartCount ? '' : 'd-none' }}">
                        {{ $cartCount }}
                    </span>
                </a>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="bi bi-bag"></i>
                </a>
            @endguest

        </div>
    </div>
</nav>
