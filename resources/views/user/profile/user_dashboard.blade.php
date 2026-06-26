@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <div class="col-md-8">
            <div class="card p-4 shadow-sm mb-4 profile-header-card">
                <h2 class="fw-bold" style="font-family: 'Playfair Display', serif;">
                    Bun venit, {{ auth()->user()->first_name }}!
                </h2>
                <p class="text-muted mb-0">Aici poți vizualiza activitatea ta pe platformă.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card text-center p-3 h-100 profile-stat-card position-relative">
                        <i class="bi bi-bag-check fs-1 text-purple mb-2"></i>
                        <h5 class="fw-bold">Comenzi</h5>
                        <p class="mb-0">{{ $ordersCount ?? 0 }}</p>

                        <a href="{{ route('profil.orders') }}" class="stretched-link"></a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center p-3 h-100 profile-stat-card position-relative">
                        <i class="bi bi-heart fs-1 text-danger mb-2"></i>
                        <h5 class="fw-bold">Favorite</h5>
                        <p class="mb-0">{{ $favoritesCount ?? 0 }}</p>

                        <a href="{{ route('profil.favorite') }}" class="stretched-link"></a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card text-center p-3 h-100 profile-stat-card position-relative">
                        <i class="bi bi-chat-left-text fs-1 text-info mb-2"></i>
                        <h5 class="fw-bold">Recenzii</h5>
                        <p class="mb-0">{{ $reviewsCount ?? 0 }}</p>

                        <a href="{{ route('profil.reviews') }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
