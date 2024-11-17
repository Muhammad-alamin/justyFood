<style>

.logo-img {
    max-width: 200px; /* Adjust max width as per your design */
    height: auto; /* Maintains aspect ratio */
    transition: all 0.3s ease; /* Smooth transition effect */
}

@media (max-width: 768px) {
    .logo img {
        width: 140px; /* Adjust the width as needed */
        height: auto; /* Maintains the aspect ratio */
    }
}

@media (max-width: 576px) {
    .logo-img {
        max-width: 150px; /* Even smaller size for mobile */
    }
}

</style>
<!-- Start of Header -->
<header class="header">
    <div class="header-top">
        <div class="container">
            <div class="header-left">
                {{-- <p class="welcome-msg">@lang('public.welcome_message')</p> --}}
            </div>
            <div class="header-right">
                <!-- End of DropDown Menu -->

                <!-- End of Dropdown Menu -->
                <span class="divider d-lg-show"></span>
                @if(auth()->check())
                @if(Route::has('login'))
                    @if(auth()->user()->role_as == 'admin')
                        <a href="{{route('admin.dashboard')}}"><em class="icon ni ni-signout"></em><span>@lang('public.dashboard')</span></a>
                    @elseif(auth()->user()->role_as == 'vendor')
                        <a href="{{route('vendor.dashboard')}}"><em class="icon ni ni-signout"></em><span>@lang('public.dashboard')</span></a>
                    @endif
                @endif
                @endif
                <div class="dropdown">
                    @if(app()->getLocale() == 'gr')
                        <a href="javascript:void(0)">
                            <img src="{{ asset('front/assets/images/flags/gr.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_ger')
                        </a>
                    @elseif (app()->getLocale() == 'fr')
                        <a href="javascript:void(0)">
                            <img src="{{ asset('front/assets/images/flags/fr.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_fr')
                        </a>
                    @elseif (app()->getLocale() == 'sp')
                        <a href="javascript:void(0)">
                            <img src="{{ asset('front/assets/images/flags/sp.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_sp')
                        </a>
                    @elseif (app()->getLocale() == 'it')
                        <a href="javascript:void(0)">
                            <img src="{{ asset('front/assets/images/flags/it.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_it')
                        </a>
                    @else
                        <a href="javascript:void(0)">
                            <img src="{{ asset('front/assets/images/flags/eng.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_eng')
                        </a>
                    @endif
                    <div class="dropdown-box">
                        <a href="{{ route('set.language', ['lang' => 'en']) }}" class="change-language" data-lang="en">
                            <img src="{{ asset('front/assets/images/flags/eng.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_eng')
                        </a>
                        <a href="{{ route('set.language', ['lang' => 'gr']) }}" class="change-language" data-lang="gr">
                            <img src="{{ asset('front/assets/images/flags/gr.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_ger')
                        </a>
                        <a href="{{ route('set.language', ['lang' => 'fr']) }}" class="change-language" data-lang="gr">
                            <img src="{{ asset('front/assets/images/flags/fr.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_fr')
                        </a>
                        <a href="{{ route('set.language', ['lang' => 'sp']) }}" class="change-language" data-lang="gr">
                            <img src="{{ asset('front/assets/images/flags/sp.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_sp')
                        </a>
                        <a href="{{ route('set.language', ['lang' => 'it']) }}" class="change-language" data-lang="gr">
                            <img src="{{ asset('front/assets/images/flags/it.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_it')
                        </a>
                    </div>
                </div>
                @if (Route::has('login'))
                    @auth()
                        <a href="{{route('customer.dashboard',\Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id))}}" class="d-lg-show">@lang('public.my_account')</a>
                        <a href="" class="d-lg-show">{{auth()->user()->name}}</a>
                        <a class="" href="{{ route('logout') }}"
                           onclick="event.preventDefault();
                                                         document.getElementById('logout-form').submit();">
                            <em class="icon ni ni-signout"></em><span>@lang('public.sign_out')</span>
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @else
                        <a href="{{route('login')}}" class=""><i
                                class="w-icon-account"></i>@lang('public.sign_in')</a>
                        <span class="delimiter">/</span>
                        <a href="{{route('customer.create')}}" class="ml-0">@lang('public.register')</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
    <!-- End of Header Top -->

    <div class="header-middle">
        <div class="container">
            <div class="header-left mr-md-4">
                <a href="#" class="mobile-menu-toggle  w-icon-hamburger" aria-label="menu-toggle" style="color: #336699">
                </a>
                <a href="{{ route('Home') }}" class="logo ml-lg-0">
                @if (app()->getLocale() == 'gr')
                <img src="{{ asset('front/assets/images/german.png') }}" alt="logo" class="logo-img" />
                @elseif (app()->getLocale() == 'it')
                <img src="{{ asset('front/assets/images/italian.png') }}" alt="logo" class="logo-img" />
                @elseif (app()->getLocale() == 'fr')
                <img src="{{ asset('front/assets/images/franch.png') }}" alt="logo" class="logo-img" />
                @elseif (app()->getLocale() == 'sp')
                <img src="{{ asset('front/assets/images/spain.png') }}" alt="logo" class="logo-img" />
                @else
                <img src="{{ asset('front/assets/images/english.png') }}" alt="logo" class="logo-img" />
                @endif
                </a>
                <form method="get" action="{{ route('front.product.search') }}" class="header-search hs-expanded hs-round d-none d-md-flex input-wrapper">

                    <input type="text" class="form-control" name="product_search" id="product_search"
                           placeholder="@lang('public.search_placeholder')" value="{{ request('product_search') }}" required />
                    <button class="btn btn-search" name="searchBtn" type="submit"><i class="w-icon-search"></i>
                    </button>
                </form>
            </div>
            <div class="header-right ml-4">
                {{-- <div class="header-call d-xs-show d-lg-flex align-items-center">
                    <a href="tel:#" class="w-icon-call" title="Phone"></a>
                    <div class="call-info d-lg-show">
                        <h4 class="chat font-weight-normal font-size-md text-normal ls-normal text-light mb-0">
                            <a href="mailto:#" class="text-capitalize">@lang('public.live_chat')</a> or :</h4>
                        <a href="tel:#" class="phone-number font-weight-bolder ls-50">@lang('public.phone_number')</a>
                    </div>
                </div> --}}
                <a class="wishlist label-down link d-xs-show" style="color: black;" href="{{route('wishlist')}}">
                    <i class="w-icon-heart" title="Wishlist"></i>
                    <span class="wishlist-label d-lg-show">@lang('public.wishlist')</span>
                </a>
                <a class="compare label-down link d-xs-show" style="color: black;" href="{{route('compares')}}">
                    <i class="w-icon-compare" title="compare"></i>
                    <span class="compare-label d-lg-show">@lang('public.compare')</span>
                </a>
                <div class="dropdown cart-dropdown cart-offcanvas mr-0 mr-lg-2" >
                    <div class="cart-overlay"></div>
                    <a href="{{route('Cart')}}" class="label-down link">
                        <i class="w-icon-cart"title="@lang('public.cart')">
                            <span class="cart-count">0</span>
                        </i>
                        <span class="cart-label" style="content: none !important">@lang('public.cart')</span>
                    </a>
                    <div class="dropdown-box">
                        <div class="cart-header" id="cartBox">
                            <span>@lang('public.shopping_cart')</span>
                            <a href="#" class="btn-close">@lang('public.close')<i class="w-icon-long-arrow-right"></i></a>
                        </div>

                        <div class="itemCart align-center cart-empty">
{{--                                <div class="product-detail">--}}
{{--                                    <a href="product-default.html" class="product-name">@lang('public.product_name')</a>--}}
{{--                                    <div class="price-box">--}}
{{--                                        <span class="product-quantity">1</span>--}}
{{--                                        <span class="product-price">$25.68</span>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <figure class="product-media">--}}
{{--                                    <a href="product-default.html">--}}
{{--                                        <img src="assets/images/cart/product-1.jpg" alt="product" height="84"--}}
{{--                                             width="94" />--}}
{{--                                    </a>--}}
{{--                                </figure>--}}
{{--                                <button class="btn btn-link btn-close" aria-label="button">--}}
{{--                                    <i class="fas fa-times"></i>--}}
{{--                                </button>--}}
                            </div>

