@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">

        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <div class="col-md-8">
            <div class="card p-4 shadow-sm">

                <h3 class="profile-personal-title fw-bold mb-4">
                    Datele tale personale
                </h3>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('profil.update') }}"
                      method="POST"
                      class="profile-personal-form">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="first_name" class="form-label">
                            Prenume
                        </label>
                        <input type="text"
                               name="first_name"
                               class="form-control"
                               value="{{ $user->first_name }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="last_name" class="form-label">
                            Nume
                        </label>
                        <input type="text"
                               name="last_name"
                               class="form-control"
                               value="{{ $user->last_name }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Adresă de email
                        </label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ $user->email }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            Telefon
                        </label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ $user->phone }}">
                    </div>

                    <button type="submit" class="btn btn-purple">
                        Actualizează
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection