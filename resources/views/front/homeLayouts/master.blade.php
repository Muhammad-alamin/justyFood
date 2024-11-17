<!DOCTYPE html>
<html lang="en">

@include('front.homeLayouts._head')

<body class="my-account">

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5QLZLMJW"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

<div class="page-wrapper">

@include('front.homeLayouts._mainNav')

@yield('content')

    @include('front.homeLayouts._footer')
</div>
<!-- End of Page Wrapper -->

<!-- Start of Sticky Footer -->
<div class="sticky-footer sticky-content fix-bottom">
    <a href="{{route('Home')}}" class="sticky-link active">
        <i class="w-icon-home"></i>
        <p>@lang('public.home')</p>
    </a>
    <a href="{{route('front.shop')}}" class="sticky-link">
        <i class="w-icon-category"></i>
        <p>@lang('public.shop')</p>
    </a>
    @if(auth()->check())
        <a href="{{route('customer.dashboard',\Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id))}}" class="sticky-link">
            <i class="w-icon-account"></i>
            <p>@lang('public.account')</p>
        </a>
    @else
        <a href="{{route('login')}}" class="sticky-link">
            <i class="w-icon-account"></i>
            <p>@lang('public.account')</p>
        </a>
    @endif
    <div class="cart-dropdown dir-up">
        <a href="{{route('Cart')}}" class="sticky-link">
        <span class="cart-count" style="position: static">0</span>
            <i class="w-icon-cart"></i>
            <p>@lang('public.cart')</p>
        </a>
    </div>
</div>
<!-- End of Sticky Footer -->

<!-- Start of Scroll Top -->
<a id="scroll-top" class="scroll-top" href="#top" title="@lang('public.top')" role="button"> 
    <i class="w-icon-angle-up"></i> 
    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 70 70"> 
        <circle id="progress-indicator" fill="transparent" stroke="#000000" stroke-miterlimit="10" cx="35" cy="35" r="34" style="stroke-dasharray: 16.4198, 400;"></circle> 
    </svg> 
</a>
<!-- End of Scroll Top -->

<!-- Start of Mobile Menu -->
<div class="mobile-menu-wrapper">
    <div class="mobile-menu-overlay"></div>

    <a href="#" class="mobile-menu-close"><i class="close-icon"></i></a>

    <div class="mobile-menu-container scrollable">
        <form method="get" action="{{ route('front.product.search') }}" class="header-search hs-expanded hs-round d-none d-md-flex input-wrapper">

            <input type="text" class="form-control" name="product_search" id="product_search"
                placeholder="@lang('public.search_placeholder')" value="{{ request('product_search') }}" required />
            <button class="btn btn-search" name="searchBtn" type="submit"><i class="w-icon-search"></i>
            </button>
        </form>
        <div class="tab">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a href="#main-menu" class="nav-link active">@lang('public.main_menu')</a>
                </li>
                <li class="nav-item">
                    <a href="#categories" class="nav-link">@lang('public.categories')</a>
                </li>
            </ul>
        </div>
        <div class="tab-content">
            <div class="tab-pane active" id="main-menu">
                <ul class="mobile-menu">
                    <li class="active">
                        <a href="{{ route('Home') }}">@lang('public.home')</a>
                    </li>
                </ul>
            </div>
            <div class="tab-pane" id="categories">
                <ul class="mobile-menu">
                    @php
                        $categories = DB::table('categories')->get();
                    @endphp
                    @foreach($categories as $category)
                    <li class="has-submenu" style="position: relative; !important">
                        @if (app()->getLocale() == 'gr')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_german }}</a>
                        @elseif (app()->getLocale() == 'it')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_italian }}</a>
                        @elseif (app()->getLocale() == 'fr')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_french }}</a>
                        @elseif (app()->getLocale() == 'sp')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_spanish }}</a>
                        @else
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name }}</a>
                        @endif
                        @php
                            $child_sub_cat = DB::table('child_sub_categories')->where('parent_category_id',$category->id)->get();
                        @endphp
                        <ul class="submenu" style="position: relative; !important">
                            @foreach ($child_sub_cat as $each_cild_sub)
                            @if (app()->getLocale() == 'gr')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_german }}</a></li>
                            @elseif (app()->getLocale() == 'it')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_italian }}</a></li>
                            @elseif (app()->getLocale() == 'fr')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_french }}</a></li>
                            @elseif (app()->getLocale() == 'sp')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_spanish }}</a></li>
                            @else
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name }}</a></li>
                            @endif

                            @endforeach
                        </ul>
                    </li>
                    @endforeach
                    <li class="has-submenu" style="position: relative; !important">
                        <a href="javascript:void(0)" class="category-link" style="color: white;">@lang('public.brand_name')</a>
                        <ul class="submenu" style="position: relative; !important">
                            @php
                                $brands = DB::table('brands')->get();
                            @endphp
                            @foreach ($brands as $brand)
                                <li><a href="{{route('brand.product', encrypt($brand->id))}}">{{ $brand->brand_name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End of Mobile Menu -->

@include('front.homeLayouts._jsScript')
{!! Toastr::message() !!}
</body>

</html>