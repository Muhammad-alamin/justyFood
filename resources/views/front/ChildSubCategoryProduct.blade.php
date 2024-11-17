@extends('front.layouts.master')
@section('content')

@section('title')
    @if (isset($category->meta_title))
        {{$category->meta_title}}
    @endif
@endsection
@section('description')
    @if (isset($category->meta_description))
        {{$category->meta_description}}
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
                    @if (app()->getLocale() == 'gr')
                        <li>{{ $category->parent_sub_categories->sub_cat_name_german }}</li>
                        <li>{{ $category->child_sub_cat_name_german }}</li>
                        @elseif (app()->getLocale() == 'it')
                            <li>{{ $category->parent_sub_categories->sub_cat_name_italian }}</li>
                            <li>{{ $category->child_sub_cat_name_italian }}</li>
                        @elseif (app()->getLocale() == 'fr')
                            <li>{{ $category->parent_sub_categories->sub_cat_name_french }}</li>
                            <li>{{ $category->child_sub_cat_name_french }}</li>
                        @elseif (app()->getLocale() == 'sp')
                            <li>{{ $category->parent_sub_categories->sub_cat_name_spanish }}</li>
                            <li>{{ $category->child_sub_cat_name_spanish }}</li>
                        @else
                            <li>{{ $category->parent_sub_categories->sub_cat_name }}</li>
                            <li>{{ $category->child_sub_cat_name }}</li>
                        @endif
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of Page Content -->
        <div class="page-content">
            <div class="container">
                 <!-- Start of Shop Banner -->
                 <div class="shop-default-banner banner d-flex align-items-center mb-5 br-xs"
                    style="background-image: url({{asset('front/assets/images/shop_page_image.webp')}}); style="width: 1240px; height: 300px;">
                    <div class="banner-content">
                        @if (app()->getLocale() == 'gr')
                            <h4 class="banner-subtitle text-white font-weight-bold">{{ $category->parent_sub_categories->sub_cat_name_german }}</h4>
                            <h3 class="banner-title text-white text-uppercase font-weight-bolder ls-normal">{{ $category->child_sub_cat_name_german }}</h3>
                        @elseif (app()->getLocale() == 'it')
                            <h4 class="banner-subtitle text-white font-weight-bold">{{ $category->parent_sub_categories->sub_cat_name_italian }}</h4>
                            <h3 class="banner-title text-white text-uppercase font-weight-bolder ls-normal">{{ $category->child_sub_cat_name_italian }}</h3>
                        @elseif (app()->getLocale() == 'fr')
                            <h4 class="banner-subtitle text-white font-weight-bold">{{ $category->parent_sub_categories->sub_cat_name_french }}</h4>
                            <h3 class="banner-title text-white text-uppercase font-weight-bolder ls-normal">{{ $category->child_sub_cat_name_french }}</h4>
                        @elseif (app()->getLocale() == 'sp')
                            <h4 class="banner-subtitle text-white font-weight-bold">{{ $category->parent_sub_categories->sub_cat_name_spanish }}</h4>
                            <h3 class="banner-title text-white text-uppercase font-weight-bolder ls-normal">{{ $category->child_sub_cat_name_spanish }}</h4>
                        @else
                            <h4 class="banner-subtitle text-white font-weight-bold">{{ $category->parent_sub_categories->sub_cat_name }}</h4>
                            <h3 class="banner-title text-white text-uppercase font-weight-bolder ls-normal">{{ $category->child_sub_cat_name }}</h4>
                        @endif
                        <a href="javascript:void(0)" class="btn btn-dark btn-rounded btn-icon-right">@lang('public.discover_now')<i class="w-icon-long-arrow-right"></i></a>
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
                                    <label>@lang('public.filter') :</label>
                                    <a href="#" class="btn btn-dark btn-link filter-clean">@lang('public.clean_all')</a>
                                </div>
                                <!-- Start of Collapsible widget -->

                                <div class="widget widget-collapsible">
                                    <h3 class="widget-title"><label>@lang('public.all_categories')</label></h3>
                                    <ul class="widget-body filter-items search-ul" style="height: 300px; overflow-y: scroll;">
                                            @php
                                                $child_sub_cat = DB::table('child_sub_categories')->where('parent_category_id',$category->parent_category_id)->get();
                                            @endphp
                                                @foreach($child_sub_cat as $childSubCategory)
                                                    <li>
                                                        @if (app()->getLocale() == 'gr')
                                                        <a href="{{ route('childSubCategory.product', encrypt($childSubCategory->id)) }}">
                                                            {{ $childSubCategory->child_sub_cat_name_german }}
                                                        </a>
                                                        @elseif (app()->getLocale() == 'it')
                                                        <a href="{{ route('childSubCategory.product', encrypt($childSubCategory->id)) }}">
                                                            {{ $childSubCategory->child_sub_cat_name_italian }}
                                                        </a>

                                                        @elseif (app()->getLocale() == 'fr')
                                                        <a href="{{ route('childSubCategory.product', encrypt($childSubCategory->id)) }}">
                                                            {{ $childSubCategory->child_sub_cat_name_french }}
                                                        </a>

                                                        @elseif (app()->getLocale() == 'sp')
                                                        <a href="{{ route('childSubCategory.product', encrypt($childSubCategory->id)) }}">
                                                            {{ $childSubCategory->child_sub_cat_name_spanish }}
                                                        </a>

                                                        @else
                                                        <a href="{{ route('childSubCategory.product', encrypt($childSubCategory->id)) }}">
                                                            {{ $childSubCategory->child_sub_cat_name }}
                                                        </a>
                                                        @endif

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
                                            <span>@lang('public.filter'): </span>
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
                                                <li style="margin-top: 10px;"><input type="checkbox" name="brandFilter[]" value="{{ $eachbrand->id }}" @if(in_array($eachbrand->id, $checked)) checked @endif">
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
                                <a href="#" class="btn btn-primary btn-outline btn-rounded left-sidebar-toggle
                                        btn-icon-left d-block d-lg-none"><i
                                        class="w-icon-category"></i><span>@lang('public.filters')</span>
                                </a>
                                <div class="toolbox-item toolbox-sort text-dark"></div>
                            </div>
                            <div class="toolbox-right" style="margin-bottom: 20px">
                                <form name="sortProducts" id="shortProducts">
                                    <div class="toolbox-item toolbox-sort select-box text-dark">
                                        <label>@lang('public.sort_by')</label>
                                        <select name="sort" id="sort" class="form-control">
                                            <option value="default" selected="selected">@lang('public.all')</option>
                                            <option value="popularity" @if(isset($_GET['sort']) && $_GET['sort'] == "popularity") selected="selected" @endif>@lang('public.sort_by_popularity')</option>
                                            <option value="latest" @if(isset($_GET['sort']) && $_GET['sort'] == "latest") selected="selected" @endif>@lang('public.sort_by_latest')</option>
                                            <option value="price_asc" @if(isset($_GET['sort']) && $_GET['sort'] == "price_asc") selected="selected" @endif>@lang('public.sort_by_price_asc')</option>
                                            <option value="price_desc" @if(isset($_GET['sort']) && $_GET['sort'] == "price_desc") selected="selected" @endif>@lang('public.sort_by_price_desc')</option>
                                        </select>
                                    </div>
                                </form>
                            </div>
                        </nav>
                        <div class="product-wrapper row cols-md-3 cols-sm-2 cols-2">
                            @foreach($products as $eachProduct)
                                <div class="compare-col compare-product">
                                    <div class="product text-center">
                                        <figure class="product-media">
                                            <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">
                                                <img class="product-image" src="{{ asset('images/products/' . $eachProduct->product_thumbnail_image) }}" alt="Product" width="300"
                                                     height="338" style="height: 300px;"/>
                                            </a>
                                            <div class="product-action-horizontal">
                                                <input type="hidden" value="{{ $eachProduct->id }}" name="pro_id">
                                                <input type="hidden" value="{{ $eachProduct->brand_id }}" name="brand_id">
                                                <input type="hidden" value="{{ $eachProduct->category_id }}" name="category_id">
                                                <input type="hidden" value="{{ $eachProduct->product_name }}" name="pro_name">
                                                <input type="hidden" value="{{ $eachProduct->product_code }}" name="pro_code">
                                                @php($attributes = \App\Model\Attributes::where('product_id', $eachProduct->id)->count())

                                                @php($countWishlist = 0 )
                                                @if(\Illuminate\Support\Facades\Auth::check())
                                                    @php($countWishlist = \App\Model\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $eachProduct->id ])->count())
                                                    <button type="button" class="updateWishlist btn-product-icon btn-sm" data-pro_id="{{ $eachProduct->id }}"><i class=" @if($countWishlist > 0) w-icon-heart-full @else w-icon-heart @endif "></i></button>
                                                @else
                                                    <a  class="btn-product-icon btn-sm w-icon-heart userLogin" title="@lang('public.add_to_wishlist')"><span></span></a>
                                                @endif

                                                @php($countComparelist = 0 )
                                                @php($countComparelist = \App\Model\Compare::where(['product_id' => $eachProduct->id, 'session_id' => \Illuminate\Support\Facades\Session::get('session_id') ])->count())
                                                <button type="button" class="btn-product-icon btn-md btn-icon-left updateCompare" data-product_id="{{ $eachProduct->id }}" title="@lang('public.add_to_compare_list')"><i class="@if($countComparelist > 0)  w-icon-check-solid @else w-icon-compare @endif"></i></button>
                                            </div>
                                        </figure>
                                        <div class="product-details">
                                            <div class="product-cat">
                                                @if (app()->getLocale() == 'gr')
                                                <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">{{ $eachProduct->category_name_german }}</a>
                                                @elseif (app()->getLocale() == 'it')
                                                <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">{{ $eachProduct->category_name_italian }}</a>

                                                @elseif (app()->getLocale() == 'fr')
                                                <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">{{ $eachProduct->category_name_french }}</a>

                                                @elseif (app()->getLocale() == 'sp')
                                                <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">{{ $eachProduct->category_name_spanish }}</a>

                                                @else
                                                <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">{{ $eachProduct->category_name }}</a>
                                                @endif
                                            </div>
                                            <h3 class="product-name">
                                                @if (app()->getLocale() == 'gr')
                                                <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">{{ $eachProduct->product_name_german }}</a>
                                                @elseif (app()->getLocale() == 'it')
                                                <a href="{{route('product.details',encrypt($eachProduct->id))}}">{{$eachProduct->product_name_italian}}</a>

                                                @elseif (app()->getLocale() == 'fr')
                                                <a href="{{route('product.details',encrypt($eachProduct->id))}}">{{$eachProduct->product_name_french}}</a>

                                                @elseif (app()->getLocale() == 'sp')
                                                <a href="{{route('product.details',encrypt($eachProduct->id))}}">{{$eachProduct->product_name_spanish}}</a>

                                                @else
                                                <a href="{{ route('product.details', encrypt($eachProduct->id)) }}">{{ $eachProduct->product_name }}</a>
                                                @endif
                                            </h3>
                                            <div class="ratings-container">
                                                @if(App\Model\Rating::where('rating_approval', '=', 'Approved')
                                                                ->where('product_id', $eachProduct->id)->sum('rating'))
                                                    <?php
                                                    $relatedRatingSum = App\Model\Rating::where('rating_approval', '=', 'Approved')
                                                        ->where('product_id', $eachProduct->id)->sum('rating');
                                                    $relatedRatingCount = App\Model\Rating::where('rating_approval', '=', 'Approved')
                                                        ->where('product_id', $eachProduct->id)->count();

                                                    if ($relatedRatingCount > 0){
                                                        $relatedAvarageRating = round($relatedRatingSum / $relatedRatingCount, 2);
                                                        $relatedAvarageStarRating = round($relatedRatingSum / $relatedRatingCount);
                                                    } else {
                                                        $relatedAvarageStarRating = 0;
                                                        $relatedAvarageRating = 0;
                                                    }
                                                    ?>

                                                    <div class="ratings-container">

                                                        @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                                                            <i class="fas fa-star" style="color: darkorange"></i>
                                                        @endfor

                                                        @for ($j = $relatedAvarageStarRating + 1; $j <= 5; $j++)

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
                                                    @if($eachProduct->product_discount_price == null)
                                                        <ins class="new-price">€ {{ number_format($eachProduct->product_regular_price,2) }}</ins>
                                                    @else
                                                        <ins class="new-price">€ {{ number_format($eachProduct->product_discount_price,2) }}</ins>
                                                        {{-- <del class="old-price">€ {{ number_format($eachProduct->product_regular_price,2) }}</del> --}}
                                                    @endif
                                                </div>
                                            @endif
                                        </div>
                                        <div class="product-cat">
                                            <a href="javascript:void(0)">Mindestbestellmenge 20 kg</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if(isset($_GET['sort']) && !empty($_GET['sort']))
                            <span>{{ $products->appends(["sort" => $_GET['sort']])->links('front.pagination.custom') }}</span>
                        @else
                            <span>{{ $products->links('front.pagination.custom') }}</span>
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
