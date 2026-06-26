@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <h2 class="fw-bold mb-4 text-purple" style="font-family: 'Playfair Display', serif;">
        Editează categoria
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

    <form method="POST" action="{{ route('admin.categories.update', $category->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nume categorie</label>
            <input type="text" name="name" id="name" class="form-control"
                   value="{{ old('name', $category->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="parent_id" class="form-label fw-semibold">Categorie părinte</label>
            <select name="parent_id" id="parent_id" class="form-select">
                <option value="">Fără categorie părinte</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $category->parent?->parent_id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3" id="subcategorie-wrapper" style="{{ $category->parent_id ? '' : 'display:none' }}">
            <label for="subparent_id" class="form-label fw-semibold">Subcategorie</label>
            <select name="subparent_id" id="subparent_id" class="form-select">
                <option value="">-- Selectează subcategoria --</option>
                @if($subcategories)
                    @foreach($subcategories as $sub)
                        <option value="{{ $sub->id }}" {{ $sub->id == $category->parent_id ? 'selected' : '' }}>
                            {{ $sub->name }}
                        </option>
                    @endforeach
                @endif
            </select>
        </div>

        <button type="submit" class="btn btn-purple">Salvează modificările</button>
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
