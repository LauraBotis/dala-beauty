@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Adaugă cod de reducere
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

    <form action="{{ route('admin.discount_codes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="code" class="form-label fw-semibold">Cod de reducere</label>
            <input type="text" class="form-control" id="code" name="code" value="{{ old('code') }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label fw-semibold">Tip reducere</label>
            <select class="form-select" id="type" name="type" required>
                <option value="percent" {{ old('type') === 'percent' ? 'selected' : '' }}>Procent</option>
                <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Sumă fixă (lei)</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="value" class="form-label fw-semibold">Valoare</label>
            <input type="number" class="form-control" step="0.01" min="0.01" id="value" name="value" value="{{ old('value') }}" required>
        </div>

        <div class="mb-3">
            <label for="expires_at" class="form-label fw-semibold">Dată expirare</label>
            <input type="date" class="form-control" id="expires_at" name="expires_at" value="{{ old('expires_at') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Stare</label>

            <div class="form-check">
                <input type="radio" class="form-check-input" name="is_active" id="active" value="1"
                    {{ old('is_active', 1) == 1 ? 'checked' : '' }}>
                <label class="form-check-label" for="active">Activ</label>
            </div>

            <div class="form-check">
                <input type="radio" class="form-check-input" name="is_active" id="inactive" value="0"
                    {{ old('is_active') == 0 ? 'checked' : '' }}>
                <label class="form-check-label" for="inactive">Inactiv</label>
            </div>
        </div>

        <button type="submit" class="btn btn-purple">
            <i class="bi bi-save me-1"></i> Salvează codul
        </button>
    </form>
</div>
@endsection
