<div class="container my-5">
    <h2 class="text-center mb-4 dala-featured_brands-title">
        <i class="bi bi-stars me-2"></i> Branduri disponibile
    </h2>

    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-4 justify-content-center">
        @foreach($brands as $brand)
            <div class="col text-center">
                <a href="{{ route('brands.show', $brand->slug) }}"
                   class="text-decoration-none text-dark">

                    <div class="brand-card p-3 bg-white rounded shadow-sm h-100 d-flex flex-column align-items-center">

                        @if($brand->image)
                            <img src="{{ asset('storage/' . $brand->image) }}"
                                 alt="{{ $brand->name }}"
                                 class="img-fluid mb-2 brand-logo">
                        @else
                            <img src="{{ asset('images/no-image.png') }}"
                                 alt="Brand fără imagine"
                                 class="img-fluid mb-2 brand-logo">
                        @endif

                        <span class="brand-name fw-semibold">
                            {{ $brand->name }}
                        </span>

                    </div>

                </a>
            </div>
        @endforeach
    </div>
</div>
