@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4 rounded-4 shadow-sm bg-white">
    <h2 class="fw-bold mb-4 text-purple" style="font-family: 'Playfair Display', serif;">
        Editează utilizatorul
    </h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Prenume</label>
            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $user->first_name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nume</label>
            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $user->last_name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Telefon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
        </div>

        <button type="submit" class="btn btn-purple">Salvează modificările</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Anulează</a>
    </form>
</div>
@endsection
