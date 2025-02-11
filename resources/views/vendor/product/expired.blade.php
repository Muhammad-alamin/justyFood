@extends('vendor.layouts.master') {{-- Assuming you have a layout named app.blade.php --}}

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
                                    <h4 class="nk-block-title">Produktliste</h4>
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
                            Meine Anzeigen
                        </div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2 class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start h3">
                            Abgelaufene Anzeigen
                        </h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16 text-center text-xl-start">
                            Entdecken Sie spannende Kategorien. <span class="text-primary fw-semibold">Finden Sie, wonach Sie suchen.</span>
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
                        {{--  <a href="{{ route('vendor.product.details', encrypt($product->id)) }}" class="stretched-link"></a>  --}}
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
                                            <a href="{{ route('products.edit', encrypt($product->id)) }}"
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
                                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                    <path
                                                        d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                    <path fill-rule="evenodd"
                                                        d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('products.delete', encrypt($product->id)) }}"
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
                                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Delete"
                                                onclick="return confirm('Sind Sie sicher, dass Sie löschen möchten?')">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                                    <path
                                                        d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                                </svg>
                                            </a>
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
                                            <a href="javascript:void(0)"
                                                class="d-flex gap-2 align-items-center fs-6 fw-semibold">
                                                @if (!empty($product->product_regular_price))
                                                    @if ($product->product_discount_price)
                                                        <span class="text-success fw-semibold">
                                                            €{{ number_format($product->product_discount_price, 2, ',', '.') }}
                                                        </span>
                                                        <del class="text-muted">
                                                            €{{ number_format($product->product_regular_price, 2, ',', '.') }}
                                                        </del>
                                                    @else
                                                        <span class="text-primary fw-semibold">
                                                            €{{ number_format($product->product_regular_price, 2, ',', '.') }}
                                                        </span>
                                                    @endif
                                                @endif

                                            </a>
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
