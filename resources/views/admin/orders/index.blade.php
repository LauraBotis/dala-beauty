@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content mt-4 p-4 rounded-4 shadow-sm bg-white">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
                Istoric comenzi
            </h2>
            <p class="text-muted mb-0">Vizualizează și gestionează comenzile plasate în magazin.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-end mb-4">
        <div class="col-12 col-md-5">
            <label class="form-label small text-muted mb-1">Caută</label>
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control admin-filter-input"
                placeholder="ID comandă, email sau nume client..."
            >
        </div>

        <div class="col-12 col-md-3">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select admin-filter-select">
                <option value="">Toate</option>
                <option value="pending"  @selected(request('status')==='pending')>În așteptare</option>
                <option value="paid"     @selected(request('status')==='paid')>Plătită</option>
                <option value="shipped"  @selected(request('status')==='shipped')>Expediată</option>
                <option value="cancelled"@selected(request('status')==='cancelled')>Anulată</option>
            </select>
        </div>

        <div class="col-12 col-md-4 d-flex gap-2">
            <button class="btn btn-purple rounded-3 px-4" type="submit">
                Filtrează
            </button>

            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-purple rounded-3 px-4">
                Resetează
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table dala-admin-table align-middle">
            <thead class="table-light">
                <tr>
                    <th>#ID</th>
                    <th>Client</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Plată</th>
                    <th>Data</th>
                    <th class="text-end">Acțiuni</th>
                </tr>
            </thead>

            <tbody>
            @forelse(($orders ?? []) as $order)
                <tr>
                    <td class="fw-semibold">#{{ $order->id }}</td>

                    <td>
                        <div class="fw-semibold">
                            {{ $order->user->first_name ?? '-' }} {{ $order->user->last_name ?? '' }}
                        </div>
                        <div class="text-muted small">
                            {{ $order->user->email ?? '-' }}
                        </div>
                    </td>

                    <td class="fw-semibold">
                        {{ number_format($order->total, 2) }} lei
                    </td>

                    <td>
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

                            $hasFilters = request('q') || request('status');
                        @endphp

                        <span class="badge {{ $badgeClass }} rounded-pill px-3 py-2">
                            {{ $statusLabel }}
                        </span>
                    </td>

                    <td class="text-muted">
                        {{ $order->payment_method ?? '-' }}
                    </td>

                    <td class="text-muted">
                        {{ optional($order->created_at)->format('d.m.Y H:i') }}
                    </td>

                    <td class="text-end">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-purple rounded-3">
                            Detalii
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="text-center py-5">
                            <div class="mb-2">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                            </div>

                            @php
                                $hasFilters = request('q') || request('status');
                            @endphp

                            @if($hasFilters)
                                <h5 class="mb-1">Nu există comenzi care să corespundă filtrelor</h5>
                                <p class="text-muted mb-3">
                                    @if(request('status'))
                                        Nu există comenzi cu statusul selectat.
                                    @else
                                        Încearcă să modifici căutarea.
                                    @endif
                                </p>
                                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-purple rounded-3">
                                    Resetează filtrele
                                </a>
                            @else
                                <h5 class="mb-1">Nu există comenzi</h5>
                                <p class="text-muted mb-3">Momentan nu a fost plasată nicio comandă.</p>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($orders) && method_exists($orders, 'links'))
        <div class="d-flex justify-content-end mt-3">
            {{ $orders->links() }}
        </div>
    @endif

</div>
@endsection
