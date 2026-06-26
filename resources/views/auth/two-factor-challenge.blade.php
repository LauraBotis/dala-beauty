@extends('layouts.app')

@section('content')
<div class="container py-5 twofa-page">
    <h3 class="fw-bold mb-3 twofa-title">Verificare în 2 pași</h3>
    <p class="text-muted">Introdu codul de 6 cifre din aplicația Authenticator sau un recovery code.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('2fa.challenge.store') }}" class="card p-4 shadow-sm border-0 twofa-card">
        @csrf

        <div class="mb-3">
            <label class="form-label">Cod 2FA</label>
            <input type="text" name="code" class="form-control" placeholder="123456" autocomplete="one-time-code">
        </div>

        <div class="text-center twofa-divider my-3">sau</div>

        <div class="mb-3">
            <label class="form-label">Recovery code</label>
            <input type="text" name="recovery_code" class="form-control" placeholder="XXXXXXXXXX-XXXXXXXXXX">
        </div>

        <button class="btn btn-purple w-100">Confirmă</button>
    </form>
</div>
@endsection
