<div class="dala-container my-5 featured-products">
    <h2 class="text-center mb-4 featured-title">
        <i class="bi bi-stars me-2"></i>Produse populare
    </h2>


    @php
        $favIds = $favoritesIds ?? [];
    @endphp

    <div class="row row-cols-2 row-cols-md-4 g-4">
        @foreach($products as $product)
            @php
                $isFav = in_array($product->id, $favIds);
            @endphp

            <div class="col">
            <div class="card h-100 shadow-sm p-2 small-product-card">

                {{-- Imagine produs --}}
                @if ($product->mainImage && $product->mainImage->image_path)
                    <img src="{{ asset('storage/' . $product->mainImage->image_path) }}"
                        class="card-img-top rounded-2 img-fluid featured-img"
                        alt="{{ $product->name }}">
                @else
                    <img src="{{ asset('images/no-image.png') }}"
                        class="card-img-top rounded-2 img-fluid featured-img"
                        alt="Fără imagine">
                @endif

                {{-- Detalii produs --}}
                <div class="card-body px-2 py-2 d-flex flex-column justify-content-between">
                    <h6 class="card-title fw-semibold mb-1">{{ $product->name }}</h6>

                    <p class="text-purple fw-bold mb-2">
                        {{ number_format($product->price, 2) }} lei
                    </p>

                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="{{ route('product.show', $product->slug) }}"
                        class="btn btn-purple btn-sm rounded-pill px-3">
                            Vezi produs
                        </a>

                        @auth
                            <button type="button"
                                    class="btn btn-outline-danger btn-sm rounded-pill js-favorite-toggle"
                                    data-product-id="{{ $product->id }}">
                                <i class="bi {{ $isFav ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>
                                {{ $isFav ? 'Elimină de la favorite' : 'Adaugă la favorite' }}
                            </button>
                        @endauth
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>
