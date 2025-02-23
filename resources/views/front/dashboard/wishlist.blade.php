@extends('front.dashboard.layouts.master')
@section('content')
<div class="body-content">
    <div class="decoration blur-2"></div>
    <div class="decoration blur-3"></div>
    <div class="container-xxl">
        <div class="align-items-end row g-4 mb-4" data-aos="fade-down">
            <div class="col">
                <!-- start section header -->
                <div class="section-header">
                    <div class="font-caveat fs-4 fw-bold fw-medium section-header__subtitle text-capitalize text-center text-xl-start text-primary">Gespeichert</div>
                    <h2 class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start h3">Gespeicherte Angebote</h2>
                    <div class="sub-title fs-16 text-center text-xl-start">Entdecken Sie spannende Kategorien. <span class="text-primary fw-semibold">Finden Sie, was Sie suchen.</span></div>
                </div>
            </div>
        </div>

        @foreach ($wishlistItems as $item)
        <div class="border-0 card card-hover flex-fill overflow-hidden rounded-3 shadow-sm w-100 card-hover-bg mb-3">
            <a href="{{route('front.product.details', encrypt($item->id))}}" class="stretched-link"></a>
            <div class="card-body p-0">
                <div class="g-0 h-100 row">
                    <div class="col-lg-3 col-md-5 col-sm-4 col-xxl-2 position-relative">
                        <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                            <img src="{{ asset('images/products/' . $item->product_thumbnail_image) }}" alt="{{ $item->product_name }}" class="h-100 w-100 object-fit-cover">
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-7 col-sm-8 col-xxl-10 p-3 p-lg-4 p-md-3 p-sm-4">
                        <div class="d-flex flex-column h-100">
                            <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                <a href="javascript:void(0);" class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary remove-wishlist-item" data-id="{{ $item->wishlist_id }}" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Entfernen">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                        <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                    </svg>
                                </a>
                            </div>

                           <div class="align-items-center d-flex flex-wrap gap-1 text-primary card-start mb-2">
                                <!-- Start Ratings -->
                                @if ($item->average_rating)
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="fa-solid fa-star {{ $i <= floor($item->average_rating) ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                    <!-- Rating Counter Text -->
                                    <span class="fw-medium text-primary">
                                        <span class="fs-6 fw-semibold me-1">({{ number_format($item->average_rating, 1) }})</span>
                                        {{ $item->total_reviews }} Bewertungen
                                    </span>
                                @else
                                    <span class="text-muted">Noch keine Bewertungen</span>
                                @endif
                            </div>
                            <!-- End Ratings -->
                            <!-- start card title -->
                            <h4 class="fs-18 fw-semibold mb-0">
                                <span>{{ $item->product_name }}</span>
                            </h4>
                            <p class="mt-1 fs-14 text-muted">
                                {!! \Illuminate\Support\Str::limit(strip_tags($item->product_description), 250) !!}
                            </p>
                            <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                    <h4>€ {{ number_format($item->product_discount_price ?: $item->product_regular_price, 2, ',', '.') }}</h4>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <nav class="justify-content-center mt-4 pagination align-items-center">
            {{ $wishlistItems->links('vendor.pagination.custom') }}
        </nav>
    </div>
</div>
@endsection
