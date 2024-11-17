@extends('front.layouts.master')
@section('content')

@section('title')
    @if (isset($eachBrand->meta_title))
        {{$eachBrand->meta_title}}
    @endif
@endsection
@section('description')
    @if (isset($eachBrand->meta_description))
        {{$eachBrand->meta_description}}
    @endif
@endsection

<style>
    /* Adjust product image size for smaller screens */
    @media (max-width: 767px) {
        .product-image {
            max-height: 140px;
            object-fit: cover; /* Ensure the image covers the specified dimensions */
        }
    }
</style>
    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb bb-no">
                    <li><a href="{{ route('home') }}">@lang('public.home')</a></li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of Page Content -->
        <div class="page-content">
            <div class="container">
                <div class="container">
                    <!-- Start of Shop Banner -->
                    <div class="shop-default-banner banner d-flex align-items-center mb-5 br-xs"
                    style="background-image: url({{asset('front/assets/images/shop_page_image.webp')}}); style="width: 1240px; height: 300px;">
                    <div class="banner-content">
                        {{-- <h4 class="banner-subtitle text-white font-weight-bold">{{ $category->parent_sub_categories->sub_cat_name }}</h4> --}}
                        <h3 class="banner-title text-white text-uppercase font-weight-bolder ls-normal">{{ $eachBrand->brand_name }}</h3>
                        <a href="shop-banner-sidebar.html" class="btn btn-dark btn-rounded btn-icon-right">@lang('public.discover_now')<i class="w-icon-long-arrow-right"></i></a>
                    </div>
                 </div>
                <br>
                <!-- End of Shop Banner -->

                <!-- Start of Shop Content -->
                <div class="shop-content row gutter-lg mb-10 ">
                    <!-- Start of Sidebar, Shop Sidebar -->
                    <aside class="sidebar shop-sidebar sticky-sidebar-wrapper sidebar-fixed ">
                        <!-- Start of Sidebar Overlay -->
                        <div class="sidebar-overlay"></div>
                        <a class="sidebar-close" href="#"><i class="close-icon"></i></a>

                        <!-- Start of Sidebar Content -->
                        <div class="sidebar-content scrollable">
                            <!-- Start of Sticky Sidebar -->
                            <div class="sticky-sidebar">
                                <div class="filter-actions">
                                    <label>@lang('public.filter')</label>
                                    <a href="#" class="btn btn-dark btn-link filter-clean">@lang('public.clean_all')</a>
                                </div>
                                <!-- Start of Collapsible widget -->
                                <div class="widget widget-collapsible">
                                    <h3 class="widget-title"><label>@lang('public.all_categories')</label></h3>
                                    <ul class="widget-body filter-items search-ul" style="height: 300px; overflow-y: scroll;">
                                        @foreach($brand as $eachBrand)
                                                    <li>
                                                        <a href="{{ route('brand.product', encrypt($eachBrand->id)) }}">
                                                            {{ $eachBrand->brand_name }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                    </ul>
                                </div>
                                <!-- End of Collapsible Widget -->

                                <!-- Start of Collapsible Widget -->
                                <div class="widget widget-collapsible">
                                    <h3 class="widget-title"><label>@lang('public.price')</label></h3>
                                    <div class="widget-body">
                                        <form class="price-range" action="{{ route('front.shop') }}" method="GET">
                                            <input type="number" name="min_price" value="" class="min_price text-center" placeholder="@lang('public.min')">
                                            <span class="delimiter">-</span>
                                            <input type="number" name="max_price" value="" class="max_price text-center" placeholder="@lang('public.max')">
                                            <button type="submit" class="btn btn-primary btn-rounded">@lang('public.go')</button>
                                        </form>
                                    </div>
                                </div>
                                <!-- End of Collapsible Widget -->

                                <!-- Start of Collapsible Widget -->
                                <form action="{{ route('front.shop') }}" method="GET" enctype="multipart/form-data">
                                    <div class="widget widget-collapsible ">
                                        <h3 class="widget-title"><span>@lang('public.brand')</span></h3>
                                        <div class="widget-body">
                                            <span>@lang('public.filter')</span>
                                            <button type="submit" class="btn btn-sm btn-primary" style="margin-left: 70px">@lang('public.filter')</button>
                                        </div>
                                        <ul class="widget-body myclass font-size-lg" style="height: 300px; overflow-y: scroll;">
                                            @foreach($brand as $eachbrand)
                                                @php
                                                    $checked = [];
                                                    if (isset($_GET['brandFilter']))
                                                    {
                                                        $checked = $_GET['brandFilter'];
                                                    }
                                                @endphp
                                                <li style="margin-top: 10px;"><input type="checkbox" name="brandFilter[]" value="{{ $eachbrand->id }}" @if(in_array($eachbrand->id,$checked)) checked @endif">
                                                    <span style="font-size: 17px;">{{ $eachbrand->brand_name }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </form>
                                <!-- End of Collapsible Widget -->

                            </div>
                            <!-- End of Sidebar Content -->
                        </div>
                        <!-- End of Sidebar Content -->
                    </aside>
                    <!-- End of Shop Sidebar -->

                    <!-- Start of Shop Main Content -->
                    <div class="main-content">
                        <nav class="toolbox sticky-toolbox sticky-content fix-top">
                            <div class="toolbox-left">
                                <a href="#" class="btn btn-primary btn-outline btn-rounded left-sidebar-toggle btn-icon-left d-block d-lg-none"><i class="w-icon-category"></i><span>@lang('public.filters')</span></a>
                                <div class="toolbox-item toolbox-sort text-dark"></div>
                            </div>
                            <div class="toolbox-right" style="margin-bottom: 20px">
                                <form name="sortProducts" id="shortProducts">
                                    <div class="toolbox-item toolbox-sort select-box text-dark">
                                        <label>@lang('public.sort_by')</label>
                                        <select name="sort" id="sort" class="form-control">
                                            <option value="default" selected="selected">@lang('public.all')</option>
                                            <option value="popularity" @if(isset($_GET['sort']) && $_GET['sort']== "popularity") selected="selected" @endif>@lang('public.sort_by_popularity')</option>
                                            <option value="latest" @if(isset($_GET['sort']) && $_GET['sort']== "latest") selected="selected" @endif>@lang('public.sort_by_latest')</option>
                                            <option value="price_asc" @if(isset($_GET['sort']) && $_GET['sort']== "price_asc") selected="selected" @endif>@lang('public.sort_by_price_low_high')</option>
                                            <option value="price_desc" @if(isset($_GET['sort']) && $_GET['sort']== "price_desc") selected="selected" @endif>@lang('public.sort_by_price_high_low')</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </nav>
                        <div class="product-wrapper row cols-md-3 cols-sm-2 cols-2">
                            @foreach($products as $product)
                                <div class="compare-col compare-product">
                                    <div class="product text-center">
                                        <figure class="product-media">
                                            <a href="{{ route('product.details', encrypt($product->id)) }}">
                                                <img class="product-image" src="{{ asset('images/products/'.$product->product_thumbnail_image) }}" alt="Product" width="300" height="338" style="height: 300px;" />
                                            </a>
                                            <div class="product-action-horizontal">
                                                <input type="hidden" value="{{ $product->id }}" name="pro_id">
                                                <input type="hidden" value="{{ $product->brand_id }}" name="brand_id">
                                                <input type="hidden" value="{{ $product->category_id }}" name="category_id">
                                                <input type="hidden" value="{{ $product->product_name }}" name="pro_name">
                                                <input type="hidden" value="{{ $product->product_code }}" name="pro_code">
                                                @php
                                                    $countWishlist = \Illuminate\Support\Facades\Auth::check() ? \App\Model\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id])->count() : 0;
                                                @endphp

                                                @if(\Illuminate\Support\Facades\Auth::check())
                                                    <button type="button" class="updateWishlist btn-product-icon btn-sm" data-pro_id="{{ $product->id }}">
                                                        <i class="{{ $countWishlist > 0 ? 'w-icon-heart-full' : 'w-icon-heart' }}"></i>
                                                    </button>
                                                @else
                                                    <a class="btn-product-icon btn-sm w-icon-heart userLogin" title="@lang('public.add_to_wishlist')"><span></span></a>
                                                @endif

                                                @php
                                                    $countComparelist = \App\Model\Compare::where(['product_id' => $product->id, 'session_id' => \Illuminate\Support\Facades\Session::get('session_id')])->count();
                                                @endphp
                                                <button type="button" class="btn-product-icon btn-md btn-icon-left updateCompare" data-product_id="{{ $product->id }}" title="@lang('public.add_to_compare_list')">
                                                    <i class="{{ $countComparelist > 0 ? 'w-icon-check-solid' : 'w-icon-compare' }}"></i>
                                                </button>
                                            </div>
                                        </figure>
                                        <div class="product-details">
                                            <div class="product-cat">
                                                @if (app()->getLocale() == 'gr')
                                                <a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->category_name_german }}</a>
                                                @elseif (app()->getLocale() == 'it')
                                                <a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->category_name_italian }}</a>

                                                @elseif (app()->getLocale() == 'fr')
                                                <a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->category_name_french }}</a>

                                                @elseif (app()->getLocale() == 'sp')
                                                <a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->category_name_spanish }}</a>

                                                @else
                                                <a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->category_name }}</a>
                                                @endif
                                            </div>
                                            <h3 class="product-name">
                                                @if (app()->getLocale() == 'gr')
                                                <a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_german }}</a>
                                                @elseif (app()->getLocale() == 'it')
                                                <a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name_italian}}</a>

                                                @elseif (app()->getLocale() == 'fr')
                                                <a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name_french}}</a>

                                                @elseif (app()->getLocale() == 'sp')
                                                <a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name_spanish}}</a>

                                                @else
                                                <a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name }}</a>
                                                @endif
                                            </h3>
                                            <div class="ratings-container">
                                                @php
                                                    $relatedRatingSum = \App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->sum('rating');
                                                    $relatedRatingCount = \App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->count();
                                                    $relatedAvarageRating = $relatedRatingCount > 0 ? round($relatedRatingSum / $relatedRatingCount, 2) : 0;
                                                    $relatedAvarageStarRating = $relatedRatingCount > 0 ? round($relatedRatingSum / $relatedRatingCount) : 0;
                                                @endphp

                                                @if($relatedRatingCount > 0)
                                                    <div class="ratings-container">
                                                        @for($star = 1; $star <= $relatedAvarageStarRating; $star++)
                                                            <i class="fas fa-star" style="color: darkorange"></i>
                                                        @endfor
                                                        @for($j = $relatedAvarageStarRating + 1; $j <= 5; $j++)
                                                            <i class="fas fa-star" style="color: lightgrey"></i>
                                                        @endfor
                                                        <a href="product-default.html" >({{ $relatedRatingCount }} @lang('public.reviews'))</a>
                                                    </div>
                                                @else
                                                    <span href="#" >@lang('public.no_review')</span>
                                                @endif
                                            </div>
                                            @if(\Illuminate\Support\Facades\Auth::check())
                                                <div class="product-price">
                                                    @if(is_null($product->product_discount_price))
                                                        <ins class="new-price">€ {{ number_format($product->product_regular_price,2) }}</ins>
                                                    @else
                                                        <ins class="new-price">€ {{ number_format($product->product_discount_price,2) }}</ins>
                                                        {{-- <del class="old-price">€ {{ number_format($product->product_regular_price,2) }}</del> --}}
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                        <div class="product-cat">
                                            <a href="shop-banner-sidebar.html">Mindestbestellmenge 20 kg</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if(isset($_GET['sort']) && !empty($_GET['sort']))
                            <span>{{ $products->appends(["sort"=>$_GET['sort']])->links('front.pagination.custom')}}</span>
                        @else
                            <span>{{ $products->links('front.pagination.custom')}}</span>
                        @endif
                    </div>
                    <!-- End of Shop Main Content -->
                </div>
                <!-- End of Shop Content -->
            </div>
        </div>
        <!-- End of Page Content -->
    </main>
    <!-- End of Main -->
@endsection
