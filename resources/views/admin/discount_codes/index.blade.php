@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Coduri de reducere
        </h2>
        <a href="{{ route('admin.discount_codes.create') }}" class="btn btn-purple">
            <i class="bi bi-plus-circle me-1"></i> Adaugă cod nou
        </a>
    </div>

    @if(session('success'))
        <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Închide"></button>
        </div>
    @endif


    @if($discountCodes->isEmpty())
        <p class="text-muted">Momentan nu există coduri de reducere.</p>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Cod</th>
                        <th>Tip</th>
                        <th>Valoare</th>
                        <th>Expiră la</th>
                        <th>Status</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($discountCodes as $code)
                        <tr>
                            <td>{{ $code->id }}</td>
                            <td><strong>{{ $code->code }}</strong></td>
                            <td>
                                @if($code->type === 'percent')
                                    <span class="badge bg-info">Procent</span>
                                @else
                                    <span class="badge bg-secondary">Fix</span>
                                @endif
                            </td>
                            <td>
                                @if($code->type === 'percent')
                                    {{ $code->value }}%
                                @else
                                    {{ number_format($code->value, 2) }} lei
                                @endif
                            </td>
                            <td>{{ optional($code->expires_at)->format('d.m.Y') }}</td>
                            <td>
                                @php
                                    $isExpired = $code->expires_at && \Carbon\Carbon::parse($code->expires_at)->lt(now());
                                @endphp

                                @if($code->is_active && !$isExpired)
                                    <span class="badge bg-success">Activ</span>
                                @elseif($isExpired)
                                    <span class="badge bg-secondary">Expirat</span>
                                @else
                                    <span class="badge bg-danger">Inactiv</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.discount_codes.edit', $code->id) }}" class="btn btn-sm btn-outline-primary me-1">Editează</a>
                                <form action="{{ route('admin.discount_codes.destroy', $code->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Ștergi acest cod?')">Șterge</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
    setTimeout(function () {
        const alert = document.querySelector('.alert-dismissible');
        if (alert) {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => {
                alert.remove(); 
            }, 300); 
        }
    }, 3000);
</script>

@endsection
