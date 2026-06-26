@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-purple" style="font-family: 'Playfair Display', serif;">
            Adaugă Brand Nou
        </h2>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Înapoi la branduri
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

    <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nume brand</label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Ex: L'Oréal, Maybelline" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label fw-semibold">Imagine (logo brand)</label>
            <input class="form-control" type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn btn-purple">
            <i class="bi bi-plus-circle me-1"></i> Salvează brandul
        </button>
    </form>
</div>
@endsection
