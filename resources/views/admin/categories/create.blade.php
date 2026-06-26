@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <h2 class="fw-bold mb-4 text-purple" style="font-family: 'Playfair Display', serif;">
        Adaugă categorie nouă
    </h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nume categorie</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="Ex: Creion de ochi" required>
        </div>

        <div class="mb-3">
            <label for="parent_id" class="form-label fw-semibold">Categorie părinte (opțional)</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="">Fără categorie părinte</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3" id="subcategorie-wrapper" style="display: none;">
            <label for="subparent_id" class="form-label fw-semibold">Subcategorie (opțional)</label>
            <select name="subparent_id" id="subparent_id" class="form-select">
                <option value="">-- Selectează subcategoria --</option>
            </select>
        </div>

        <button type="submit" class="btn btn-purple">Adaugă categorie</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary ms-2">Anulează</a>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('parent_id').addEventListener('change', function () {
        let parentId = this.value;

        if (parentId) {
            fetch(`/admin/categories/${parentId}/children`)
                .then(response => response.json())
                .then(data => {
                    const subSelect = document.getElementById('subparent_id');
                    subSelect.innerHTML = '<option value="">-- Selectează subcategoria --</option>';
                    data.forEach(child => {
                        subSelect.innerHTML += `<option value="${child.id}">${child.name}</option>`;
                    });
                    document.getElementById('subcategorie-wrapper').style.display = 'block';
                });
        } else {
            document.getElementById('subcategorie-wrapper').style.display = 'none';
            document.getElementById('subparent_id').innerHTML = '';
        }
    });
</script>

@endsection
