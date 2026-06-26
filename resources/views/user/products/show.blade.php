@extends('layouts.app')

@section('content')
<div class="product-show-page">

    {{-- Alertă pentru coș --}}
    <div id="cart-alert"
         class="alert alert-purple position-fixed top-0 start-50 translate-middle-x mt-4 d-none shadow">
        <span id="cart-alert-text"></span>
    </div>

    <div class="dala-container py-5">
        <div class="row g-5 align-items-start">

            {{-- Imagine produs --}}
            <div class="col-md-6">

                @php
                    $mainImage = $product->mainImage
                        ? asset('storage/' . $product->mainImage->image_path)
                        : asset('images/no-image.png');
                @endphp

                <img id="main-product-image"
                    src="{{ $mainImage }}"
                    class="img-fluid rounded shadow-sm product-main-image mb-3"
                    alt="{{ $product->name }}">

                @if($product->images->count())
                    <div class="product-gallery">
                        @foreach($product->images as $image)
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                class="product-thumbnail"
                                alt="{{ $product->name }}"
                            >
                        @endforeach
                    </div>
                @endif

            </div>
            <div class="col-md-6">

                <h2 class="fw-bold product-title">
                    {{ $product->name }}
                </h2>

                <p class="text-muted mb-2 product-title">
                    Brand: {{ $product->brand->name ?? '-' }}
                </p>

                @php
                    $activeVariants = $product->variants
                        ? $product->variants->where('is_active', true)
                        : collect();

                    $hasActiveVariants = $activeVariants->count() > 0;

                    $minVariantPrice = $hasActiveVariants
                        ? ($activeVariants->where('price', '>', 0)->min('price') ?? $product->price)
                        : null;

                    $isSimpleProductInStock = ($product->stock ?? 0) > 0;
                @endphp

                <p class="h5 fw-semibold text-purple">
                    @if($hasActiveVariants)
                        de la <span id="display-price">{{ number_format($minVariantPrice, 2) }}</span> lei
                    @else
                        <span id="display-price">{{ number_format($product->price, 2) }}</span> lei
                    @endif
                </p>

                <hr>

                @if($hasActiveVariants)
                    <div class="mt-4">
                        <label for="variantSelect" class="form-label fw-semibold">
                            Alege varianta:
                        </label>

                        <select id="variantSelect" class="form-select">
                            <option value="">Selectează o variantă pentru a adăuga în coș</option>

                            @foreach($activeVariants as $v)
                                <option
                                    value="{{ $v->id }}"
                                    data-price="{{ $v->price ?: $product->price }}"
                                    data-stock="{{ $v->stock }}"
                                >
                                    {{ trim(($v->shade ?? '') . ' ' . ($v->quantity_label ?? '')) }}
                                </option>
                            @endforeach
                        </select>

                        <div class="mt-2">
                            <span class="fw-semibold">Preț variantă:</span>

                            <span class="text-purple fw-semibold">
                                <span id="variantPrice">-</span> lei
                            </span>
                        </div>

                        <div class="text-danger small mt-2 d-none" id="variantError">
                            Te rog alege o variantă înainte să adaugi în coș.
                        </div>
                    </div>
                @endif

                <div class="d-flex align-items-center mt-4 quantity-selector">

                    <form id="add-to-cart-form" class="d-flex align-items-center">
                        @csrf

                        <input type="hidden"
                               name="product_id"
                               value="{{ $product->id }}">

                        <input type="hidden"
                               name="product_variant_id"
                               id="product_variant_id">

                        <input type="number"
                                id="quantityInput"
                                name="quantity"
                                value="1"
                                min="1"
                                max="{{ !$hasActiveVariants ? $product->stock : 9999 }}"
                                class="form-control w-auto me-2">

                        <button type="submit"
                                class="btn btn-dala"
                                id="addToCartBtn"
                                @if($hasActiveVariants)
                                    disabled
                                @else
                                    {{ $isSimpleProductInStock ? '' : 'disabled' }}
                                @endif
                        >
                            @if($hasActiveVariants)
                                Adaugă în coș
                            @else
                                {{ $isSimpleProductInStock ? 'Adaugă în coș' : 'Stoc indisponibil' }}
                            @endif
                        </button>
                    </form>

                    @auth
                        <button type="button"
                                class="btn btn-outline-danger ms-2 js-favorite-toggle"
                                data-product-id="{{ $product->id }}">

                            <i class="bi {{ ($isFavorite ?? false) ? 'bi-heart-fill' : 'bi-heart' }} me-1"></i>

                            {{ ($isFavorite ?? false)
                                ? 'Elimină de la favorite'
                                : 'Adaugă la favorite' }}
                        </button>
                    @endauth

                </div>

                  @if(!$hasActiveVariants && $product->stock > 0 && $product->stock <= 5)
                        <div class="stock-warning mt-2">
                            ⚠ Stoc limitat: {{ $product->stock }} bucăți disponibile
                        </div>
                    @endif
            </div>
        </div>

        <div class="product-description-section">

            <h3 class="product-section-title">
                Descriere
            </h3>

            <div class="product-description">
                {!! nl2br(e($product->description)) !!}
            </div>

        </div>

        @auth
            <div class="mt-5 p-4 bg-white shadow-sm rounded product-description">

                @if($myReview)

                    <h4 class="mb-3 fw-bold">Recenzia ta</h4>

                    <div class="profile-alert mb-3">
                        Ai oferit deja o recenzie pentru acest produs.
                    </div>

                @else

                    <h4 class="mb-3 fw-bold">Scrie o recenzie</h4>

                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf

                        <input type="hidden"
                               name="product_id"
                               value="{{ $product->id }}">

                        <div class="mb-3 d-flex align-items-center">

                            <label for="rating" class="me-2 mb-0">
                                Rating:
                            </label>

                            <select name="rating"
                                    id="rating"
                                    class="form-select w-auto">

                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}">
                                        {{ $i }} ⭐
                                    </option>
                                @endfor

                            </select>
                        </div>

                        <div class="mb-3">

                            <label for="comment" class="form-label">
                                Comentariu:
                            </label>

                            <textarea name="comment"
                                      id="comment"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Scrie un comentariu..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-purple">
                            Trimite recenzia
                        </button>
                    </form>

                @endif
            </div>
        @endauth

        <div class="mt-5">

            <div class="card p-4 shadow-sm product-description">

                <h3 class="fw-bold mb-4 related-products-title">
                    Recenzii
                </h3>

                @forelse ($product->reviews as $review)

                    <div class="p-3 mb-3 bg-light border rounded">

                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <strong>
                                {{ $review->user->first_name }}
                                {{ $review->user->last_name }}
                            </strong>

                            <span class="text-warning">
                                {{ str_repeat('⭐', $review->rating) }}
                            </span>
                        </div>

                        @if(!empty($review->comment))
                            <p class="mb-2">
                                {{ $review->comment }}
                            </p>
                        @endif

                        <small class="text-muted">
                            Adăugată la:
                            {{ $review->created_at->format('d.m.Y') }}
                        </small>

                        @auth
                            @if(auth()->id() === $review->user_id)

                                <div class="mt-3">
                                    <a href="{{ route('profil.reviews') }}"
                                       class="btn btn-outline-purple btn-sm">

                                        Gestionează recenzia mea
                                    </a>
                                </div>

                            @endif
                        @endauth

                    </div>

                @empty

                    <div class="profile-alert mb-0">
                        Acest produs nu are încă recenzii.
                    </div>

                @endforelse

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.product-thumbnail').forEach(img => {
        img.addEventListener('click', function () {
            document.getElementById('main-product-image').src = this.src;
        });
    });


    const variantSelect  = document.getElementById('variantSelect');
    const variantHidden  = document.getElementById('product_variant_id');
    const variantPriceEl = document.getElementById('variantPrice');
    const displayPriceEl = document.getElementById('display-price');
    const variantError   = document.getElementById('variantError');
    const addToCartBtn   = document.getElementById('addToCartBtn');
    const quantityInput = document.getElementById('quantityInput');
    const stockWarning  = document.getElementById('stockWarning');

    if (variantSelect && variantHidden) {
        variantSelect.addEventListener('change', function () {
            const opt   = variantSelect.options[variantSelect.selectedIndex];
            const id    = opt.value || '';
            const price = opt.dataset.price || '';
            const stock = opt.dataset.stock || '';

            const s = stock !== '' ? parseInt(stock, 10) : 0;

            variantHidden.value = id;

            if (variantPriceEl) {
                variantPriceEl.textContent = price ? Number(price).toFixed(2) : '-';
            }

            if (displayPriceEl && price) {
                displayPriceEl.textContent = Number(price).toFixed(2);
            }

            if (variantError) {
                variantError.classList.add('d-none');
            }

            if (quantityInput) {
                quantityInput.max = s;

                if (parseInt(quantityInput.value) > s) {
                    quantityInput.value = s > 0 ? s : 1;
                }
            }

            if (stockWarning) {
                if (s > 0 && s <= 5) {
                    stockWarning.textContent =
                        `⚠ Stoc limitat: ${s} bucăți disponibile`;
                } else {
                    stockWarning.textContent = '';
                }
            }

            if (addToCartBtn) {

                if (!id) {
                    addToCartBtn.disabled = true;
                    addToCartBtn.textContent = 'Adaugă în coș';
                } else if (s > 0) {
                    addToCartBtn.disabled = false;
                    addToCartBtn.textContent = 'Adaugă în coș';
                } else {
                    addToCartBtn.disabled = true;
                    addToCartBtn.textContent = 'Stoc indisponibil';
                }
            }
        });
    }

    const cartForm = document.getElementById('add-to-cart-form');
    if (cartForm) {
        cartForm.addEventListener('submit', function (e) {
            e.preventDefault();

            if (variantSelect && variantHidden && !variantHidden.value) {
                if (variantError) variantError.classList.remove('d-none');
                return;
            }

            const formData = new FormData(cartForm);

            fetch("{{ route('cart.add') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(async response => {
                const text = await response.text();
                try {
                    const data = JSON.parse(text);

                    if (data.success) {
                        const cartBadge = document.getElementById('cart-badge');
                        if (cartBadge) {
                            cartBadge.textContent = data.cart_count;
                            cartBadge.classList.remove('d-none');
                        }
                        showCartAlert(data.message);
                    } else if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        showCartAlert(data.error || 'Trebuie să fii autentificat pentru a adăuga produse în coș.');

                        setTimeout(() => {
                            window.location.href = "{{ route('login') }}";
                        }, 1500);
                    }
                } catch (err) {
                    window.location.href = "{{ route('login') }}";
                }
            })
            .catch(() => {
                alert('A apărut o eroare. Încearcă din nou.');
            });
        });
    }

    function showCartAlert(message) {
        const alertBox = document.getElementById('cart-alert');
        const alertText = document.getElementById('cart-alert-text');

        alertText.textContent = message;
        alertBox.classList.remove('d-none');

        setTimeout(() => {
            alertBox.classList.add('d-none');
        }, 2000);
    }
});
</script>
@endpush
