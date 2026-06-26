@extends('layouts.admin')

@section('content')
<div class="admin-dashboard-content p-4">
    <h3 class="admin-page-title mb-4">
        <i class="bi bi-shield-lock-fill me-2"></i> Securitate (2FA)
    </h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-4 p-4 admin-2fa-card">

        <p class="mb-3">
            <strong>Status 2FA:</strong>
            @if($user->two_factor_enabled)
                <span class="badge bg-success ms-2">Activ</span>
            @else
                <span class="badge bg-secondary ms-2">Inactiv</span>
            @endif
        </p>

        @if(!$user->two_factor_secret)

            <p class="text-muted">
                Activează 2FA pentru contul de administrator. La următoarea autentificare, după parolă, vei introduce și codul de 6 cifre din Google Authenticator.
            </p>

            <form method="POST" action="{{ route('admin.security.enable') }}">
                @csrf
                <button class="btn btn-purple">
                    Activează autentificarea în doi pași
                </button>
            </form>

        @elseif(!$user->two_factor_enabled)

            <hr class="my-4">

            <h6 class="mb-3 admin-2fa-subtitle"> Scanează codul QR în Google Authenticator</h6>
            
            <div class="qr-wrapper mb-3">
                {!! $qrSvg !!}
            </div>

            <p class="text-muted small">
                Dacă nu poți scana codul, folosește cheia:
                <strong>{{ $user->two_factor_secret }}</strong>
            </p>

            <hr class="my-4">

            <h6 class="mb-3 admin-2fa-subtitle"> Confirmă codul de 6 cifre</h6>

            <form method="POST" action="{{ route('admin.security.confirm') }}" class="mb-3">
                @csrf
                <div class="input-group twofa-input-group">
                    <input type="text" name="code" class="form-control" placeholder="123456" autocomplete="one-time-code">
                    <button class="btn btn-purple">Confirmă</button>
                </div>
            </form>

            <form method="POST" action="{{ route('admin.security.disable') }}">
                @csrf
                <button class="btn btn-outline-danger">
                    Renunță / Dezactivează
                </button>
            </form>

        @else

            <hr class="my-4">

            <h6 class="mb-3 admin-2fa-subtitle">Coduri de recuperare</h6>

            <div class="row g-2">
                @foreach($user->two_factor_recovery_codes as $code)
                    <div class="col-md-6 col-lg-4">
                        <div class="recovery-code-box">
                            <code>{{ $code }}</code>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="text-muted small mt-3">
                Păstrează aceste coduri într-un loc sigur. Fiecare cod poate fi folosit o singură dată.
            </p>

            <hr class="my-4">

            <form method="POST" action="{{ route('admin.security.disable') }}">
                @csrf
                <button class="btn btn-outline-danger">
                    Dezactivează 2FA
                </button>
            </form>

        @endif
    </div>
</div>
@endsection