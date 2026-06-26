@extends('layouts.app')

@section('content')
<div class="dala-container py-5">
    <div class="row">
        <div class="col-md-4 mb-4 mb-md-0">
            @include('user.profile.sidebar')
        </div>

        <div class="col-md-8" id="reviews-section">
            <div class="card p-4 shadow-sm">
                <h3 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">
                    Recenziile mele
                </h3>

                @if($reviews->isEmpty())
                    <div class="profile-alert mb-0">
                        Nu ai oferit încă nicio recenzie.
                    </div>
                @else
                    <div class="row row-cols-1 g-3">
                        @foreach($reviews as $review)
                            <div class="col">
                                <div class="card shadow-sm">
                                    <div class="card-body" style="font-family: 'Playfair Display', serif;">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="fw-bold mb-1">
                                                    {{ $review->product->name ?? 'Produs șters' }}
                                                </h6>
                                                <small class="text-muted">
                                                    {{ $review->created_at->format('d.m.Y H:i') }}
                                                </small>
                                            </div>

                                            <span class="text-purple fw-bold">
                                                {{ $review->rating }}/5
                                            </span>
                                        </div>

                                        @if(!empty($review->comment))
                                            <p class="mb-0 mt-2 text-muted" style="font-family: 'Playfair Display', serif;">
                                                {{ $review->comment }}
                                            </p>
                                        @endif

                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                        <div>
                                            @if($review->product)
                                                <a href="{{ route('product.show', $review->product->slug) }}"
                                                class="btn btn-purple btn-sm">
                                                    Vezi produsul
                                                </a>
                                            @endif
                                        </div>

                                        <div class="d-flex gap-2">
                                            <a href="{{ route('reviews.edit', $review->id) }}"
                                            class="btn btn-outline-purple btn-sm">
                                                Editează
                                            </a>

                                            <form action="{{ route('reviews.destroy', $review->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Sigur vrei să ștergi această recenzie?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    Șterge
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
