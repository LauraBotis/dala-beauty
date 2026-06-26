@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Adaugă slider nou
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

    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label fw-semibold">Titlu (opțional)</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}">
        </div>

        <div class="mb-3">
            <label for="link" class="form-label fw-semibold">Link (opțional)</label>
            <input type="url" class="form-control" id="link" name="link" value="{{ old('link') }}">
        </div>

        <div class="mb-3">
            <label for="images" class="form-label fw-semibold">Imagini slider (poți selecta mai multe)</label>
            <input type="file" class="form-control" id="images" name="images[]" accept="image/*" multiple required>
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
            <i class="bi bi-save me-1"></i> Salvează
        </button>
    </form>
</div>
@endsection
