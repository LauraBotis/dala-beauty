@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4 p-4 profile-security-card">
                <h3 class="fw-bold mb-4">
                    <i class="bi bi-shield-lock-fill me-2"></i>Securitate cont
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

                <div class="mb-3 profile-security-status">
                    <strong>Status 2FA:</strong>
                    @if($user->two_factor_enabled)
                        <span class="badge bg-success ms-2">Activ</span>
                    @else
                        <span class="badge bg-secondary ms-2">Inactiv</span>
                    @endif
                </div>

                @if(!$user->two_factor_secret)

                    <p class="text-muted mb-3 profile-security-subtitle">
                        Activează autentificarea în doi pași pentru un plus de securitate. La următoarea autentificare,
                        după parolă, vei introduce și un cod de 6 cifre generat pe telefon.
                    </p>

                    <form method="POST" action="{{ route('profil.security.enable') }}">
                        @csrf
                        <button class="btn btn-purple">
                            Activează autentificarea în doi pași
                        </button>
                    </form>

                @elseif(!$user->two_factor_enabled)

                    <hr class="my-4">

                   <h5 class="fw-bold mb-3 profile-security-subtitle">
                             Scanează codul QR în Google Authenticator
                    </h5>

                    <div class="mb-3 text-center qr-wrapper">
                        @if($qrSvg)
                            {!! $qrSvg !!}
                        @endif
                    </div>

                    <div class="alert alert-light border profile-security-subtitle">
                        <div class="mb-1">
                            Dacă nu poți scana codul, folosește cheia:
                        </div>
                        <code class="d-inline-block">{{ $user->two_factor_secret }}</code>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3 profile-security-subtitle">
                            Confirmă codul de 6 cifre
                    </h5>

                    <form method="POST" action="{{ route('profil.security.confirm') }}">
                        @csrf
                        <div class="mb-3 twofa-input-group">
                            <label class="form-label">Cod 2FA</label>
                            <div class="input-group">
                                <input type="text" name="code" class="form-control" placeholder="123456" autocomplete="one-time-code">
                                <button class="btn btn-purple" type="submit">
                                    Confirmă
                                </button>
                            </div>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('profil.security.disable') }}" class="mt-2">
                        @csrf
                        <button class="btn btn-outline-danger">
                            Renunță / Dezactivează
                        </button>
                    </form>

                @else

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3 profile-security-subtitle">
                        Coduri de recuperare
                    </h5>

                    <p class="text-muted profile-security-subtitle">
                        Păstrează aceste coduri într-un loc sigur. Fiecare cod poate fi folosit o singură dată,
                        în cazul în care nu mai ai acces la telefon.
                    </p>

                    <div class="row g-2 mb-3">
                        @foreach($user->two_factor_recovery_codes as $code)
                            <div class="col-md-6">
                                <div class="recovery-code-box">
                                    <code>{{ $code }}</code>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('profil.security.disable') }}">
                        @csrf
                        <button class="btn btn-outline-danger">
                            Dezactivează 2FA
                        </button>
                    </form>

                @endif
            </div>
        </div>
    </div>
</div>
@endsection
