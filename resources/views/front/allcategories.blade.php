@extends('front.layouts.master')

@section('content')
    <div class="py-5 bg-primary position-relative overflow-hidden text-white bg-primary bg-size-contain home-about js-bg-image"
        data-image-src="assets/images/lines.svg" style="background-image: url('assets/images/lines.svg');">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-8 col-xl-7">
                    <!-- Section Header -->
                    <div class="section-header text-center mb-5" data-aos="fade-down">
                        <div class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize">
                            Alle Kategorien
                        </div>
                        <h2 class="display-5 fw-semibold mb-3 section-header__title text-capitalize">Kategorien Entdecken</h2>
                        <div class="sub-title fs-16">Entdecken Sie aufregende Kategorien. <span class="fw-semibold">Finden Sie,
                                was Sie suchen.</span></div>
                    </div>
                </div>
            </div>

            <!-- Categories Grid -->
            <div class="row g-4">
                @foreach ($categories as $category)
                    <div class="col-md-4 col-lg-3">
                        <div class="region-card rounded-4 overflow-hidden position-relative text-white">
                            <div class="region-card-image">
                                <img src="{{ asset($category->category_image) }}" alt="{{ $category->category_name }}"
                                    class="h-100 object-fit-cover w-100">
                            </div>
                            <div class="region-card-content d-flex flex-column h-100 position-absolute start-0 top-0 w-100">
                                <div class="region-card-info">
                                    <h4 class="font-caveat mb-0">{{ $category->category_name }}</h4>
                                </div>
                                <a href="{{ route('product.search', ['category_id' => $category->id]) }}"
                                    class="align-items-center d-flex fw-semibold justify-content-between mt-auto region-card-link">
                                    <div class="fs-12 region-card-link-text text-uppercase text-white">Mehr Entdecken</div>
                                    <div
                                        class="align-items-center bg-blur text-white btn-icon-md d-flex end-0 justify-content-center rounded-circle">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd"
                                                d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                                            </path>
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
