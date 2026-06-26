@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">
        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <div class="col-md-8" id="favorites-section">
            <div class="card p-4 shadow-sm">
                <h3 class="favorites-title fw-bold mb-4">
                    Produsele mele favorite
                </h3>

                @if($favorites->isEmpty())
                    <div class="profile-alert mb-0">
                        Nu ai adăugat încă produse la favorite.
                    </div>
                @else
                    <div class="row row-cols-2 row-cols-md-3 g-3" id="favorites-grid">
                        @foreach($favorites as $product)
                            <div class="col favorite-card">
                                <div class="card h-100 shadow-sm small-product-card">

                                    @if ($product->mainImage)
                                        <img src="{{ asset('storage/' . $product->mainImage->image_path) }}"
                                             class="card-img-top rounded-2 img-fluid favorite-product-image"
                                             alt="{{ $product->name }}">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}"
                                             class="card-img-top rounded-2 img-fluid favorite-product-image no-image"
                                             alt="Fără imagine">
                                    @endif

                                    <div class="card-body px-2 py-2 favorite-card-body">
                                        <h6 class="card-title fw-semibold mb-1 favorite-product-title">
                                            {{ $product->name }}
                                        </h6>

                                        <p class="text-muted small mb-1">
                                            Brand: {{ $product->brand->name ?? '-' }}
                                        </p>

                                        <p class="fw-bold text-purple mb-2 favorite-product-price">
                                            {{ number_format($product->price, 2) }} lei
                                        </p>

                                        <div class="d-flex flex-column gap-2">
                                            <a href="{{ route('product.show', $product->slug) }}"
                                               class="btn btn-purple btn-sm rounded-pill px-3">
                                                Detalii produs
                                            </a>

                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm rounded-pill js-favorite-toggle"
                                                    data-product-id="{{ $product->id }}"
                                                    data-remove-card="1">
                                                <i class="bi bi-heartbreak me-1"></i>
                                                Elimină de la favorite
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection