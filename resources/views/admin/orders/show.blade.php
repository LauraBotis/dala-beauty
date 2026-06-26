@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content mt-4 p-4 rounded-4 shadow-sm bg-white">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
                Comanda #{{ $order->id }}
            </h2>

            <div class="d-flex align-items-center gap-2 mt-1">
                @php
                    $status = $order->status;
                    $badgeClass = match($status) {
                        'paid' => 'bg-success',
                        'pending' => 'bg-warning text-dark',
                        'shipped' => 'bg-info text-dark',
                        'cancelled' => 'bg-danger',
                        default => 'bg-secondary'
                    };

                    $statusLabel = match($status) {
                        'paid' => 'Plătită',
                        'pending' => 'În așteptare',
                        'shipped' => 'Expediată',
                        'cancelled' => 'Anulată',
                        default => ucfirst($status)
                    };
                @endphp

                <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
                    {{ $statusLabel }}
                </span>

                <span class="text-muted small">
                    Plasată la: {{ optional($order->created_at)->format('d.m.Y H:i') }}
                </span>
            </div>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-purple rounded-3">
            <i class="bi bi-arrow-left"></i> Înapoi
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="font-family:'Playfair Display', serif;">Rezumat plată</h6>

                    @php
                        $shipping = $order->shipping_cost ?? 0;
                        $productsTotal = $order->total - $shipping;
                    @endphp

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total produse</span>
                        <span class="fw-semibold">{{ number_format($productsTotal, 2) }} lei</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Transport</span>
                        <span class="fw-semibold">{{ number_format($shipping, 2) }} lei</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold text-purple">{{ number_format($order->total, 2) }} lei</span>
                    </div>

                    <div class="mt-3 text-muted small">
                        Metodă plată: <span class="fw-semibold">{{ $order->payment_method ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="font-family:'Playfair Display', serif;">Client</h6>

                    <div class="mb-2">
                        <div class="fw-semibold">
                            {{ $order->user->first_name ?? '-' }} {{ $order->user->last_name ?? '' }}
                        </div>
                        <div class="text-muted small">{{ $order->user->email ?? '-' }}</div>
                    </div>

                    <div class="text-muted small">
                        Telefon: <span class="fw-semibold">{{ $order->user->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="font-family:'Playfair Display', serif;">Livrare</h6>

                    <div class="text-muted small mb-2">
                        Metodă livrare: <span class="fw-semibold">{{ $order->shipping_method ?? '-' }}</span>
                    </div>

                    <div class="text-muted small">Adresă:</div>
                    <div class="fw-semibold" style="white-space: pre-line;">
                        {{ $order->address ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3" style="font-family:'Playfair Display', serif;">Produse comandate</h5>

            <div class="table-responsive">
                <table class="table dala-admin-table align-middle">
                    <thead>
                        <tr>
                            <th>Produs</th>
                            <th>Variantă</th>
                            <th>Cantitate</th>
                            <th>Preț</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($order->orderItems as $item)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $item->product->name ?? 'Produs' }}</div>
                                    <div class="text-muted small">ID produs: {{ $item->product_id }}</div>
                                </td>

                                <td class="text-muted">
                                    @if($item->variant)
                                        {{ $item->variant->shade ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="fw-semibold">{{ $item->quantity }}</td>
                                <td class="fw-semibold">{{ number_format($item->price, 2) }} lei</td>
                                <td class="fw-bold">{{ number_format($item->price * $item->quantity, 2) }} lei</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
