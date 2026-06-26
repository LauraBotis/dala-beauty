<div class="admin-sidebar mt-4 ms-3">
    <h5>Admin Panel</h5>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('admin.products.index') }}">
                <i class="bi bi-box-seam"></i> Produse
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center" href="{{ route('admin.categories.index') }}">
                <i class="bi bi-tags me-2"></i> Categorii
            </a>

        </li>
        <li class="nav-item">
            <a class="nav-link text-dark d-flex align-items-center" href="{{ route('admin.brands.index') }}">
                <i class="bi bi-star me-2"></i> Branduri
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('admin.users.index') }}">
                <i class="bi bi-people"></i> Utilizatori
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center" href="{{ route('admin.orders.index') }}">
                <i class="bi bi-bag"></i> Comenzi
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.discount_codes.index') }}" class="nav-link {{ request()->routeIs('admin.discount_codes.*') ? 'active' : '' }}">
                <i class="bi bi-ticket-perforated me-2"></i> Coduri de reducere
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('admin.sliders.index') }}" class="nav-link">
                <i class="bi bi-images me-2"></i> Slidere Homepage
            </a>
        </li>
        
        <li class="nav-item">
        <a href="{{ route('admin.security') }}" class="nav-link">
            <i class="bi bi-shield-lock"></i> Securitate (2FA)
        </a>
        </li>
    </ul>
</div>
