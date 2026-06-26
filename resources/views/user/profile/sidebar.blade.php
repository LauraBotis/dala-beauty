<div class="list-group shadow-sm profile-sidebar">
    <a href="{{ route('profil.show') }}" class="list-group-item list-group-item-action {{ request()->routeIs('profil.show') ? 'active' : '' }}">
        <i class="bi bi-house me-2"></i> Contul meu
    </a>

    <a href="{{ route('profil.personal') }}" class="list-group-item list-group-item-action {{ request()->routeIs('profil.personal') ? 'active' : '' }}">
        <i class="bi bi-person-circle me-2"></i> Detalii cont
    </a>

    <a href="{{ route('profil.orders') }}" class="list-group-item list-group-item-action {{ request()->routeIs('profil.orders') ? 'active' : '' }}">
        <i class="bi bi-bag-check me-2"></i> Comenzile mele
    </a>

    <a href="{{ route('profil.favorite') }}" class="list-group-item list-group-item-action {{ request()->routeIs('profil.favorite') ? 'active' : '' }}">
        <i class="bi bi-heart me-2"></i> Produse favorite
    </a>

    <a href="{{ route('profil.reviews') }}" class="list-group-item list-group-item-action">
        <i class="bi bi-chat-left-text me-2"></i> Recenziile oferite
    </a>

    <a href="{{ route('profil.password.form') }}" class="list-group-item list-group-item-action {{ request()->routeIs('profil.password.form') ? 'active' : '' }}">
        <i class="bi bi-shield-lock me-2"></i> Modifică parola
    </a>

    <a href="{{ route('profil.security') }}" class="list-group-item list-group-item-action {{ request()->routeIs('profil.security') ? 'active' : '' }}">
    <i class="bi bi-shield-check me-2"></i> Securitate cont
</a>
</div>
