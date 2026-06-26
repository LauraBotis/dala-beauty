@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Editează produsul
        </h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Înapoi la produse
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" id="flash-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nume produs</label>
            <input type="text" class="form-control" id="name" name="name"
                   value="{{ old('name', $product->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold">Descriere</label>
            <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="price" class="form-label fw-semibold">Preț</label>
                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price"
                       value="{{ old('price', $product->price) }}" required>
                <small class="text-muted">Dacă folosești variante cu preț, acesta poate rămâne ca “preț de bază”.</small>
            </div>

            <div class="col-md-4 mb-3">
                <label for="stock" class="form-label fw-semibold">Stoc</label>
                <input type="number" step="1" min="0" class="form-control" id="stock" name="stock"
                       value="{{ old('stock', $product->stock) }}" required>
                <small class="text-muted">Dacă folosești stoc pe variante, acesta poate rămâne ca “stoc general”.</small>
            </div>
        </div>

        <div class="row" id="baseQtySection">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Cantitate (produs fără variante)</label>
                <input type="number" step="0.01" min="0" class="form-control"
                       name="base_quantity_value"
                       value="{{ old('base_quantity_value', $baseQtyValue ?? '') }}"
                       placeholder="Ex: 200">
                <small class="text-muted">Completează doar dacă produsul NU are variante.</small>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">UM</label>
                @php($u = old('base_quantity_unit', $baseQtyUnit ?? 'ml'))
                <select class="form-select" name="base_quantity_unit">
                    <option value="ml" {{ $u=='ml' ? 'selected' : '' }}>ml</option>
                    <option value="L"  {{ $u=='L' ? 'selected' : '' }}>L</option>
                    <option value="g"  {{ $u=='g' ? 'selected' : '' }}>g</option>
                    <option value="buc" {{ $u=='buc' ? 'selected' : '' }}>buc</option>
                </select>
                <small class="text-muted">Se salvează automat în descriere ca „Cantitate: X UM”.</small>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="category_id" class="form-label fw-semibold">Categorie</label>
                <select class="form-select" id="category_id" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="brand_id" class="form-label fw-semibold">Brand</label>
                <select class="form-select" id="brand_id" name="brand_id" required>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="images" class="form-label fw-semibold">Imagini noi (poți selecta mai multe)</label>
            <input class="form-control" type="file" id="images" name="images[]" multiple accept="image/*">
        </div>

        @if($product->images->count())
            <div class="mb-3">
                <label class="form-label fw-semibold">Imagini existente</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($product->images as $image)
                        <div class="text-center">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="img" width="100">
                            @if($image->is_main)
                                <div class="badge bg-primary mt-1">Principală</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mb-4 p-3 rounded-3 border border-purple bg-light">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1"
                       {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold text-purple" for="is_featured">
                    <i class="bi bi-star-fill me-1"></i> Marchează acest produs ca recomandat
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-purple">
            <i class="bi bi-save me-1"></i> Salvează modificările
        </button>
    </form>

    <hr class="my-4">

    <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="toggleVariants"
               {{ $product->variants->count() ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="toggleVariants">
            Adaugă variante pentru acest produs
        </label>
    </div>

    <div id="variantsSection" style="{{ $product->variants->count() ? '' : 'display:none' }}">

        @if($product->variants->count())
            <div class="mb-3">
                <label class="form-label fw-semibold">Variante existente</label>

                <table class="table table-sm align-middle">
                    <thead>
                    <tr>
                        <th>Shade</th>
                        <th>Cantitate</th>
                        <th>Preț</th>
                        <th>Stoc</th>
                        <th>Activ</th>
                        <th class="text-end">Acțiuni</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($product->variants as $v)
                        <tr>
                            <td>{{ $v->shade ?? '-' }}</td>
                            <td>{{ $v->quantity_label ?? '-' }}</td>
                            <td>{{ $v->price ?? '-' }}</td>
                            <td>{{ $v->stock }}</td>
                            <td>{{ $v->is_active ? 'Da' : 'Nu' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary btn-edit-variant"
                                        data-id="{{ $v->id }}"
                                        data-shade="{{ $v->shade }}"
                                        data-qty="{{ $v->quantity_label }}"
                                        data-price="{{ $v->price }}"
                                        data-stock="{{ $v->stock }}"
                                        data-active="{{ $v->is_active ? 1 : 0 }}"
                                    >
                                        Editează
                                    </button>

                                    <form method="POST"
                                          action="{{ route('admin.products.variants.destroy', $v->id) }}"
                                          onsubmit="return confirm('Sigur vrei să ștergi această variantă?');"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Șterge</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

                <div class="p-3 rounded-3 border bg-light mt-3" id="editVariantBox" style="display:none;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-semibold mb-0">Editează variantă</label>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="closeEditVariant">Închide</button>
                    </div>

                    <form method="POST" id="editVariantForm">
                        @csrf
                        @method('PATCH')

                        <div class="row g-2">
                            <div class="col-md-3">
                                <input class="form-control" name="shade" id="edit_shade" placeholder="Shade">
                            </div>

                            <div class="col-md-3">
                                <div class="input-group">
                                    <input type="number" step="0.01" min="0" class="form-control" id="edit_quantity_value" placeholder="Cantitate">
                                    <select class="form-select" id="edit_quantity_unit">
                                        <option value="ml">ml</option>
                                        <option value="L">L</option>
                                        <option value="g">g</option>
                                        <option value="buc">buc</option>
                                    </select>
                                </div>
                                <input type="hidden" name="quantity_label" id="edit_quantity_label">
                            </div>

                            <div class="col-md-2">
                                <input type="number" step="0.01" min="0" class="form-control" name="price" id="edit_price" placeholder="Preț">
                            </div>

                            <div class="col-md-2">
                                <input type="number" min="0" class="form-control" name="stock" id="edit_stock" placeholder="Stoc" required>
                            </div>

                            <div class="col-md-2 d-flex align-items-center gap-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="edit_is_active">
                                <label class="form-check-label">Activ</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success mt-3">Salvează modificările</button>
                    </form>
                </div>
            </div>
        @endif

        <div class="p-3 rounded-3 border bg-light mt-3" id="addVariantBox">
            <label class="form-label fw-semibold mb-2">Adaugă variantă</label>

            <form method="POST" action="{{ route('admin.products.variants.store', $product->id) }}">
                @csrf

                <div class="row g-2">
                    <div class="col-md-3">
                        <input class="form-control" name="shade" placeholder="Shade (ex: 01 Ivory)" value="{{ old('shade') }}">
                    </div>

                    <div class="col-md-3">
                        <div class="input-group">
                            <input type="number" step="0.01" min="0" class="form-control" id="quantity_value"
                                   placeholder="Cantitate" value="{{ old('quantity_value') }}">
                            <select class="form-select" id="quantity_unit">
                                <option value="ml">ml</option>
                                <option value="L">L</option>
                                <option value="g">g</option>
                                <option value="buc">buc</option>
                            </select>
                        </div>
                        <input type="hidden" name="quantity_label" id="quantity_label" value="{{ old('quantity_label') }}">
                    </div>

                    <div class="col-md-2">
                        <input type="number" step="0.01" min="0" class="form-control" name="price" placeholder="Preț" value="{{ old('price') }}">
                    </div>

                    <div class="col-md-2">
                        <input type="number" min="0" class="form-control" name="stock" placeholder="Stoc" required value="{{ old('stock') }}">
                    </div>

                    <div class="col-md-2 d-flex align-items-center gap-2">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" checked>
                        <label class="form-check-label">Activ</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-purple mt-3">Adaugă variantă</button>
            </form>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const checkbox = document.getElementById('toggleVariants');
    const section = document.getElementById('variantsSection');
    const baseQtySection = document.getElementById('baseQtySection');

    function syncSections() {
        const hasVariants = checkbox?.checked;
        if (section) section.style.display = hasVariants ? '' : 'none';
        if (baseQtySection) baseQtySection.style.display = hasVariants ? 'none' : '';
    }

    if (checkbox) {
        checkbox.addEventListener('change', syncSections);
        syncSections();
    }
    const successAlert = document.getElementById('flash-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'opacity 0.5s';
            successAlert.style.opacity = '0';
            setTimeout(() => successAlert.remove(), 500);
        }, 3000);
    }

    const qtyValue = document.getElementById('quantity_value');
    const qtyUnit  = document.getElementById('quantity_unit');
    const qtyLabel = document.getElementById('quantity_label');

    function syncQuantityLabel() {
        if (!qtyLabel) return;
        const v = qtyValue?.value?.trim();
        const u = qtyUnit?.value?.trim();
        qtyLabel.value = v ? `${v} ${u}` : '';
    }

    if (qtyValue && qtyUnit && qtyLabel) {
        qtyValue.addEventListener('input', syncQuantityLabel);
        qtyUnit.addEventListener('change', syncQuantityLabel);
        syncQuantityLabel();
    }

    const editBox  = document.getElementById('editVariantBox');
    const addBox   = document.getElementById('addVariantBox');
    const editForm = document.getElementById('editVariantForm');

    const editShade = document.getElementById('edit_shade');
    const editQtyValue = document.getElementById('edit_quantity_value');
    const editQtyUnit  = document.getElementById('edit_quantity_unit');
    const editQtyLabel = document.getElementById('edit_quantity_label');
    const editPrice = document.getElementById('edit_price');
    const editStock = document.getElementById('edit_stock');
    const editActive = document.getElementById('edit_is_active');

    function showEditHideAdd() {
        if (editBox) editBox.style.display = '';
        if (addBox) addBox.style.display = 'none';
    }

    function hideEditShowAdd() {
        if (editBox) editBox.style.display = 'none';
        if (addBox) addBox.style.display = '';
    }

    function parseQty(qty) {
        if (!qty) return { value: '', unit: 'ml' };
        const m = qty.trim().match(/^([0-9]+(?:[.,][0-9]+)?)\s*([A-Za-zăâîșț]+)$/i);
        if (!m) return { value: '', unit: 'ml' };
        return { value: m[1].replace(',', '.'), unit: m[2] };
    }

    function syncEditQtyLabel() {
        const v = editQtyValue?.value?.trim();
        const u = editQtyUnit?.value?.trim();
        if (!editQtyLabel) return;
        editQtyLabel.value = v ? `${v} ${u}` : '';
    }

    document.querySelectorAll('.btn-edit-variant').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;

            if (editShade) editShade.value = btn.dataset.shade || '';
            if (editPrice) editPrice.value = btn.dataset.price || '';
            if (editStock) editStock.value = btn.dataset.stock || 0;
            if (editActive) editActive.checked = (btn.dataset.active === '1');

            const parsed = parseQty(btn.dataset.qty);
            if (editQtyValue) editQtyValue.value = parsed.value;

            const allowed = ['ml','L','g','buc'];
            if (editQtyUnit) editQtyUnit.value = allowed.includes(parsed.unit) ? parsed.unit : 'ml';

            syncEditQtyLabel();

            if (editForm) editForm.action = `/admin/products/variants/${id}`;

            showEditHideAdd();
            if (editBox) editBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    document.getElementById('closeEditVariant')?.addEventListener('click', () => {
        hideEditShowAdd();
    });

    if (editQtyValue && editQtyUnit) {
        editQtyValue.addEventListener('input', syncEditQtyLabel);
        editQtyUnit.addEventListener('change', syncEditQtyLabel);
    }
});
</script>
@endsection
