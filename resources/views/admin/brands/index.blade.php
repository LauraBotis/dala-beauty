@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Branduri
        </h2>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-purple">
            <i class="bi bi-plus-circle me-1"></i> Adaugă brand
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
                    <th>Id</th>
                    <th>Nume brand</th>
                    <th>Slug</th>
                    <th>Imagine</th>
                    <th>Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                    <tr>
                        <td>{{ $brand->id }}</td>
                        <td>{{ $brand->name }}</td>
                        <td>{{ $brand->slug ?? '-' }}</td>
                        <td>
                            @if($brand->image)
                                <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ $brand->name }}" width="60">
                            @else
                                <span class="text-muted">Fără imagine</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-sm btn-outline-primary">
                                Editează
                            </a>

                            <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Ești sigur că vrei să ștergi acest brand?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    Șterge
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Nu există branduri.</td>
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
