<!-- <!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Amogusto.com</title>
    <style>
      html, body {
        height: 100%;
      }
      body {
        background-color: #fff;
        background: radial-gradient(circle at center, #fff 0%, #f8f8f8 75%, #ebebeb 100%);
        color: #222;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif;
        font-size: 1rem;
        line-height: 1.5;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
      }
      main {
        padding: 1rem;
        text-align: center;
      }
      h1 {
        font-size: 2.5rem;
        line-height: 1.1;
        margin: 0;
      }
      @media screen and (max-width: 480px) {
        h1 {
          font-size: 1.5rem;
        }
      }
      h1::after {
        content: "";
        background-color: #ffe800;
        background: repeating-linear-gradient(45deg, #ffe800, #ffe800 0.5rem, #222 0.5rem, #222 1.0rem);
        display: block;
        height: 0.5rem;
        margin-top: 1rem;
      }
      img {
        max-width: 100%;
        height: auto;
      }
      p {
        margin: 1rem 0 0 0;
      }
    </style>
  </head>
  <body>
    <main>
      <h1>Amogusto.com</h1>
      <p>Unsere Website befindet sich im Aufbau.</p>
    </main>
  </body>
</html> -->


@extends('front.homeLayouts.master')
@section('content')

<style>
    /* Adjust product image size for smaller screens */
    @media (max-width: 767px) {
    .product-image {
        max-height: 140px;
        width: auto; /* Optional: Ensure images scale proportionally */
    }
}

</style>

<style>

/* Styles for smaller screens */
    @media (max-width: 768px) { /* Adjust the max-width to match your mobile breakpoint */
        .banner-title {
            font-size: 2rem !important; /* Adjust this size for mobile */
        }
    }

    .category-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    height: 100%;  /* Ensures all cards are of equal height */
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 10px;
    transition: transform 0.3s ease;
}

.category-card img {
    max-height: 150px;
    object-fit: cover;
    border-radius: 10px;
}

.category-card h4 {
    font-size: 16px;
    font-weight: 600;
    margin-top: 10px;
    text-align: center;
    min-height: 40px;  /* Minimum height to make text more consistent */
}

</style>


    <!-- Start of Main-->
    <br>
    <main class="main">
        <div class="container pb-2">
            <div class="intro-section">
                <div class="swiper-container swiper-theme nav-inner pg-inner animation-slider pg-xxl-hide pg-show nav-xxl-show nav-hide" data-swiper-options="{
                    'slidesPerView': 1,
                    'autoplay': {
                        'delay': 4000,
                        'disableOnInteraction': false
                    }
                }">
                    <div class="swiper-wrapper">
                        @foreach($sliders as $slider)
                            <div class="swiper-slide banner banner-fixed intro-slide" style="background-image: url('{{ $slider->slider_image }}'); background-color: #f1f0f0;">
                                <div class="container">
                                    <figure class="slide-image floating-item slide-animate" data-animation-options="{
                                        'name': 'fadeInDownShorter', 'duration': '1s'
                                    }" data-options="{'relativeInput':true,'clipRelativeInput':true,'invertX':true,'invertY':true}" data-child-depth="0.2">
                                        {{-- <img src="" alt="Slider Image" width="729" height="570" class="layer" data-depth="0.2"> --}}
                                    </figure>
                                    <div class="banner-content text-center y-50 mx-auto">
                                        <h5 class="banner-title font-weight-bolder text-dark mb-0 ls-25 slide-animate fadeInUpShorter show-content" data-animation-options="{
                                            'name': 'fadeInUpShorter',
                                            'duration': '1s',
                                            'delay': '.4s'
                                        }" style="animation-duration: 1s; animation-delay: 0.4s; color: red !important;">
                                            @lang('public.wholesale_coffee')
                                        </h5>
                                        <a href="{{route('front.shop')}}" class="btn btn-dark btn-outline btn-rounded btn-icon-right slide-animate" data-animation-options="{
                                            'name': 'fadeInUpShorter', 'duration': '1s'
                                        }" style="border-color: yellow; margin-top: 40px;">
                                            <span style="color: green;">
                                                @lang('public.save_now')
                                            </span>
                                            <i class="w-icon-long-arrow-right"></i>
                                        </a>
                                        <p style="margin-top: 35px !important; margin-bottom: 5px; color: green; font-size: 16px !important;" class="ls-25 slide-animate mb-1" data-animation-options="{
                                            'name': 'fadeInUpShorter', 'duration': '1s'
                                        }">
                                            @lang('public.best_varieties')
                                        </p>

                                        <p style="margin-bottom: 5px; color: green; font-size: 16px !important;" class="ls-25 slide-animate mb-1" data-animation-options="{
                                                                                    'name': 'fadeInUpShorter', 'duration': '1s'
                                                                                }">
                                            @lang('public.fast_delivery_buyer_protection')
                                        </p>

                                        <p style="margin-bottom: 5px; color: green; font-size: 16px !important;" class="ls-25 slide-animate mb-1" data-animation-options="{
                                                                                    'name': 'fadeInUpShorter', 'duration': '1s'
                                                                                }">
                                            @lang('public.personal_contact')
                                        </p>

                                    </div>
                                    <!-- End of .banner-content -->
                                </div>
                                <!-- End of .container -->
                            </div>
                        @endforeach
                        <!-- End of dynamic slides -->
                    </div>
                    <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets"></div>
                    <button class="swiper-button-next" tabindex="0" aria-label="Next slide" aria-controls="swiper-wrapper" aria-disabled="false"></button>
                    <button class="swiper-button-prev" tabindex="0" aria-label="Previous slide" aria-controls="swiper-wrapper" aria-disabled="false"></button>
                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
                </div>
            </div>
            <!-- End of Intro Wrapper -->

            <style>
                .swiper-container {
                width: 100%;
                height: auto; /* Adjust height as per your design */
            }

            .swiper-slide {
                width: auto; /* Ensure each slide takes the width it needs */
            }

            </style>

            <div class="swiper-container swiper-theme icon-box-wrapper appear-animate br-sm mt-6 mb-10"
                 data-swiper-options="{
                    'loop': true,
                    'autoplay': {
                        'delay': 4000,
                        'disableOnInteraction': false
                    },
                    'slidesPerView': 1,
                    'breakpoints': {
                        '576': {
                            'slidesPerView': 2
                        },
                        '768': {
                            'slidesPerView': 3
                        },
                        '992': {
                            'slidesPerView': 3
                        }
                    }
                }">
                <div class="swiper-wrapper row cols-md-4 cols-sm-3 cols-1">
                    <!--<div class="swiper-slide icon-box icon-box-side text-dark">-->
                    <!--    <span class="icon-box-icon icon-shipping">-->
                    <!--        <i class="w-icon-truck"></i>-->
                    <!--    </span>-->
                    <!--    <div class="icon-box-content">-->
                    <!--        <h4 class="icon-box-title">@lang('public.free_shipping')</h4>-->
                    <!--        <p class="text-default">@lang('public.orders_over_99')</p>-->
                    <!--    </div>-->
                    <!--</div>-->
                    <div class="swiper-slide icon-box icon-box-side text-dark">
                        <span class="icon-box-icon icon-payment">
                            <i class="w-icon-bag"></i>
                        </span>
                        <div class="icon-box-content">
                            <!--<h4 class="icon-box-title">@lang('public.secure_payment')</h4>-->
                            <!--<p class="text-default">@lang('public.ensure_secure_payment')</p>-->
                            <h4 class="icon-box-title">@lang('public.secure_payment_home')</h4>
                            <p class="text-default">@lang('public.buyer_protection')</p>
                        </div>
                    </div>
                    <div class="swiper-slide icon-box icon-box-side text-dark icon-box-money">
                        <span class="icon-box-icon icon-money">
                            <i class=" w-icon-wallet2"></i>
                        </span>
                        <div class="icon-box-content">
                            <h4 class="icon-box-title">@lang('public.money_back')</h4>
                            <p class="text-default">@lang('public.money_back_30_days')</p>
                        </div>
                    </div>
                    <div class="swiper-slide icon-box icon-box-side text-dark icon-box-chat">
                        <span class="icon-box-icon icon-chat">
                            <i class="w-icon-chat"></i>
                        </span>
                        <div class="icon-box-content">
                            <h4 class="icon-box-title">@lang('public.customer_support')</h4>
                            <p class="text-default">@lang('public.call_or_email')</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(isset($professional_categories))
            <div class="container">
                <div class="row justify-content-center">
                    <h2 class="title title-center text-capitalize pt-7 mb-7">@lang('public.professional_category')</h2>
                    @foreach($professional_categories as $professional_category)
                        <div class="col-6 col-md-4 col-lg-2-4 mb-4">  <!-- Custom col-lg-2-4 for 5 columns -->
                            <div class="category-card text-center">
                                <a href="{{ route('front.professional_category', encrypt($professional_category->id)) }}">
                                    <img src="{{ asset($professional_category->category_image) }}" alt="Category" class="img-fluid mb-2" style="border-radius: 10px;">
                                    <h4 class="category-name">
                                        @if (app()->getLocale() == 'gr')
                                            {{ $professional_category->professional_category_name_german }}
                                        @elseif (app()->getLocale() == 'it')
                                            {{ $professional_category->professional_category_name_italian }}
                                        @elseif (app()->getLocale() == 'fr')
                                            {{ $professional_category->professional_category_name_french }}
                                        @elseif (app()->getLocale() == 'es')
                                            {{ $professional_category->professional_category_name_spanish }}
                                        @else
                                            {{ $professional_category->professional_category_name }}
                                        @endif
                                    </h4>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <br>
            @endif

            <style>
                /* Custom class to achieve 5 columns */
                @media (min-width: 1200px) {
                    .col-lg-2-4 {
                        flex: 0 0 19.2%; /* Adjust width for 5 columns */
                        max-width: 19.2%;
                    }
                }

            </style>

            <div class="swiper-container swiper-theme category-banner-3cols pt-2 pb-10"
                 data-swiper-options="{
                 'loop': true,
                    'autoplay': {
                        'delay': 4000,
                        'disableOnInteraction': false
                    },
                    'spaceBetween': 20,
                    'slidesPerView': 1,
                    'breakpoints': {
                        '576': {
                            'slidesPerView': 2
                        },
                        '992': {
                            'slidesPerView': 3
                        }
                    }
                }">
                <div class="swiper-wrapper row cols-lg-3 cols-sm-2 cols-1">
                    @foreach($marketing_banners as $marketing_banner)
                    <div class="swiper-slide banner banner-fixed category-banner br-sm">
                        <a href="{{route('front.shop')}}">

                        <figure>
                            <img src="{{asset($marketing_banner->banner_image)}}" style="width: 447px; height: 230px" alt="Category Banner" width="447"
                                 height="230" style="background-color: #333" />
                            <div class="slide-animate" data-animation-options="{
                                        'name': 'flipInY', 'duration': '1s'
                                    }">
                            </div>
                        </figure>
                        </a>
                    </div>
                @endforeach
                    <!-- End of Category Banner -->
                </div>
                <div class="swiper-pagination"></div>
            </div>

             <div class="top-categories-wrapper appear-animate fadeIn appear-animation-visible" style="animation-duration: 1.2s;">
                <h2 class="title title-center text-capitalize pt-7 mb-7">@lang('public.top_categories')</h2>
                <div class="pl-2 pr-2">
                    <div class="swiper-container swiper-theme shadow-swiper swiper-container-initialized swiper-container-horizontal swiper-container-pointer-events" data-swiper-options="{
                        'spaceBetween': 40,
                        'breakpoints': {
                            '0': {
                                'slidesPerView': 2
                            },
                            '576': {
                                'slidesPerView': 3
                            },
                            '768': {
                                'slidesPerView': 4
                            },
                            '992': {
                                'slidesPerView': 5
                            },
                            '1200': {
                                'slidesPerView': 5
                            }
                            }
                        }">
                        <div class="swiper-wrapper " id="swiper-wrapper-116a4910553bd87e6" aria-live="polite" style="transform: translate3d(0px, 0px, 0px); transition-duration: 0ms;">

                            @foreach ($child_sub_cat as $eachChildSubcat)
                                <div class="swiper-slide category category-ellipse swiper-slide-active" role="group" aria-label="1 / 8" style="width: 125.375px; margin-right: 40px;">
                                    <figure class="category-media">
                                        <a href="{{ route('childSubCategory.product', encrypt($eachChildSubcat->id)) }}">
                                            <img src="{{ asset($eachChildSubcat->child_sub_cat_image) }}" alt="Categroy" width="190" height="190" style="background-color: #C1C6CC;">
                                        </a>
                                    </figure>
                                    <div class="category-content">
                                        <h6 class="category-name">
                                                @if (app()->getLocale() == 'gr')
                                                    <a href="{{ route('childSubCategory.product', encrypt($eachChildSubcat->id)) }}">{{$eachChildSubcat->child_sub_cat_name_german}}</a>
                                                @elseif (app()->getLocale() == 'it')
                                                    <a href="{{ route('childSubCategory.product', encrypt($eachChildSubcat->id)) }}">{{ $eachChildSubcat->child_sub_cat_name_italian }}</a>

                                                @elseif (app()->getLocale() == 'fr')
                                                    <a href="{{ route('childSubCategory.product', encrypt($eachChildSubcat->id)) }}">{{ $eachChildSubcat->child_sub_cat_name_french }}</a>

                                                @elseif (app()->getLocale() == 'sp')
                                                    <a href="{{ route('childSubCategory.product', encrypt($eachChildSubcat->id)) }}">{{ $eachChildSubcat->child_sub_cat_name_spanish }}</a>

                                                @else
                                                    <a href="{{ route('childSubCategory.product', encrypt($eachChildSubcat->id)) }}">{{ $eachChildSubcat->child_sub_cat_name }}</a>
                                                @endif
                                        </h4>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination swiper-pagination-clickable swiper-pagination-bullets" style="display: none;"><span class="swiper-pagination-bullet swiper-pagination-bullet-active" tabindex="0" role="button" aria-label="Go to slide 1"></span></div>
                    <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                </div>
            </div>

            <!-- End of Swiper Container -->

            <!-- End of Tab Content -->
            <section class="white-section appear-animate">
                <div class="container mb-2">
                    <div class="title-link-wrapper mb-2">
                        <h2 class="title">@lang('public.featured_products')</h2>
                        <a href="{{ route('front.shop') }}">@lang('public.more_products')<i class="w-icon-long-arrow-right"></i></a>
                    </div>

                    <div class="tab-content product-wrapper appear-animate">
                        <div class="tab-pane active pt-4" id="tab1-1">
                            <div class="row cols-xl-5 cols-md-4 cols-sm-3 cols-2">
                            @foreach($featured_products as $product)
                                <div class="compare-col compare-product">
                                    <div class="product text-center">
                                        <figure class="product-media">
                                            <a href="{{ route('product.details', encrypt($product->id)) }}">
                                                <img class="product-image" src="{{ asset('images/products/' . $product->product_thumbnail_image) }}" alt="Product"
                                                    width="300" height="338" style="height: 300px;" />
                                            </a>
                                            <div class="product-action-horizontal">
                                                <input type="hidden" value="{{ $product->id }}" name="pro_id">
                                                <input type="hidden" value="{{ $product->brand_id }}" name="brand_id">
                                                <input type="hidden" value="{{ $product->category_id }}" name="category_id">
                                                <input type="hidden" value="{{ $product->product_name }}" name="pro_name">
                                                <input type="hidden" value="{{ $product->product_code }}" name="pro_code">
                                                <input type="hidden" id="price" value="{{ number_format($product->product_regular_price,2) }}" name="pro_price">
                                                @php
                                                    $countWishlist = $product->wishlists->count();
                                                @endphp
                                                @if(auth()->check())
                                                    <button type="button" class="updateWishlist btn-product-icon btn-sm" data-pro_id="{{ $product->id }}">
                                                        <i class=" @if($countWishlist > 0) w-icon-heart-full @else w-icon-heart @endif"></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="userLogin btn-product-icon btn-sm">
                                                        <i class="w-icon-heart"></i>
                                                    </button>
                                                @endif
                                                @php
                                                    $countComparelist = $product->comparisons->count();
                                                @endphp
                                                <button type="button" class="btn-product-icon btn-md btn-icon-left updateCompare" data-product_id="{{ $product->id }}">
                                                    <i class="@if($countComparelist > 0) w-icon-check-solid @else w-icon-compare @endif"></i>
                                                </button>
                                            </div>
                                            <div class="product-label-group">
                                                @if($product->product_discount_percent > 0)
                                                    <label class="product-label label-discount">{{ $product->product_discount_percent }}% @lang('public.discount_off')</label>
                                                @elseif($product->product_discount_amount > 0)
                                                    <label class="product-label label-discount" style="background-color: blueviolet">{{ $product->product_discount_amount }} Taka Off</label>
                                                @endif
                                                @if($product->attributes->count() > 0)
                                                    <!-- Additional label logic if needed -->
                                                @elseif($product->product_quantity < 1)
                                                    <label class="product-label label-discount" style="color: white; background-color: red">Stock Out</label>
                                                @endif
                                            </div>
                                        </figure>
                                        <div class="product-details">
                                            @if (app()->getLocale() == 'gr')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_german }}</a></h4>
                                            @elseif (app()->getLocale() == 'it')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_italian }}</a></h4>
                                            @elseif (app()->getLocale() == 'fr')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_french }}</a></h4>
                                            @elseif (app()->getLocale() == 'sp')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_spanish }}</a></h4>
                                            @else
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name }}</a></h4>
                                            @endif
                                            <div class="ratings-container">
                                                @if($product->ratings->where('rating_approval', 'Approved')->count() > 0)
                                                    @php
                                                        $relatedRatingSum = $product->ratings->where('rating_approval', 'Approved')->sum('rating');
                                                        $relatedRatingCount = $product->ratings->where('rating_approval', 'Approved')->count();
                                                        $relatedAvarageRating = round($relatedRatingSum / $relatedRatingCount, 2);
                                                        $relatedAvarageStarRating = round($relatedRatingSum / $relatedRatingCount);
                                                    @endphp
                                                    <div class="ratings-container">
                                                        @for($star = 1; $star <= $relatedAvarageStarRating; $star++)
                                                            <i class="fas fa-star" style="color: darkorange"></i>
                                                        @endfor
                                                        @for($j = $relatedAvarageStarRating + 1; $j <= 5; $j++)
                                                            <i class="fas fa-star" style="color: lightgrey"></i>
                                                        @endfor
                                                        <a href="{{ route('product.details', encrypt($product->id)) }}" >({{ $relatedRatingCount }} reviews)</a>
                                                    </div>
                                                @else
                                                    <span>@lang('public.no_review')</span>
                                                @endif
                                            </div>
                                            <div class="product-price">
                                                @if($product->product_discount_price == null)
                                                    <ins class="new-price">€ {{ number_format($product->product_regular_price,2) }}</ins>
                                                @else
                                                    <ins class="new-price">€ {{ number_format($product->product_discount_price,2) }}</ins>
                                                    {{-- <del class="old-price">€ {{ number_format($product->product_regular_price,2) }}</del> --}}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="product-cat">
                                            <a href="shop-banner-sidebar.html">Mindestbestellmenge 20 kg</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            </div>
                        </div>
                    </div>
                    <!-- End of Tab Content -->
                </div>
                <!-- End of Container -->
            </section>
            <!-- End of Grey Section -->

            <section class="white-section appear-animate">
                <div class="container mb-2">
                    <div class="title-link-wrapper mb-2">
                        <h2 class="title">@lang('public.best_selling')</h2>
                        <a href="{{ route('front.shop') }}">@lang('public.more_products')<i class="w-icon-long-arrow-right"></i></a>
                    </div>

                    <div class="tab-content product-wrapper appear-animate">
                        <div class="tab-pane active pt-4" id="tab1-1">
                            <div class="row cols-xl-5 cols-md-4 cols-sm-3 cols-2">
                                @foreach($best_selling_products as $product)
                                    <div class="compare-col compare-product">
                                        <div class="product text-center">
                                            <figure class="product-media">
                                                <a href="{{route('product.details',encrypt($product->id))}}">
                                                    <img class="product-image" src="{{asset('images/products/'.$product->product_thumbnail_image)}}" alt="Product"
                                                         width="300" height="338" style="height: 300px;"/>
                                                </a>
                                                <div class="product-action-horizontal">
                                                    <input type="hidden" value="{{$product->id}}" name="pro_id">
                                                    <input type="hidden" value="{{$product->brand_id}}" name="brand_id">
                                                    <input type="hidden" value="{{$product->category_id}}" name="category_id">
                                                    <input type="hidden" value="{{$product->product_name}}" name="pro_name">
                                                    <input type="hidden" value="{{$product->product_code}}" name="pro_code">
                                                    <input type="hidden" id="price" value="{{$product->product_regular_price}}" name="pro_price">
                                                    <?php $attributes = \App\Model\Attributes::where('product_id',$product->id)->count(); ?>
                                                    @php($countWishlist = 0 )
                                                    @if(\Illuminate\Support\Facades\Auth::check())
                                                        @php($countWishlist = \App\Model\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id ])->count())
                                                        <button type="button" class="updateWishlist btn-product-icon btn-sm" data-pro_id="{{$product->id}}"> <i class=" @if($countWishlist > 0) w-icon-heart-full @else w-icon-heart @endif ">
                                                            </i>
                                                        </button>
                                                    @else
                                                        <button type="button" class="userLogin btn-product-icon btn-sm"> <i class="w-icon-heart"></i></button>
                                                    @endif

                                                    @php($countComparelist = 0 )
                                                    @php($countComparelist = \App\Model\Compare::where(['product_id' => $product->id, 'session_id' => \Illuminate\Support\Facades\Session::get('session_id') ])->count())
                                                    <button type="button" class="btn-product-icon btn-md btn-icon-left updateCompare" data-product_id="{{$product->id}}"><i class="@if($countComparelist > 0)  w-icon-check-solid @else w-icon-compare @endif"></i></button>
                                                </div>
                                                <div class="product-label-group">
                                                    @if($product->product_discount_percent > 0)
                                                        <label class="product-label label-discount">{{$product->product_discount_percent}}% @lang('public.discount_off')</label>
                                                    @elseif($product->product_discount_amount > 0)
                                                        <label class="product-label label-discount"style="background-color: blueviolet">{{$product->product_discount_amount}} Taka Off</label>
                                                    @endif
                                                    <?php $attr_products = \App\Model\Attributes::where('product_id',$product->id)->count(); ?>

                                                    @if($attr_products > 0)

                                                    @elseif($product->product_quantity < 1)

                                                        <label class="product-label label-discount" style="color: white; background-color: red">Stock Out</label>
                                                    @endif
                                                </div>
                                            </figure>
                                            <div class="product-details">
                                                @if (app()->getLocale() == 'gr')
                                                <h4 class="product-name"><a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name_german}}</a></h4>
                                                @elseif (app()->getLocale() == 'it')
                                                <h4 class="product-name"><a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name_italian}}</a></h4>

                                                @elseif (app()->getLocale() == 'fr')
                                                <h4 class="product-name"><a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name_french}}</a></h4>

                                                @elseif (app()->getLocale() == 'sp')
                                                <h4 class="product-name"><a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name_spanish}}</a></h4>

                                                @else
                                                <h4 class="product-name"><a href="{{route('product.details',encrypt($product->id))}}">{{$product->product_name}}</a></h4>
                                                @endif                                             <div class="ratings-container">
                                                    @if(App\Model\Rating::where('rating_approval','=', 'Approved')
                                                                    ->where('product_id',$product->id)->sum('rating'))
                                                        <?php
                                                        $relatedRatingSum = App\Model\Rating::where('rating_approval','=', 'Approved')
                                                            ->where('product_id',$product->id)->sum('rating');
                                                        $relatedRatingCount = App\Model\Rating::where('rating_approval','=', 'Approved')
                                                            ->where('product_id',$product->id)->count();

                                                        if ($relatedRatingCount>0){
                                                            $relatedAvarageRating = round($relatedRatingSum/$relatedRatingCount,2);
                                                            $relatedAvarageStarRating = round($relatedRatingSum/$relatedRatingCount);
                                                        }else{
                                                            $relatedAvarageStarRating = 0;
                                                            $relatedAvarageRating = 0;
                                                        }
                                                        ?>

                                                        <div class="ratings-container">

                                                            @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                                                                <i class="fas fa-star" style="color: darkorange"></i>
                                                            @endfor

                                                            @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                                                <i class="fas fa-star" style="color: lightgrey"></i>
                                                            @endfor

                                                            <a href="{{route('product.details',encrypt($product->id))}}" >({{$relatedRatingCount}} reviews)</a>
                                                        </div>
                                                    @else
                                                        <span href="{{route('product.details',encrypt($product->id))}}" >@lang('public.no_review')</span>
                                                    @endif
                                                </div>
                                                @if(\Illuminate\Support\Facades\Auth::check())
                                                <div class="product-price">
                                                    @if($product->product_discount_price == null)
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
                        </div>
                    </div>
                    <!-- End of Tab Content -->
                </div>
                <!-- End of Container -->
            </section>
            <!-- End of Grey Section -->

            <section class="white-section appear-animate">
                <div class="container mb-2">
                    <div class="title-link-wrapper mb-2">
                        <h2 class="title">@lang('public.popular_products')</h2>
                        <a href="{{route('front.shop')}}">@lang('public.more_products')<i class="w-icon-long-arrow-right"></i></a>
                    </div>
                    <div class="tab-content product-wrapper appear-animate">
                        <div class="tab-pane active pt-4" id="tab1-1">
                            <div class="row cols-xl-5 cols-md-4 cols-sm-3 cols-2">
                                @foreach($popular_products as $product)
                                <div class="compare-col compare-product">
                                    <div class="product text-center">
                                        <figure class="product-media">
                                            <a href="{{ route('product.details', encrypt($product->id)) }}">
                                                <img class="product-image" src="{{ asset('images/products/' . $product->product_thumbnail_image) }}" alt="Product" width="300" height="338" style="height: 300px;" />
                                            </a>
                                            <div class="product-action-horizontal">
                                                <input type="hidden" value="{{ $product->id }}" name="pro_id">
                                                <input type="hidden" value="{{ $product->brand_id }}" name="brand_id">
                                                <input type="hidden" value="{{ $product->category_id }}" name="category_id">
                                                <input type="hidden" value="{{ $product->product_name }}" name="pro_name">
                                                <input type="hidden" value="{{ $product->product_code }}" name="pro_code">
                                                <input type="hidden" id="price" value="{{ number_format($product->product_regular_price,2) }}" name="pro_price">
                                                <?php $attributes = \App\Model\Attributes::where('product_id', $product->id)->count(); ?>

                                                @php($countWishlist = 0)
                                                @if(\Illuminate\Support\Facades\Auth::check())
                                                    @php($countWishlist = \App\Model\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id])->count())
                                                    <button type="button" class="updateWishlist btn-product-icon btn-sm" data-pro_id="{{ $product->id }}">
                                                        <i class=" @if($countWishlist > 0) w-icon-heart-full @else w-icon-heart @endif "></i>
                                                    </button>
                                                @else
                                                    <button type="button" class="userLogin btn-product-icon btn-sm"><i class="w-icon-heart"></i></button>
                                                @endif

                                                @php($countComparelist = 0)
                                                @php($countComparelist = \App\Model\Compare::where(['product_id' => $product->id, 'session_id' => \Illuminate\Support\Facades\Session::get('session_id')])->count())
                                                <button type="button" class="btn-product-icon btn-md btn-icon-left updateCompare" data-product_id="{{ $product->id }}">
                                                    <i class="@if($countComparelist > 0) w-icon-check-solid @else w-icon-compare @endif"></i>
                                                </button>
                                            </div>
                                            <div class="product-label-group">
                                                @if($product->product_discount_percent > 0)
                                                    <label class="product-label label-discount">{{ $product->product_discount_percent }}% @lang('public.discount_off')</label>
                                                @elseif($product->product_discount_amount > 0)
                                                    <label class="product-label label-discount" style="background-color: blueviolet">{{ $product->product_discount_amount }} Taka Off</label>
                                                @endif
                                                <?php $attr_products = \App\Model\Attributes::where('product_id', $product->id)->count(); ?>
                                                @if($attr_products > 0)
                                                @elseif($product->product_quantity < 1)
                                                    <label class="product-label label-discount" style="color: white; background-color: red">Stock Out</label>
                                                @endif
                                            </div>
                                        </figure>
                                        <div class="product-details">
                                            @if (app()->getLocale() == 'gr')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_german }}</a></h4>
                                            @elseif (app()->getLocale() == 'it')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_italian }}</a></h4>
                                            @elseif (app()->getLocale() == 'fr')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_french }}</a></h4>
                                            @elseif (app()->getLocale() == 'sp')
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_spanish }}</a></h4>
                                            @else
                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name }}</a></h4>
                                            @endif
                                            <div class="ratings-container">
                                                @if(App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->sum('rating'))
                                                    <?php
                                                    $relatedRatingSum = App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->sum('rating');
                                                    $relatedRatingCount = App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->count();
                                                    if ($relatedRatingCount > 0) {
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
                                                        <a href="{{ route('product.details', encrypt($product->id)) }}" >({{ $relatedRatingCount }} reviews)</a>
                                                    </div>
                                                @else
                                                    <span href="{{ route('product.details', encrypt($product->id)) }}" >@lang('public.no_review')</span>
                                                @endif
                                            </div>
                                            @if(\Illuminate\Support\Facades\Auth::check())
                                                <div class="product-price">
                                                    @if($product->product_discount_price == null)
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
                        </div>
                    </div>
                    <!-- End of Tab Content -->
                </div>
                <!-- End of Container -->
            </section>
            <!-- End of Grey Section -->

        </div>

        <div class="container">
            <h2 class="title justify-content-center ls-normal mb-4 mt-10 pt-1 appear-animate">@lang('public.popular_departments')
            </h2>
            <div class="tab tab-nav-boxed tab-nav-outline appear-animate">
                <ul class="nav nav-tabs justify-content-center" role="tablist">
                    <?php
                    $cat_loop_count = 1;
                    ?>
                    @foreach($home_categories as $eachCat)
                        <?php
                        $li_class = "";
                        if($cat_loop_count == 1){
                            $li_class = "active";
                            $cat_loop_count++;
                        }
                        ?>
                        <li class="nav-item mr-2 mb-2">
                             @if (app()->getLocale() == 'gr')
                            <a class="nav-link {{$li_class}} br-sm font-size-md ls-normal" href="#cat{{$eachCat->id}}">{{$eachCat->category_name_german}}</a>
                             @elseif (app()->getLocale() == 'it')
                             <a class="nav-link {{$li_class}} br-sm font-size-md ls-normal" href="#cat{{$eachCat->id}}">{{$eachCat->category_name_italian}}</a>
                              @elseif (app()->getLocale() == 'fr')
                              <a class="nav-link {{$li_class}} br-sm font-size-md ls-normal" href="#cat{{$eachCat->id}}">{{$eachCat->category_name_french}}</a>
                               @elseif (app()->getLocale() == 'sp')
                               <a class="nav-link {{$li_class}} br-sm font-size-md ls-normal" href="#cat{{$eachCat->id}}">{{$eachCat->category_name_spanish}}</a>
                               @else
                                <a class="nav-link {{$li_class}} br-sm font-size-md ls-normal" href="#cat{{$eachCat->id}}">{{$eachCat->category_name}}</a>
                               @endif
                        </li>
                    @endforeach
                </ul>
            </div>
            <!-- End of Tab -->
            <div class="tab-content product-wrapper appear-animate">
                <?php
                $loop_count = 1;
                ?>
                @foreach($home_categories as $eachCat)
                    <?php
                    $cat_class = "";
                    if($loop_count == 1){
                        $cat_class = "active";
                        $loop_count++;
                    }
                    ?>
                    <div class="tab-pane {{$cat_class}} pt-4" id="cat{{$eachCat->id}}">
                        @if(isset($home_categories_products[$eachCat->id][0]))
                            <div class="row cols-xl-5 cols-md-4 cols-sm-3 cols-2 ">
                                @foreach($home_categories_products[$eachCat->id] as $product)
                                    <div class="compare-col compare-product">
                                        <div class="product text-center">
                                            <figure class="product-media">
                                                <a href="{{route('product.details',encrypt($product->id))}}">
                                                    <img class="product-image" src="{{asset('images/products/'.$product->product_thumbnail_image)}}" alt="Product"
                                                         width="300" height="338" style="height: 300px;" />
                                                </a>
                                                <div class="product-action-horizontal">
                                                    <input type="hidden" value="{{ $product->id }}" name="pro_id">
                                                    <input type="hidden" value="{{ $product->brand_id }}" name="brand_id">
                                                    <input type="hidden" value="{{ $product->category_id }}" name="category_id">
                                                    <input type="hidden" value="{{ $product->product_name }}" name="pro_name">
                                                    <input type="hidden" value="{{ $product->product_code }}" name="pro_code">
                                                    <input type="hidden" id="price" value="{{ number_format($product->product_regular_price,2) }}" name="pro_price">
                                                    <?php $attributes = \App\Model\Attributes::where('product_id', $product->id)->count(); ?>

                                                    @php($countWishlist = 0)
                                                    @if(\Illuminate\Support\Facades\Auth::check())
                                                        @php($countWishlist = \App\Model\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id])->count())
                                                        <button type="button" class="updateWishlist btn-product-icon btn-sm" data-pro_id="{{ $product->id }}">
                                                            <i class=" @if($countWishlist > 0) w-icon-heart-full @else w-icon-heart @endif "></i>
                                                        </button>
                                                    @else
                                                        <button type="button" class="userLogin btn-product-icon btn-sm"><i class="w-icon-heart"></i></button>
                                                    @endif

                                                    @php($countComparelist = 0)
                                                    @php($countComparelist = \App\Model\Compare::where(['product_id' => $product->id, 'session_id' => \Illuminate\Support\Facades\Session::get('session_id')])->count())
                                                    <button type="button" class="btn-product-icon btn-md btn-icon-left updateCompare" data-product_id="{{ $product->id }}">
                                                        <i class="@if($countComparelist > 0) w-icon-check-solid @else w-icon-compare @endif"></i>
                                                    </button>
                                                </div>
                                                <div class="product-label-group">
                                                    @if($product->product_discount_percent > 0)
                                                        <label class="product-label label-discount">{{ $product->product_discount_percent }}% @lang('public.discount_off')</label>
                                                    @elseif($product->product_discount_amount > 0)
                                                        <label class="product-label label-discount" style="background-color: blueviolet">{{ $product->product_discount_amount }} Taka Off</label>
                                                    @endif
                                                    <?php $attr_products = \App\Model\Attributes::where('product_id', $product->id)->count(); ?>
                                                    @if($attr_products > 0)
                                                    @elseif($product->product_quantity < 1)
                                                        <label class="product-label label-discount" style="color: white; background-color: red">Stock Out</label>
                                                    @endif
                                                </div>
                                            </figure>
                                            <div class="product-details">
                                                @if (app()->getLocale() == 'gr')
                                                    <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_german }}</a></h4>
                                                @elseif (app()->getLocale() == 'it')
                                                    <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_italian }}</a></h4>
                                                @elseif (app()->getLocale() == 'fr')
                                                    <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_french }}</a></h4>
                                                @elseif (app()->getLocale() == 'sp')
                                                    <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name_spanish }}</a></h4>
                                                @else
                                                    <h4 class="product-name"><a href="{{ route('product.details', encrypt($product->id)) }}">{{ $product->product_name }}</a></h4>
                                                @endif
                                                <div class="ratings-container">
                                                    @if(App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->sum('rating'))
                                                        <?php
                                                        $relatedRatingSum = App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->sum('rating');
                                                        $relatedRatingCount = App\Model\Rating::where('rating_approval', 'Approved')->where('product_id', $product->id)->count();
                                                        if ($relatedRatingCount > 0) {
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
                                                            <a href="{{ route('product.details', encrypt($product->id)) }}" >({{ $relatedRatingCount }} reviews)</a>
                                                        </div>
                                                    @else
                                                        <span href="{{ route('product.details', encrypt($product->id)) }}" >@lang('public.no_review')</span>
                                                    @endif
                                                </div>
                                                @if(\Illuminate\Support\Facades\Auth::check())
                                                    <div class="product-price">
                                                        @if($product->product_discount_price == null)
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
                        @else
                            <div class="text-center font-size-lg">
                                <p style="color: red"> No Product Found</p>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            <!-- End of Tab Content -->
        </div>
        <!--End of Catainer -->

        <br>
            <div class="title-link-wrapper appear-animate mb-4 fadeIn appear-animation-visible" style="animation-duration: 1.2s;">
                    <h2 class="title title-link title-blog">@lang('public.success_stories')</h2>
                </div>

                <div class="swiper-container customContainer swiper-theme post-wrapper appear-animate mb-3"
                    data-swiper-options="{
                        'slidesPerView': 4,
                        'spaceBetween': 20,
                        'breakpoints': {
                            '320': {
                                'slidesPerView': 1,
                                'spaceBetween': 10
                            },
                            '576': {
                                'slidesPerView': 2,
                                'spaceBetween': 15
                            },
                            '768': {
                                'slidesPerView': 3,
                                'spaceBetween': 20
                            },
                            '992': {
                                'slidesPerView': 3,
                                'spaceBetween': 20
                            }
                        }
                    }" style="animation-duration: 1.2s;">

                    <div class="swiper-wrapper">
                        <div class="swiper-slide customswiper-slide post text-center overlay-zoom">
                            <figure class="post-media br-sm">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('front/assets/images/reference/1.jpg') }}" alt="Post" class="swiper-img">
                                </a>
                            </figure>
                        </div>
                        <div class="swiper-slide customswiper-slide post text-center overlay-zoom">
                            <figure class="post-media br-sm">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('front/assets/images/reference/2.jpg') }}" alt="Post" class="swiper-img">
                                </a>
                            </figure>
                        </div>
                        <div class="swiper-slide customswiper-slide post text-center overlay-zoom">
                            <figure class="post-media br-sm">
                                <a href="javascript:void(0)">
                                    <img src="{{ asset('front/assets/images/reference/3.jpg') }}" alt="Post" class="swiper-img">
                                </a>
                            </figure>
                        </div>
                        <!-- Add more swiper slides here if necessary -->
                    </div>
                </div>

                <style>
                    .swiper-img {
                        width: 100%;
                        height: 300px; /* Set a fixed height */
                        object-fit: cover; /* Ensure the images maintain aspect ratio */
                        background-color: #f1f1f1; /* Adjust background color for uniformity */
                    }

                    /* Swiper container width */
                    .customContainer {
                        width: 100%;
                    }

                    .customswiper-slide {
                        margin-right: 20px; /* Adjust margin between slides */
                    }

                    /* Responsive styles */
                    @media (max-width: 576px) {
                        .customswiper-slide {
                            width: 100%; /* Full width slide for small mobile */
                            height: auto; /* Let it auto-adjust */
                            margin-right: 10px; /* Smaller margin */
                        }
                        .swiper-img {
                            height: 150px; /* Slightly smaller height for mobile */
                        }
                    }

                    @media (max-width: 768px) {
                        .customswiper-slide {
                            width: calc(50% - 10px); /* Half-width slides for tablet */
                        }
                        .swiper-img {
                            height: 300px; /* Medium height */
                        }
                    }

                    @media (min-width: 768px) {
                        .customswiper-slide {
                            width: calc(33.33% - 20px); /* One-third width slides */
                        }
                    }

                    @media (min-width: 992px) {
                        .customswiper-slide {
                            width: calc(25% - 20px); /* One-fourth width slides */
                        }
                    }
                </style>

        <!-- Success Stories Section -->
        <!-- <div class="container">
            <h4 class="title title-center mb-3"></h4>
            <p class="text-center mb-8">
                @lang('public.aprea_landgasthof')<br>
                @lang('public.due_ingolstadt')<br>
                @lang('public.our_reference')<br>
                @lang('public.neubauer_wien')
            </p>
        </div>
        <br> -->
    </main>
    <!-- End of Main -->
@endsection

