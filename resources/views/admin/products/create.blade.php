@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Adaugă Produs Nou
        </h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Înapoi la produse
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

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nume produs</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Descriere</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="price" class="form-label fw-semibold">Preț</label>
                <input type="number" class="form-control" id="price" name="price"
                       value="{{ old('price') }}" required step="0.01" min="0" placeholder="Ex: 49.99">
            </div>

            <div class="col-md-6 mb-3">
                <label for="stock" class="form-label fw-semibold">Stoc</label>
                <input type="number" class="form-control" id="stock" name="stock"
                       value="{{ old('stock') }}" required min="0" step="1" placeholder="Ex: 10">
            </div>
        </div>

        <div class="row" id="baseQtySection">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Cantitate (fără variante)</label>
                <input type="number" step="0.01" min="0" class="form-control"
                       name="base_quantity_value"
                       value="{{ old('base_quantity_value') }}"
                       placeholder="Ex: 200">
                <small class="text-muted">Completează doar dacă produsul NU are variante.</small>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Unitate de măsură</label>
                @php($u = old('base_quantity_unit', 'ml'))
                <select class="form-select" name="base_quantity_unit">
                    <option value="ml"  {{ $u=='ml' ? 'selected' : '' }}>ml</option>
                    <option value="L"  {{ $u=='L' ? 'selected' : '' }}>L</option>
                    <option value="g"   {{ $u=='g' ? 'selected' : '' }}>g</option>
                    <option value="buc" {{ $u=='buc' ? 'selected' : '' }}>buc</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="category_id" class="form-label fw-semibold">Categorie</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    <option value="">-- Selectează o categorie --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="brand_id" class="form-label fw-semibold">Brand</label>
                <select class="form-select" id="brand_id" name="brand_id" required>
                    <option value="">-- Selectează un brand --</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="images" class="form-label fw-semibold">Imagini produs (poți selecta mai multe)</label>
            <input type="file" class="form-control" name="images[]" multiple accept="image/*">
        </div>

        <div class="mb-4 p-3 rounded-3 border border-purple bg-light">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                       {{ old('is_featured') ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold text-purple" for="is_featured">
                    <i class="bi bi-star-fill me-1"></i> Marchează acest produs ca recomandat
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-purple">
            <i class="bi bi-check-circle me-1"></i> Salvează produsul
        </button>
    </form>
</div>
@endsection
