@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row g-4">

        <!-- COSUL -->
        <div class="col-lg-8">
            <h3 class="cart-title mb-4">Coșul tău</h3>

            @if ($cart && $cart->items->count())
                <div class="list-group">
                    @foreach ($cart->items as $item)
                        @php
                            $product = $item->product;
                            $totalItem = $item->quantity * $item->price;
                        @endphp

                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <img
                                    src="{{ $product->mainImage ? asset('storage/' . $product->mainImage->image_path) : asset('images/no-image.png') }}"
                                    class="me-3 rounded"
                                    alt="{{ $product->name }}"
                                    width="60"
                                >

                                <div>
                                    <div class="fw-bold">{{ $product->name }}</div>
                                    <small class="text-muted">{{ $product->brand->name ?? '' }}</small>

                                    {{-- AFIȘARE VARIANTĂ (text simplu) --}}
                                    @if($item->variant)
                                        <div class="small text-muted mt-1">
                                            <strong>Variantă:</strong>
                                            {{ $item->variant->shade ?? '-' }}
                                            {{ $item->variant->quantity_label ? '• ' . $item->variant->quantity_label : '' }}
                                        </div>
                                    @endif

                                    @php
                                        // stoc disponibil: dacă există variantă -> stoc variantă, altfel stoc produs simplu
                                        $availableStock = $item->variant ? (int)($item->variant->stock ?? 0) : (int)($product->stock ?? 0);

                                        // în UI afișăm maxim 10, dar niciodată peste stoc
                                        $maxQtyUi = min(10, $availableStock);
                                    @endphp

                                    <div class="mt-2 d-flex align-items-center">
                                        <select class="form-select form-select-sm quantity-select me-2"
                                                data-item-id="{{ $item->id }}"
                                                data-max="{{ $availableStock }}"
                                                style="width: 80px"
                                                {{ $availableStock <= 0 ? 'disabled' : '' }}>
                                            @for ($i = 1; $i <= max(1, $maxQtyUi); $i++)
                                                <option value="{{ $i }}" {{ $item->quantity == $i ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>

                                        <button class="btn btn-sm btn-purple update-button"
                                                data-item-id="{{ $item->id }}"
                                                {{ $availableStock <= 0 ? 'disabled' : '' }}>
                                            Modifică
                                        </button>

                                        @if($availableStock <= 0)
                                            <small class="text-danger ms-2">Stoc indisponibil</small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="text-end">
                                <div>
                                    <span class="item-total" data-item-id="{{ $item->id }}">{{ number_format($totalItem, 2) }}</span> lei
                                </div>

                                {{-- DELETE cu modal, fără confirm() --}}
                                <form class="remove-item-form"
                                      method="POST"
                                      action="{{ route('cart.remove', $item->id) }}"
                                      data-product-name="{{ $product->name }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-link text-danger btn-remove-item">
                                        &#10005; Șterge
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center my-5">
                    <i class="bi bi-cart-x display-1 text-muted"></i>

                    <h2 class="cart-title mt-3">
                        Ups! Coșul tău este gol
                    </h2>

                    <a href="{{ route('welcome') }}" class="btn btn-purple mt-4">
                        <i class="bi bi-arrow-left me-2"></i>
                        Întoarce-te la cumpărături
                    </a>
                </div>
            @endif
        </div>

        @if ($cart && $cart->items->count())
        <!-- SUMAR COMANDA -->
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5>Ai un cod promoțional?</h5>

                <form id="discount-form" class="d-flex mb-3">
                    <input type="text" id="discount-code" class="form-control me-2" placeholder="CODUL MEU PROMO"
                           value="{{ $discount['code'] ?? '' }}">
                    <button type="submit" class="btn btn-purple">OK</button>
                </form>

                <div id="discount-message" class="mb-3 small {{ $discount ? 'text-success' : '' }}">
                    {{-- opțional: aici poți pune un mesaj dacă vrei --}}
                </div>

                <hr>

                <h5>Sumar Comandă</h5>

                {{-- LISTA PRODUSE DIN SUMAR --}}
                <ul class="list-unstyled small mb-3" id="summary-items">
                    @foreach ($cart->items as $item)
                        @php
                            $lineTotal = $item->quantity * $item->price;
                        @endphp

                        <li class="d-flex justify-content-between mb-2 summary-row"
                            data-item-id="{{ $item->id }}">
                            <div class="me-2">
                                <div class="fw-semibold">{{ $item->product->name }}</div>

                                @if($item->variant)
                                    <div class="text-muted">
                                        {{ $item->variant->shade ?? '-' }}
                                        {{ $item->variant->quantity_label ? '• ' . $item->variant->quantity_label : '' }}
                                    </div>
                                @endif

                                <div class="text-muted">
                                    x<span class="summary-qty" data-item-id="{{ $item->id }}">{{ $item->quantity }}</span>
                                </div>
                            </div>

                            <div class="text-nowrap">
                                <span class="summary-line-total" data-item-id="{{ $item->id }}">{{ number_format($lineTotal, 2) }}</span> lei
                            </div>
                        </li>
                    @endforeach
                </ul>

                <hr>

                <ul class="list-unstyled mb-3">
                    <li class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span id="cart-subtotal">{{ number_format($subtotal, 2) }} lei</span>
                    </li>

                    <li class="d-flex justify-content-between" id="discount-row" style="{{ $discount ? '' : 'display:none;' }}">
                        <span>
                            Reducere <span id="discount-code-label">{{ $discount['code'] ?? '' }}</span>
                        </span>
                        <span>-<span id="discount-amount">{{ number_format($discountAmount ?? 0, 2) }}</span> lei</span>
                    </li>

                    <li class="d-flex justify-content-between">
                        <span>Cost de transport</span>
                        <span id="shipping-cost">{{ (float)$shipping == 0 ? 'Gratuit' : number_format($shipping, 2) . ' lei' }}</span>
                    </li>
                </ul>

                <div class="d-flex justify-content-between mb-3 summary-total">
                    <strong>Total</strong>
                    <strong id="cart-total">{{ number_format($total, 2) }} lei</strong>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn btn-checkout w-100">Finalizează comandă</a>
            </div>
        </div>
        @endif

    </div>
</div>

<div class="modal fade dala-modal" id="deleteItemModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content dala-modal-content">
      <div class="modal-header dala-modal-header">
        <h5 class="modal-title dala-modal-title">Confirmare ștergere</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Închide"></button>
      </div>

      <div class="modal-body dala-modal-body">
        <p class="dala-modal-text mb-0">
          Sigur vrei să ștergi <strong id="deleteProductName">acest produs</strong> din coș?
        </p>
        <p class="dala-hint mt-2 mb-0">Acțiunea nu poate fi anulată.</p>
      </div>

      <div class="modal-footer dala-modal-footer">
        <button type="button" class="btn-cancel-dala" data-bs-dismiss="modal">Renunță</button>
        <button type="button" class="btn-confirm-dala" id="confirmDeleteBtn">Șterge</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    function fmt2(n) {
        const num = Number(n);
        return Number.isFinite(num) ? num.toFixed(2) : n;
    }

    function showDiscountRow(code, amount) {
        const row = document.getElementById('discount-row');
        const codeLabel = document.getElementById('discount-code-label');
        const amountEl = document.getElementById('discount-amount');

        if (!row || !codeLabel || !amountEl) return;

        codeLabel.textContent = code || '';
        amountEl.textContent = fmt2(amount || 0);

        row.style.display = (code ? '' : 'none');
    }

    // UPDATE CANTITATE
    document.querySelectorAll('.update-button').forEach(button => {
        button.addEventListener('click', function () {
            const itemId = this.dataset.itemId;

            const selectEl = document.querySelector(`.quantity-select[data-item-id='${itemId}']`);
            const quantity = selectEl ? selectEl.value : 1;

            const max = parseInt(selectEl?.dataset.max || '0', 10);

            if (max <= 0) {
                alert('Stoc indisponibil. Nu poți modifica acest produs.');
                return;
            }

            if (parseInt(quantity, 10) > max) {
                alert(`Cantitatea selectată depășește stocul disponibil (${max}).`);
                return;
            }

            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/cart/update/${itemId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ quantity: parseInt(quantity, 10) })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const itemTotalEl = document.querySelector(`.item-total[data-item-id='${itemId}']`);
                    if (itemTotalEl) itemTotalEl.textContent = fmt2(data.item_total);

                    const qtyEl = document.querySelector(`.summary-qty[data-item-id='${itemId}']`);
                    if (qtyEl) qtyEl.textContent = quantity;

                    const lineTotalEl = document.querySelector(`.summary-line-total[data-item-id='${itemId}']`);
                    if (lineTotalEl) lineTotalEl.textContent = fmt2(data.item_total);

                    const subEl = document.getElementById('cart-subtotal');
                    if (subEl) subEl.textContent = fmt2(data.subtotal) + ' lei';

                    const shipEl = document.getElementById('shipping-cost');
                    if (shipEl) shipEl.textContent = (Number(data.shipping) === 0) ? 'Gratuit' : fmt2(data.shipping) + ' lei';

                    const totalEl = document.getElementById('cart-total');
                    if (totalEl) totalEl.textContent = fmt2(data.cart_total) + ' lei';

                    if (data.has_discount) {
                        showDiscountRow(data.discount_code, data.discount_amount);
                    } else {
                        showDiscountRow('', 0);
                    }
                } else {
                    alert(data.message || "Nu s-a putut actualiza cantitatea.");
                }
            })
            .catch(err => {
                console.error(err);
                alert("Eroare la actualizare cantitate.");
            });
        });
    });

    // APLICARE DISCOUNT
    const discountForm = document.getElementById('discount-form');
    if (discountForm) {
        discountForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const code = document.getElementById('discount-code').value.trim();
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/cart/apply-discount', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({ code })
            })
            .then(res => res.json())
            .then(data => {
                const msgEl = document.getElementById('discount-message');
                if (msgEl) {
                    msgEl.classList.remove('text-success', 'text-danger');
                    msgEl.classList.add(data.success ? 'text-success' : 'text-danger');
                    msgEl.textContent = data.message || '';
                }

                if (data.success) {
                    document.getElementById('cart-subtotal').textContent = fmt2(data.subtotal) + ' lei';
                    document.getElementById('shipping-cost').textContent =
                        (Number(data.shipping) === 0) ? 'Gratuit' : fmt2(data.shipping) + ' lei';

                    document.getElementById('cart-total').textContent = fmt2(data.discounted_total) + ' lei';

                    showDiscountRow(data.discount_code, data.discount_amount);
                }
            })
            .catch(err => {
                console.error('Eroare la aplicarea reducerii:', err);
                const msgEl = document.getElementById('discount-message');
                if (msgEl) msgEl.textContent = 'A apărut o eroare.';
            });
        });
    }

    let formToSubmit = null;
    const deleteModalEl = document.getElementById('deleteItemModal');
    const deleteProductNameEl = document.getElementById('deleteProductName');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    if (deleteModalEl && confirmDeleteBtn && window.bootstrap) {
        const deleteModal = new bootstrap.Modal(deleteModalEl);

        document.querySelectorAll('.btn-remove-item').forEach(btn => {
            btn.addEventListener('click', function () {
                const form = this.closest('form.remove-item-form');
                formToSubmit = form;

                const name = form?.dataset.productName || 'acest produs';
                if (deleteProductNameEl) deleteProductNameEl.textContent = name;

                deleteModal.show();
            });
        });

        confirmDeleteBtn.addEventListener('click', function () {
            if (formToSubmit) formToSubmit.submit();
        });
    }

});
</script>
@endpush
