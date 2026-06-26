@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Produse
        </h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-purple">
            <i class="bi bi-plus-circle me-1"></i> Adaugă produs
        </a>
    </div>

    @if(session('success'))
    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Închide"></button>
    </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nume</th>
                    <th>Slug</th>
                    <th>Descriere</th>
                    <th>Imagine</th>
                    <th>Brand</th>
                    <th>Categorie</th>
                    <th>Variante</th>
                    <th>Preț</th>
                    <th>Stoc</th>
                    <th>Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->slug ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($product->description, 60) ?? '-' }}</td> <!-- Nou -->
                        <td>
                            @if($product->mainImage)
                                <img src="{{ asset('storage/' . $product->mainImage->image_path) }}" alt="{{ $product->name }}" width="60">
                            @else
                                <span class="text-muted">Fără imagine</span>
                            @endif
                        </td>
                        <td>{{ $product->brand->name ?? '-' }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>
                            @if($product->variants_count > 0)
                                <span class="badge bg-info">
                                    {{ $product->variants_count }}
                                </span>
                            @else
                                <span class="badge bg-secondary">0</span>
                            @endif
                        </td>
                        <td>{{ number_format($product->price, 2) }} lei</td>
                        <td>{{ $product->stock }}</td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-primary">Editează</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Ești sigură că vrei să ștergi acest produs?')">
                                    Șterge
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">Nu există produse momentan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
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
