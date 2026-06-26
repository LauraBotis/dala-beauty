@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content mt-4 p-4 rounded-4 shadow-sm bg-white">
    <h2 class="dashboard-title mb-3">
        Panou de administrare
    </h2>

    <p class="mb-2">Bun venit, <strong>{{ Auth::user()->first_name }}</strong>!</p>
    <p class="mb-4">Aici poți gestiona produsele, categoriile, comenzile și utilizatorii.</p>

    <div class="row g-4 mt-2">

        <div class="col-md-4">
            <div class="card dashboard-card text-center border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <i class="bi bi-box-seam fs-1"></i>
                    <h5 class="card-title mt-3">Produse</h5>
                    <p class="fs-4 fw-bold">{{ $totalProducts }}</p>
                    <a href="{{ route('admin.products.index') }}" class="stretched-link text-decoration-none text-purple">Gestionează</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card text-center border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <i class="bi bi-tags fs-1"></i>
                    <h5 class="card-title mt-3">Categorii</h5>
                    <p class="fs-4 fw-bold">{{ $totalCategories }}</p>
                    <a href="{{ route('admin.categories.index') }}" class="stretched-link text-decoration-none text-purple">Gestionează</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card text-center border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <i class="bi bi-people fs-1"></i>
                    <h5 class="card-title mt-3">Utilizatori</h5>
                    <p class="fs-4 fw-bold">{{ $totalUsers }}</p>
                    <a href="{{ route('admin.users.index') }}" class="stretched-link text-decoration-none text-purple">Gestionează</a>
                </div>
            </div>
            
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card text-center border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <i class="bi bi-star fs-1"></i>
                    <h5 class="card-title mt-3">Branduri</h5>
                    <p class="fs-4 fw-bold">{{ $totalBrands }}</p>
                    <a href="{{ route('admin.brands.index') }}" class="stretched-link text-decoration-none text-purple">Gestionează</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card text-center border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <i class="bi bi-bag fs-1"></i>
                    <h5 class="card-title mt-3">Comenzi</h5>
                    <p class="fs-4 fw-bold">{{ $ordersCount }}</p>
                    <a href="{{ route('admin.orders.index') }}" class="stretched-link text-decoration-none text-purple">Vezi comenzi</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card text-center border-0 shadow-sm h-100 rounded-4">
                <div class="card-body">
                    <i class="bi bi-ticket-perforated fs-1"></i>
                    <h5 class="card-title mt-3">Cod activ</h5>
                    @if($activeDiscount)
                        <p class="fs-5 fw-bold">{{ $activeDiscount->code }}</p>
                    @else
                        <p class="text-muted">Niciun cod activ</p>
                    @endif
                    <a href="{{ route('admin.discount_codes.index') }}" class="stretched-link text-decoration-none text-purple">Vezi coduri</a>
                </div>
            </div>
        </div>
</div>

</div>
@endsection
