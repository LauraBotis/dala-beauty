@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-4 px-md-5">
    <h2 class="category-title">
        {{ $category->name }}
    </h2>

    @if ($products->count())
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @foreach ($products as $product)
                <div class="col">
                    <div class="product-card card h-100">
                        @if ($product->mainImage)
                            <img src="{{ asset('storage/' . $product->mainImage->image_path) }}"
                                 class="card-img-top"
                                 alt="{{ $product->name }}">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                 class="card-img-top"
                                 alt="Fără imagine">
                        @endif

                       <div class="card-body d-flex flex-column">
                            <h5 class="product-name">
                                {{ $product->name }}
                            </h5>
                            <p class="product-brand">
                                {{ $product->brand->name ?? '-' }}
                            </p>

                            @php
                                $activeVariants = $product->variants->where('is_active', true);
                                $hasActiveVariants = $activeVariants->count() > 0;
                                $displayPrice = $hasActiveVariants
                                    ? ($activeVariants->where('price', '>', 0)->min('price') ?? $product->price)
                                    : $product->price;
                            @endphp

                            <p class="product-price">
                                @if($hasActiveVariants)
                                    de la {{ number_format($displayPrice, 2) }} lei
                                @else
                                    {{ number_format($displayPrice, 2) }} lei
                                @endif
                            </p>

                            <a href="{{ route('product.show', $product->slug) }}" class="btn btn-purple mt-auto">
                                Vezi produs
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @else
        <p class="text-muted">Nu există produse în această categorie.</p>
    @endif
</div>
@endsection
