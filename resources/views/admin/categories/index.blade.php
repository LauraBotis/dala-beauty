@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Categorii
        </h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-purple">
            <i class="bi bi-plus-circle me-1"></i> Adaugă categorie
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
                    <th>ID</th>
                    <th>Nume categorie</th>
                    <th>Categorie părinte</th>
                    <th>Subcategorie</th>
                    <th>Slug</th>
                    <th>Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        
                        {{-- Nume --}}
                        <td>{{ $category->name }}</td>

                        {{-- Categorie părinte --}}
                        <td>
                            {{ $category->parent && $category->parent->parent ? $category->parent->parent->name : ($category->parent ? $category->parent->name : '-') }}
                        </td>

                        {{-- Subcategorie --}}
                        <td>
                            {{ $category->parent && $category->parent->parent ? $category->parent->name : '-' }}
                        </td>

                        {{-- Slug --}}
                        <td>{{ $category->slug }}</td>

                        {{-- Acțiuni --}}
                        <td>
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary">
                                Editează
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Ești sigură că vrei să ștergi această categorie?')">
                                    Șterge
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Nu există categorii.</td>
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
