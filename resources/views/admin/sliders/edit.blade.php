@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Editează slider
        </h2>
        <a href="{{ route('admin.sliders.index') }}" class="btn btn-outline-secondary">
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

    <form action="{{ route('admin.sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Imagini existente</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach($slider->images as $image)
                    <div class="position-relative text-center">
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="slider image" width="100" class="rounded shadow-sm">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label for="images" class="form-label fw-semibold">Adaugă imagini noi (opțional)</label>
            <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label fw-semibold">Titlu (opțional)</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $slider->title) }}">
        </div>

        <div class="mb-3">
            <label for="link" class="form-label fw-semibold">Link (opțional)</label>
            <input type="url" class="form-control" id="link" name="link" value="{{ old('link', $slider->link) }}">
        </div>

        <div class="mb-4 p-3 rounded-3 border border-purple bg-light">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold text-purple" for="is_active">
                    Activează sliderul
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-purple">
            <i class="bi bi-save me-1"></i> Salvează modificările
        </button>
    </form>
</div>
@endsection
