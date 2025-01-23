@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between g-3">
                            <div class="nk-block-head-content">
                                <h3 class="nk-block-title page-title">Produkte / <strong class="text-primary small">Details</strong></h3>
                            </div>
                            <div class="nk-block-head-content">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Zurück</span></a>
                                <a href="{{ route('products.index') }}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                            </div>
                        </div>
                    </div><!-- .nk-block-head -->

                    <div class="nk-block">
                        <div class="card card-bordered">
                            <div class="card-aside-wrap">
                                <div class="card-content">
                                    <ul class="nav nav-tabs nav-tabs-mb-icon nav-tabs-card">
                                        <li class="nav-item">
                                            <a class="nav-link active"><em class="icon ni ni-product-circle"></em><span>Details</span></a>
                                        </li>
                                    </ul><!-- .nav-tabs -->

                                    <div class="card-inner">
                                        <div class="nk-block">
                                            <div class="nk-block-head">
                                                <h5 class="title">Produktdetails</h5>
                                            </div><!-- .nk-block-head -->

                                            <div class="profile-ud-list">
                                                <!-- Product Name -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produktname</span>
                                                        <span class="profile-ud-value">{{ $product->product_name }}</span>
                                                    </div>
                                                </div>

                                                <!-- Category Name -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Kategoriename</span>
                                                        <span class="profile-ud-value">{{ $product->category_name }}</span>
                                                    </div>
                                                </div>

                                                <!-- Location Name -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Standortname</span>
                                                        <span class="profile-ud-value">{{ $product->pro_location_name }}</span>
                                                    </div>
                                                </div>

                                                <!-- Zip Code -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Postleitzahl</span>
                                                        <span class="profile-ud-value">{{ $product->pro_zipcode }}</span>
                                                    </div>
                                                </div>

                                                {{-- <!-- Product Description -->
                                                <div class="profile-ud-item col-lg-12">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produktbeschreibung</span>
                                                        <div class="profile-ud-value">
                                                            <div class="product-description">
                                                                {!! $product->product_description !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                                <!-- Product Code -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produktcode</span>
                                                        <span class="profile-ud-value">{{ $product->product_code }}</span>
                                                    </div>
                                                </div>

                                                <!-- Product Price -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produktpreis</span>
                                                        <span class="profile-ud-value">€ {{ $product->product_regular_price }}</span>
                                                    </div>
                                                </div>

                                                <!-- Product Discount Price -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produkt-Rabattpreis</span>
                                                        <span class="profile-ud-value">€ {{ $product->product_discount_price }}</span>
                                                    </div>
                                                </div>

                                                <!-- Product Quantity -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produktmenge</span>
                                                        <span class="profile-ud-value">{{ $product->product_quantity }}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Abholzeit</span>
                                                        <span class="profile-ud-value">
                                                            {{ \Carbon\Carbon::parse($product->pickup_start_time)->format('h:i A') }} -
                                                            {{ \Carbon\Carbon::parse($product->pickup_end_time)->format('h:i A') }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <!-- Product Thumbnail Image -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produktminiaturansicht</span>
                                                        <img src="{{ asset('images/products/'.$product->product_thumbnail_image) }}" class="img-fluid" alt="" style="height: 40px; width: 40px;">
                                                    </div>
                                                </div>

                                                <!-- Product Status -->
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Produktstatus</span>
                                                        <span class="profile-ud-value">
                                                            @if($product->product_status == 'Active')
                                                                <span class="text-success">{{ $product->product_status }}</span>
                                                            @else
                                                                <span class="text-danger">{{ $product->product_status }}</span>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                    </div><!-- .card-inner -->
                                </div><!-- .card-content -->
                            </div><!-- .card-aside-wrap -->
                        </div><!-- .card -->
                    </div><!-- .nk-block -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
