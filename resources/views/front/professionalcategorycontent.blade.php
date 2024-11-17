@extends('front.layouts.master')
@section('content')

<!-- Start of Main -->
<main class="main">
    <!-- Start of Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="page-title mb-0">@lang('public.professional_category')</h1>
        </div>
    </div>
    <!-- End of Page Header -->

    <!-- Start of Breadcrumb -->
    <nav class="breadcrumb-nav">
        <div class="container">
            <ul class="breadcrumb bb-no">
                <li><a href="{{ route('home')}}">@lang('public.home')</a></li>
                <li><a href="javascript:void(0)">@lang('public.professional_category')</a></li>
            </ul>
        </div>
    </nav>
    <!-- End of Breadcrumb -->

    <!-- Start of Page Content -->
    <div class="page-content mb-8">
        <div class="container">
            <div class="row gutter-lg">
                <div class="main-content post-single-content">
                    <div class="post post-grid post-single">
                        <figure class="post-media br-sm">
                            <!-- Dynamically load the banner image -->
                            <img src="{{ asset($content->banner) }}" alt="Banner Image" width="930" height="500" style="height: auto;" />
                        </figure>
                        <div class="post-details">
                            <h2 class="post-title">
                                <a href="javascript:void(0)">
                                    <!-- Load the title based on the current locale -->
                                    @if (app()->getLocale() == 'gr')
                                        {{ $content->title_name_german }}
                                    @elseif (app()->getLocale() == 'it')
                                        {{ $content->title_name_italian }}
                                    @elseif (app()->getLocale() == 'fr')
                                        {{ $content->title_name_french }}
                                    @elseif (app()->getLocale() == 'sp')
                                        {{ $content->title_name_spanish }}
                                    @else
                                        {{ $content->title }}
                                    @endif
                                </a>
                            </h2>
                            <div class="post-content">
                                <!-- Load the description based on the current locale -->
                                @if (app()->getLocale() == 'gr')
                                    {!! $content->description_name_german !!}
                                @elseif (app()->getLocale() == 'it')
                                    {!! $content->description_name_italian !!}
                                @elseif (app()->getLocale() == 'fr')
                                    {!! $content->description_name_french !!}
                                @elseif (app()->getLocale() == 'sp')
                                    {!! $content->description_name_spanish !!}
                                @else
                                    {!! $content->description !!}
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- <h4 class="title title-md font-weight-bold">@lang('public.professional_category_products')</h4> -->

                    <section class="white-section appear-animate">
                        <div class="container mb-2">
                            <div class="tab-content product-wrapper appear-animate">
                                <div class="tab-pane active pt-4" id="tab1-1">
                                    <div class="row cols-xl-5 cols-md-4 cols-sm-3 cols-2">
                                        @foreach($content->ProfessionalCategoryProduct as $item)
                                            @if($item->product)
                                                <div class="compare-col compare-product">
                                                    <div class="product text-center">
                                                        <figure class="product-media">
                                                            <a href="{{ route('product.details', encrypt($item->product->id)) }}">
                                                                <img class="product-image" src="{{ asset('images/products/' . $item->product->product_thumbnail_image) }}" alt="Product"
                                                                    width="300" height="338" style="height: 300px;" />
                                                            </a>
                                                        </figure>
                                                        <div class="product-details">
                                                            @if (app()->getLocale() == 'gr')
                                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($item->product->id)) }}">{{ $item->product->product_name_german }}</a></h4>
                                                            @elseif (app()->getLocale() == 'it')
                                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($item->product->id)) }}">{{ $item->product->product_name_italian }}</a></h4>
                                                            @elseif (app()->getLocale() == 'fr')
                                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($item->product->id)) }}">{{ $item->product->product_name_french }}</a></h4>
                                                            @elseif (app()->getLocale() == 'sp')
                                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($item->product->id)) }}">{{ $item->product->product_name_spanish }}</a></h4>
                                                            @else
                                                                <h4 class="product-name"><a href="{{ route('product.details', encrypt($item->product->id)) }}">{{ $item->product->product_name }}</a></h4>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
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
            </div>
        </div>
    </div>
    <!-- End of Page Content -->
</main>
<!-- End of Main -->

@endsection
