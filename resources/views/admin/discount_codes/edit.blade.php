@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Editează Codul de Reducere
        </h2>
        <a href="{{ route('admin.discount_codes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Înapoi la listă
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.discount_codes.update', $discountCode->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="code" class="form-label fw-semibold">Cod</label>
            <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $discountCode->code) }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label fw-semibold">Tip reducere</label>
            <select class="form-select" id="type" name="type" required>
                <option value="percent" {{ old('type', $discountCode->type) == 'percent' ? 'selected' : '' }}>Procentuală (%)</option>
                <option value="fixed" {{ old('type', $discountCode->type) == 'fixed' ? 'selected' : '' }}>Valoare fixă (lei)</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="value" class="form-label fw-semibold">Valoare</label>
            <input type="number" step="0.01" min="0" class="form-control" id="value" name="value" value="{{ old('value', $discountCode->value) }}" required>
        </div>

        <div class="mb-3">
            <label for="expires_at" class="form-label fw-semibold">Data expirării</label>
            <input type="date" class="form-control" id="expires_at" name="expires_at" value="{{ old('expires_at', $discountCode->expires_at->format('Y-m-d')) }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Stare</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_active" id="active" value="1" {{ old('is_active', $discountCode->is_active) == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="active">Activ</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="is_active" id="inactive" value="0" {{ old('is_active', $discountCode->is_active) == 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="inactive">Inactiv</label>
            </div>
        </div>

        <button type="submit" class="btn btn-purple">
            <i class="bi bi-save me-1"></i> Salvează modificările
        </button>
    </form>
</div>
@endsection
