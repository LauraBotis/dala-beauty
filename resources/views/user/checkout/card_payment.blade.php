@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <h2 class="text-center mb-4 dala-title">Plata cu cardul</h2>

    <div class="row justify-content-center">
        <div class="col-md-6">
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="dala-card">
                <form id="payment-form" action="{{ route('checkout.card.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="card-element" class="form-label dala-label">Detalii card</label>
                        <div id="card-element" class="form-control stripe-card-element dala-stripe-input"></div>
                    </div>

                    <div id="card-errors" role="alert" class="text-danger mb-3 dala-error"></div>

                    {{-- Butonul nu trimite formularul direct --}}
                    <button type="button" class="btn btn-pay-dala w-100" id="openConfirmModal">
                        Plătește acum
                    </button>

                    <p class="dala-hint mt-3 mb-0 text-center">
                        Plata este securizată prin Stripe.
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade dala-modal" id="confirmPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content dala-modal-content">

            <div class="modal-header dala-modal-header">
                <h5 class="modal-title dala-modal-title">Confirmare plată</h5>

                <button type="button" class="btn-close d-none" aria-label="Închide" id="modalCloseBtnBs5"></button>
                <button type="button" class="close d-none" aria-label="Close" id="modalCloseBtnBs4">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body dala-modal-body">
                <p class="mb-2 dala-modal-text">Ești sigur că vrei să plătești comanda?</p>

                <div class="dala-summary">
                    <div class="dala-summary-row">
                        <span>Total</span>
                        <strong>
                            {{ session('order_total') !== null ? number_format((float)session('order_total'), 2) . ' RON' : '—' }}
                        </strong>
                    </div>
                    <div class="dala-summary-sub">
                        Tranzacția este procesată securizat prin Stripe.
                    </div>
                </div>

                <div class="mt-3 dala-modal-error" id="modal-payment-error" style="display:none;"></div>
            </div>

            <div class="modal-footer dala-modal-footer">
                <button type="button" class="btn btn-cancel-dala" id="cancelPaymentBtn">
                    Renunță
                </button>

                <button type="button" class="btn btn-confirm-dala" id="confirmPayBtn">
                    Confirmă și plătește
                </button>
            </div>

        </div>
    </div>
</div>


<script src="https://js.stripe.com/v3/"></script>

<script>
    const stripe = Stripe("{{ config('services.stripe.key') }}");
    const elements = stripe.elements();

    const card = elements.create('card', {
        style: {
            base: {
                fontSize: '16px',
                color: '#362133',
                fontFamily: '"Playfair Display", serif',
                '::placeholder': { color: '#9e9e9e' }
            },
            invalid: { color: '#B95EA1' }
        }
    });

    card.mount('#card-element');

    const form = document.getElementById('payment-form');
    const errorEl = document.getElementById('card-errors');

    const openModalBtn = document.getElementById('openConfirmModal');
    const confirmBtn = document.getElementById('confirmPayBtn');
    const cancelBtn = document.getElementById('cancelPaymentBtn');
    const modalErrorEl = document.getElementById('modal-payment-error');
    const modalEl = document.getElementById('confirmPaymentModal');

    
    function openModal() {
        if (window.bootstrap && bootstrap.Modal) {
            const bs5Close = document.getElementById('modalCloseBtnBs5');
            bs5Close.classList.remove('d-none');

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
            return;
        }
    }

    function closeModal() {
        if (window.bootstrap && bootstrap.Modal) {
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.hide();
            return;
        }
        if (window.$ && typeof $(modalEl).modal === 'function') {
            $(modalEl).modal('hide');
            return;
        }
    }

    function setLoading(isLoading) {
        confirmBtn.disabled = isLoading;
        openModalBtn.disabled = isLoading;

        if (isLoading) {
            confirmBtn.textContent = 'Se procesează...';
        } else {
            confirmBtn.textContent = 'Confirmă și plătește';
        }
    }

    function showModalError(message) {
        modalErrorEl.style.display = 'block';
        modalErrorEl.textContent = message;
    }

    function clearModalError() {
        modalErrorEl.style.display = 'none';
        modalErrorEl.textContent = '';
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
    });

    openModalBtn.addEventListener('click', function () {
        errorEl.textContent = '';
        clearModalError();
        openModal();
    });

    cancelBtn.addEventListener('click', function () {
        closeModal();
    });

    confirmBtn.addEventListener('click', function () {
        startPayment();
    });

    async function startPayment() {
        clearModalError();
        errorEl.textContent = '';
        setLoading(true);

        try {
            const result = await stripe.createToken(card);

            if (result.error) {
                errorEl.textContent = result.error.message || 'A apărut o eroare la validarea cardului.';
                showModalError(result.error.message || 'A apărut o eroare la validarea cardului.');
                setLoading(false);
                return;
            }

            let tokenInput = form.querySelector('input[name="stripeToken"]');
            if (!tokenInput) {
                tokenInput = document.createElement('input');
                tokenInput.setAttribute('type', 'hidden');
                tokenInput.setAttribute('name', 'stripeToken');
                form.appendChild(tokenInput);
            }
            tokenInput.value = result.token.id;

            closeModal();
            form.submit();
        } catch (e) {
            showModalError('A apărut o eroare la procesarea plății. Te rog încearcă din nou.');
            setLoading(false);
        }
    }
</script>
@endsection
