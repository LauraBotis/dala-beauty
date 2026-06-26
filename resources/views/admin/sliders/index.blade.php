@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Slidere Homepage
        </h2>
        <a href="{{ route('admin.sliders.create') }}" class="btn btn-purple">
            <i class="bi bi-plus-circle me-1"></i> Adaugă slider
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
                    <th style="width: 140px;">Imagine</th>
                    <th>Titlu</th>
                    <th>Link</th>
                    <th>Activ</th>
                    <th>Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sliders as $slider)
                    <tr>
                        <td>{{ $slider->id }}</td>
                        <td>
                            @if($slider->images->count())
                                <div id="carousel-{{ $slider->id }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
                                    <div class="carousel-inner" style="max-height: 80px;">
                                        @foreach($slider->images as $key => $image)
                                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                <img src="{{ asset('storage/' . $image->image_path) }}" 
                                                     class="d-block w-100" 
                                                     alt="slider image"
                                                     style="max-height: 80px; object-fit: contain;">
                                            </div>
                                        @endforeach
                                    </div>
                                    {{-- Butoanele de navigare au fost eliminate --}}
                                </div>
                            @else
                                <span class="text-muted">Fără imagine</span>
                            @endif
                        </td>
                        <td>{{ $slider->title ?? '-' }}</td>
                        <td>{{ $slider->link ?? '-' }}</td>
                        <td>
                            @if($slider->is_active)
                                <span class="badge bg-success">Activ</span>
                            @else
                                <span class="badge bg-secondary">Inactiv</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn btn-sm btn-outline-primary">Editează</a>
                            <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Ștergi sliderul?')">Șterge</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Nu există slidere.</td>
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
