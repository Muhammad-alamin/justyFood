@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="nk-block-head">
                                <div class="nk-block-head-content">
                                    <h4 class="nk-block-title">Produktbestand</h4>
                                </div>
                            </div>
                            @if(Session::has('success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                    <strong>{{ session('success') }}</strong>
                                </div>
                            @elseif(Session::has('warning'))
                                <div class="alert alert-danger alert-block">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                    <strong>{{ session('warning') }}</strong>
                                </div>
                            @endif
                            @if(Session::has('error'))
                                <div class="alert alert-danger alert-block">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                    <strong>{{ session('error') }}</strong>
                                </div>
                            @endif

                        </div> <!-- nk-block -->

                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <div class="align-items-end row g-4 mb-4" data-aos="fade-down">
                <div class="col">
                    <!-- start section header -->
                    <div class="section-header">
                        <!-- start subtitle -->
                        <div class="font-caveat fs-4 fw-bold fw-medium section-header__subtitle text-capitalize text-center text-primary text-xl-start">
                            Mein Bestand
                        </div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2 class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start h3">
                            Verfügbare Produkte
                        </h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16 text-center text-xl-start">
                            Überprüfen Sie Ihren aktuellen Produktbestand. <span class="text-primary fw-semibold">Verwalten Sie Ihre Produkte effizient.</span>
                        </div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
            <!-- start card list -->
            @foreach ($products as $product)
                @if ($product->vendor_id == auth()->user()->id)
                    <div class="border-0 card card-hover flex-fill overflow-hidden rounded-3 shadow-sm w-100 card-hover-bg mb-3">
                        <div class="card-body p-0">
                            <div class="g-0 h-100 row">
                                <div class="col-lg-3 col-md-5 col-sm-4 col-xxl-2 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                             alt="{{ $product->product_name }}" class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                    </div>
                                </div>
                                <div class="col-lg-9 col-md-7 col-sm-8 col-xxl-10 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            @if($product->product_approval == 'Unapproved')
                                                <a href="#" class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary disabled" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Bestand aktualisieren">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                                        <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.232 2.31a.25.25 0 0 0 0 .384l2.368 1.305A.25.25 0 0 0 8 4.466z"/>
                                                    </svg>
                                                </a>
                                            @else
                                                <a href="{{route('stock.edit',\Illuminate\Support\Facades\Crypt::encryptString($product->id))}}" class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Bestand aktualisieren">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                                                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z"/>
                                                        <path d="M8 4.466V.534a.25.25 0 0 0-.41-.192L5.232 2.31a.25.25 0 0 0 0 .384l2.368 1.305A.25.25 0 0 0 8 4.466z"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            <span>{{ $product->product_name }}</span>
                                            @if ($product->product_approval == 'Approved')
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                     fill="currentColor" class="bi bi-patch-check-fill text-success"
                                                     viewBox="0 0 16 16">
                                                    <path
                                                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                                    </path>
                                                </svg>
                                            @endif
                                        </h4>
                                        <!-- end /. card title -->
                                        <!-- start card description -->
                                        <p class="mt-1 fs-14 text-muted">{!! \Illuminate\Support\Str::limit(strip_tags($product->product_description), 500) !!}</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                            <div class="d-flex gap-2 align-items-center fs-6 fw-semibold">
                                                <span class="text-muted">
                                                    Bestand: {{ $product->product_quantity }}
                                                </span>
                                            </div>
                                            <div class="d-flex gap-2 align-items-center fs-6 fw-semibold">
                                                @if($product->product_quantity >= 1)
                                                    <span class="tb-status text-success">Verfügbar</span>
                                                @else
                                                    <span class="tb-status text-danger">Nicht vorrätig</span>
                                                @endif
                                            </div>
                                        </div>
                                        <!-- end contact content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
            <!-- end /. card list -->
            <!-- Start Pagination -->
            <nav class="justify-content-center mt-5 pagination align-items-center">
                {{ $products->links('vendor.pagination.custom') }}
            </nav>
            <!-- End Pagination -->
        </div>
    </div>

@endsection
