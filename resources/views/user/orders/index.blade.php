@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">

        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <div class="col-md-8" id="orders-section">
            <h4 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Comenzile mele</h4>

            @if($orders->isEmpty())
                <div class="alert alert-info">Nu ai plasat încă nicio comandă.</div>
            @else
                <div class="row row-cols-1 g-3">
                    @foreach($orders as $order)
                        <div class="col order-card">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body px-3 py-3" style="font-family: 'Playfair Display', serif;">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div>
                                            <h6 class="card-title mb-1">Comandă #{{ $order->id }}</h6>
                                            <small class="text-muted">Plasată la: {{ $order->created_at->format('d.m.Y H:i') }}</small>
                                        </div>
                                        <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
                                    </div>

                                    <ul class="list-unstyled mb-3">
                                        @foreach ($order->orderItems as $item)
                                            <li class="mb-1">
                                                <strong>{{ $item->product->name ?? 'Produs șters' }}</strong> × {{ $item->quantity }} — 
                                                <span class="text-muted">{{ number_format($item->price, 2) }} lei</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    <div class="d-flex justify-content-between">
                                        <strong>Total:</strong>
                                        <span class="fw-bold text-purple">{{ number_format($order->total, 2) }} lei</span>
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
@endsection
