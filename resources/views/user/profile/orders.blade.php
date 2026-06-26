@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <!-- Conținut principal -->
        <div class="col-md-8" id="orders-section">
            <div class="card p-4 shadow-sm">

                <h3 class="orders-title fw-bold mb-4">
                    Comenzile mele
                </h3>

                @if($orders->isEmpty())
                    <div class="profile-alert mb-0">
                        Nu ai plasat încă nicio comandă.
                    </div>
                @else
                    <div class="row row-cols-1 g-3">

                        @foreach($orders as $order)
                            <div class="col">
                                <div class="card h-100 shadow-sm">

                                    <div class="card-body px-3 py-3 orders-card-body">

                                        <div class="d-flex justify-content-between align-items-center mb-2">

                                            <div>
                                                <h6 class="card-title mb-1">
                                                    Comandă #{{ $order->id }}
                                                </h6>

                                                <small class="text-muted">
                                                    Plasată la:
                                                    {{ $order->created_at->format('d.m.Y H:i') }}
                                                </small>
                                            </div>

                                            @php
                                                $statusClasses = [
                                                    'pending'   => 'bg-warning text-dark',
                                                    'paid'      => 'bg-success',
                                                    'shipped'   => 'bg-info text-dark',
                                                    'cancelled' => 'bg-danger',
                                                ];

                                                $statusLabels = [
                                                    'pending'   => 'În așteptare',
                                                    'paid'      => 'Plătită',
                                                    'shipped'   => 'Expediată',
                                                    'cancelled' => 'Anulată',
                                                ];
                                            @endphp

                                            <span class="badge {{ $statusClasses[$order->status] ?? 'bg-secondary' }}">
                                                {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                            </span>

                                        </div>

                                        <ul class="list-unstyled mb-3">

                                            @foreach ($order->orderItems as $item)
                                                <li class="mb-2">

                                                    <strong>
                                                        {{ $item->product_name ?? ($item->product->name ?? 'Produs șters') }}
                                                    </strong>

                                                    @if($item->variant_shade || $item->variant_quantity_label)
                                                        <div class="text-muted order-variant-info">
                                                            Variantă:
                                                            {{ $item->variant_shade ?? '' }}

                                                            @if($item->variant_quantity_label)
                                                                / {{ $item->variant_quantity_label }}
                                                            @endif
                                                        </div>
                                                    @endif

                                                    <div>
                                                        × {{ $item->quantity }} —
                                                        <span class="text-muted">
                                                            {{ number_format((float)$item->price, 2) }} lei
                                                        </span>
                                                    </div>

                                                </li>
                                            @endforeach

                                        </ul>

                                        <div class="d-flex justify-content-between">
                                            <strong>Total:</strong>

                                            <span class="fw-bold text-purple">
                                                {{ number_format($order->total, 2) }} lei
                                            </span>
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