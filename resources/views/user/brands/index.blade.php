@extends('layouts.app')

@section('content')
<div class="dala-container py-5">

    <div class="search-results-header mb-4">
        <h3 class="search-results-title">Branduri</h3>
        <div class="search-results-meta">Alege un brand pentru a vedea produsele disponibile</div>
    </div>

    <form method="GET" action="{{ route('brands.index') }}" class="mb-4">
        <div class="search-wrapper position-relative">
            <i class="bi bi-search search-icon"></i>
            <input type="text" name="q" class="form-control search-input"
                   placeholder="Caută brand..." value="{{ request('q') }}">
        </div>
    </form>

    <div class="row g-4">
        @forelse($brands as $brand)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('brands.show', $brand->slug) }}" class="brand-tile">
                    <div class="brand-tile-name">{{ $brand->name }}</div>
                    <div class="brand-tile-count">{{ $brand->products_count }} produse</div>
                </a>
            </div>
        @empty
            <div class="search-empty">
                <div class="search-empty-icon"><i class="bi bi-search"></i></div>
                <div class="search-empty-title">Nu am găsit branduri</div>
                <div class="search-empty-text">Încearcă un alt termen.</div>
                <a href="{{ route('brands.index') }}" class="btn btn-dala-outline">Resetează</a>
            </div>
        @endforelse
    </div>

</div>
@endsection
