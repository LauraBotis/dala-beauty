@extends('layouts.app')

@section('content')
<div class="dala-container py-5 search-page">

    {{-- Header rezultate --}}
    <div class="search-results-header mb-4">
        <h3 class="search-results-title">
            Rezultate pentru: <span class="search-term">{{ $query }}</span>
        </h3>

        @if($query !== '')
            <div class="search-results-meta">
                {{ $products->count() }} rezultat(e) găsite
            </div>
        @endif
    </div>

    @if($query === '')
        <div class="search-hint">
            Introdu un termen de căutare.
        </div>

    @elseif($products->count())
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">

                        <a href="{{ route('product.show', $product->slug) }}">
                            @if($product->mainImage)
                                <img
                                    src="{{ asset('storage/' . $product->mainImage->image_path) }}"
                                    class="card-img-top"
                                    alt="{{ $product->name }}"
                                >
                            @else
                                <img
                                    src="{{ asset('images/placeholder.png') }}"
                                    class="card-img-top"
                                    alt="No image"
                                >
                            @endif
                        </a>

                        <div class="card-body d-flex flex-column text-center">

                            @if($product->category)
                                <a href="{{ route('products.byCategory', $product->category->slug) }}"
                                class="product-category category-link">
                                    {{ $product->category->name }}
                                </a>
                            @endif

                            @if($product->brand)
                                <a href="{{ route('brands.show', $product->brand->slug) }}"
                                class="product-brand brand-link">
                                    {{ $product->brand->name }}
                                </a>
                            @endif

                            <div class="product-name mb-2">
                                <a href="{{ route('product.show', $product->slug) }}" class="search-product-link">
                                    {{ $product->name }}
                                </a>
                            </div>

                            @if(!is_null($product->price ?? null))
                                <div class="product-price">
                                    {{ number_format($product->price, 2) }} lei
                                </div>
                            @endif

                            <div class="mt-auto">
                                <a href="{{ route('product.show', $product->slug) }}" class="btn btn-dala w-100">
                                    Vezi produsul
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>

    @else
        <div class="search-empty">
            <div class="search-empty-icon">
                <i class="bi bi-search"></i>
            </div>

            <div class="search-empty-title">
                Nu am găsit rezultate pentru <strong>{{ $query }}</strong>
            </div>

            <div class="search-empty-text">
                Încearcă un alt termen sau caută după numele unui brand ori produs.
            </div>

            <a href="{{ route('welcome') }}" class="btn btn-dala-outline">
                Înapoi acasă
            </a>
        </div>
    @endif

</div>
@endsection
