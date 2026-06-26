@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">
        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <div class="col-md-8">
            <div class="card p-4 shadow-sm profile-header-card">
                <h3 class="fw-bold mb-4">Editează recenzia</h3>

                <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="product_id" value="{{ $review->product_id }}">

                    <div class="mb-3 d-flex align-items-center gap-3">
                        <label for="rating" class="form-label mb-0">Rating</label>
                        <select name="rating" id="rating" class="form-select w-auto">
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ $review->rating == $i ? 'selected' : '' }}>
                                    {{ $i }} ⭐
                                </option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">Comentariu</label>
                        <textarea name="comment" id="comment" class="form-control" rows="4" required>{{ $review->comment }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-purple rounded-pill px-4">
                            Înapoi
                        </a>
                        <button type="submit" class="btn btn-purple rounded-pill px-4">
                            Salvează modificările
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