{{--                        <div class="products">--}}
{{--                            <div class="cart-total priceCart">--}}
{{--                                <label>@lang('public.subtotal'):</label>--}}
{{--                                <span class="price gTotal">$58.67</span>--}}
{{--                            </div>--}}

{{--                            <div class="cart-action">--}}
{{--                                <a href="" class="btn btn-dark btn-outline btn-rounded">@lang('public.view_cart')</a>--}}
{{--                                <a href="checkout.html" class="btn btn-primary  btn-rounded">@lang('public.checkout')</a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>
                    <!-- End of Dropdown Box -->
                </div>
            </div>
        </div>
    </div>
    <!-- End of Header Middle -->

    <div class="sticky-content-wrapper">
        <div class="header-bottom sticky-content fix-top sticky-header"style="background-color: white !important">
            <div class="container-fluid">
                <div class="inner-wrap">
                    <div class="header-left">
                        <nav class="main-nav ml-0" style="margin-left: 15rem !important">
                            <ul class="menu">
                                @php
                                    $categories = DB::table('categories')->get();
                                @endphp
                                @foreach($categories as $category)
                                <li class="has-submenu">
                                    @if (app()->getLocale() == 'gr')
                                        <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: black;">{{ $category->category_name_german }}</a>
                                    @elseif (app()->getLocale() == 'it')
                                        <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: black;">{{ $category->category_name_italian }}</a>
                                    @elseif (app()->getLocale() == 'fr')
                                        <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: black;">{{ $category->category_name_french }}</a>
                                    @elseif (app()->getLocale() == 'sp')
                                        <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: black;">{{ $category->category_name_spanish }}</a>
                                    @else
                                        <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: black;">{{ $category->category_name }}</a>
                                    @endif
                                    @php
                                        $child_sub_cat = DB::table('child_sub_categories')->where('parent_category_id',$category->id)->get();
                                    @endphp
                                    <ul class="submenu">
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
                                <li class="has-submenu">
                                    <a href="javascript:void(0)" class="category-link" style="color: black;">@lang('public.brand_name')</a>
                                    <ul class="submenu">
                                        @php
                                            $brands = DB::table('brands')->get();
                                        @endphp
                                        @foreach ($brands as $brand)
                                            <li><a href="{{route('brand.product', encrypt($brand->id))}}">{{ $brand->brand_name }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                            </ul>
                        </nav>
                    </div>

                    <div class="header-right">
                        <a href="{{route('trackOrder')}}" style="color: #336699;" class="d-xl-show"><i class="w-icon-map-marker mr-1"></i>@lang('public.track_order')</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Center items in header-left */
        .header-left {
            display: flex;
            justify-content: center;
            align-items: center;
            flex: 1;
        }

        /* Increase text size */
        .header-left .menu > li > a {
            font-size: 18px; /* Adjust this value to make the text larger */
            font-weight: bold;
        }

        .header-left .submenu > li > a {
            font-size: 16px; /* Adjust this value for submenu items */

        }

        .inner-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Optional: Style for category links */
        .category-link {
            color: black;
        }

        /* Style for submenu */
        .submenu {
            display: none;
            position: absolute;
            background: white;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            z-index: 1000;
        }

        .has-submenu:hover .submenu {
            display: block;
        }

        /* Ensure submenu is displayed properly */
        .submenu li {
            list-style: none;
        }

        .submenu li a {
            display: block;
            padding: 10px 15px;
            color: black;
            text-decoration: none;
        }

        .submenu li a:hover {
            background-color: #f0f0f0;
        }

    </style>

</header>
<!-- End of Header -->
