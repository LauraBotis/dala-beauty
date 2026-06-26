@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <h3 class="fw-bold mb-4 text-center" style="color: #B95EA1; font-family: 'Playfair Display', serif;">
        Finalizează Comanda
    </h3>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Au apărut erori:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-12">
            <div class="user-info-box">
                <p><i class="bi bi-person-circle me-2"></i><strong>Nume:</strong> {{ auth()->user()->last_name }} {{ auth()->user()->first_name }}</p>
                <p><i class="bi bi-envelope-at me-2"></i><strong>Email:</strong> {{ auth()->user()->email }}</p>
                <p><i class="bi bi-telephone me-2"></i><strong>Telefon:</strong> {{ auth()->user()->phone }}</p>

                <a href="{{ route('profil.personal') }}" class="btn btn-outline-register mt-3 d-inline-flex align-items-center gap-2">
                    <i class="bi bi-gear-fill"></i>
                    Editează datele din contul tău
                </a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card login-card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title login-title text-center mb-4">Date de livrare</h5>

                    <form method="POST" action="{{ route('checkout.placeOrder') }}" id="checkout-form">
                        @csrf

                        <div class="mb-3">
                            <label for="judet" class="form-label">Județ</label>
                            <select class="form-select @error('judet') is-invalid @enderror" id="judet" name="judet" required>
                                <option value="" disabled {{ old('judet') ? '' : 'selected' }}>Alege județul</option>
                                @php
                                    $judete = [
                                        'Alba', 'Arad', 'Argeș', 'Bacău', 'Bihor', 'Bistrița-Năsăud', 'Botoșani', 'Brașov',
                                        'Brăila', 'București', 'Buzău', 'Caraș-Severin', 'Călărași', 'Cluj', 'Constanța', 'Covasna',
                                        'Dâmbovița', 'Dolj', 'Galați', 'Giurgiu', 'Gorj', 'Harghita', 'Hunedoara', 'Ialomița', 'Iași',
                                        'Ilfov', 'Maramureș', 'Mehedinți', 'Mureș', 'Neamț', 'Olt', 'Prahova', 'Satu Mare', 'Sălaj',
                                        'Sibiu', 'Suceava', 'Teleorman', 'Timiș', 'Tulcea', 'Vâlcea', 'Vaslui', 'Vrancea'
                                    ];
                                @endphp

                                @foreach ($judete as $judet)
                                    <option value="{{ $judet }}" {{ old('judet') === $judet ? 'selected' : '' }}>
                                        {{ $judet }}
                                    </option>
                                @endforeach
                            </select>
                            @error('judet')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="localitate" class="form-label">Localitate</label>
                            <input
                                type="text"
                                class="form-control @error('localitate') is-invalid @enderror"
                                id="localitate"
                                name="localitate"
                                value="{{ old('localitate') }}"
                                placeholder="Ex. Cluj-Napoca"
                                required
                            >
                            @error('localitate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="strada" class="form-label">Adresă completă</label>
                            <input
                                type="text"
                                class="form-control @error('strada') is-invalid @enderror"
                                id="strada"
                                name="strada"
                                value="{{ old('strada') }}"
                                placeholder="Ex. Str. Lalelelor, nr. 105, bl. B5, ap. 12"
                                required
                            >
                            @error('strada')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- SUMAR COMANDĂ -->
        <div class="col-md-6">
            <div class="cart-summary">
                <h5 class="text-center mb-4">Sumar Comandă</h5>

                <div class="mb-3">
                    <label for="shipping_method" class="form-label">Metoda de livrare</label>
                    <select
                        class="form-select @error('shipping_method') is-invalid @enderror"
                        id="shipping_method"
                        name="shipping_method"
                        form="checkout-form"
                        required
                    >
                        <option value="standard" {{ old('shipping_method', 'standard') === 'standard' ? 'selected' : '' }}>
                            Standard ({{ $shipping == 0 ? 'Gratuit' : number_format($shipping, 2) . ' lei' }})
                        </option>
                    </select>
                    @error('shipping_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Metoda de plată</label>

                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="payment_method"
                            id="cash"
                            value="cash"
                            form="checkout-form"
                            {{ old('payment_method', 'cash') === 'cash' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="cash">Plata la livrare</label>
                    </div>

                    <div class="form-check">
                        <input
                            class="form-check-input"
                            type="radio"
                            name="payment_method"
                            id="card"
                            value="card"
                            form="checkout-form"
                            {{ old('payment_method') === 'card' ? 'checked' : '' }}
                        >
                        <label class="form-check-label" for="card">Plata cu cardul</label>
                    </div>

                    @error('payment_method')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <ul class="list-group list-group-flush mb-3">
                    @foreach ($cart->items as $item)
                        @php
                            $product = $item->product;
                            $variant = $item->variant; // poate fi null
                        @endphp

                        <li class="list-group-item d-flex justify-content-between" style="border: none;">
                            <div>
                                <strong>{{ $product->name }}</strong>

                                {{-- Afișează VARIANTA dacă există --}}
                                @if ($item->product_variant_id && $variant)
                                    <div class="text-muted" style="font-size: 0.9rem;">
                                        Variantă:
                                        <strong>{{ $variant->shade ?: '-' }}</strong>
                                        •
                                        <strong>{{ $variant->quantity_label ?: '-' }}</strong>
                                    </div>
                                @endif

                                <div class="text-muted" style="font-size: 0.9rem;">
                                    x{{ $item->quantity }} – {{ number_format($item->price, 2) }} lei
                                </div>
                            </div>

                            <div>{{ number_format($item->quantity * $item->price, 2) }} lei</div>
                        </li>
                    @endforeach
                </ul>

                @if ($discountValue > 0)
                    <div class="d-flex justify-content-between text-success mb-1">
                        <span>Reducere aplicată</span>
                        <span>-{{ number_format($discountValue, 2) }} lei</span>
                    </div>

                    @if (!empty($discountCode))
                        <div class="text-muted" style="font-size: 0.9rem;">
                            Cod aplicat: <strong>{{ $discountCode }}</strong>
                        </div>
                    @endif
                @endif

                <div class="d-flex justify-content-between mt-3">
                    <span>Transport</span>
                    <span>{{ $shipping == 0 ? 'Gratuit' : number_format($shipping, 2) . ' lei' }}</span>
                </div>

                <div class="d-flex justify-content-between fw-bold summary-total mt-2">
                    <span>Total</span>
                    <span>{{ number_format($grandTotal, 2) }} lei</span>
                </div>

                <button type="submit" form="checkout-form" class="btn btn-purple mt-4 w-100">
                    Plasează comanda
                </button>
            </div>
        </div>

    </div>
</div>
@endsection
