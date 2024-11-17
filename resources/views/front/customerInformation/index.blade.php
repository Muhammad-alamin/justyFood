@extends('front.layouts.master')
@section('content')

    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">@lang('public.my_account')</h1>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="demo1.html">@lang('public.home')</a></li>
                    <li>@lang('public.my_account')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content pt-2">
            <div class="container">
                <div class="tab tab-vertical ">
                    <ul class="nav nav-tabs mb-6" >
                        <li class="link-item">
                            <a href="{{route('customer.dashboard',\Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id))}}" class="">@lang('public.dashboard')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{route('customer.orders')}}" >@lang('public.orders')</a>
                        </li>
                        <li class="link-item">
                           <a class="" href="{{route('customer.edit',encrypt(auth()->user()->id))}}">@lang('public.account_details')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{route('customer.address')}}">@lang('public.address')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{route('wishlist')}}">@lang('public.wishlist')</a>
                        </li>
                        <li class="link-item">
                            <a class="" href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                <em class="icon ni ni-signout"></em><span>@lang('public.logout')</span>
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>

                    <div class="tab-content mb-6">
                        <div class="tab-pane active in" id="account-dashboard">
                            <p class="greeting">
                                @lang('public.hello')
                                <span class="text-dark font-weight-bold">{{auth()->user()->name}}</span>
                                (@lang('public.not')
                                <span class="text-dark font-weight-bold">{{auth()->user()->name}}</span>?
                                <a class="" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                    <em class="icon ni ni-signout"></em><span>@lang('public.logout')</span>
                                </a>)

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                            </p>

                            <p class="mb-4">
                                @lang('public.dashboard_greeting') <a href="{{route('customer.orders')}}"
                                                                                 class="text-primary link-to-tab">@lang('public.recent_orders')</a>,
                                @lang('public.dashboard_manage') <a href="{{route('customer.address')}}" class="text-primary link-to-tab">@lang('public.shipping_billing_addresses')</a>, @lang('public.and')
                                <a href="{{route('customer.edit',encrypt(auth()->user()->id))}}" class="text-primary link-to-tab">@lang('public.edit_password_account_details')</a>.
                            </p>

                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                                    <a href="{{route('customer.orders')}}" class="link-to-tab">
                                        <div class="icon-box text-center">
                                                <span class="icon-box-icon icon-orders">
                                                    <i class="w-icon-orders"></i>
                                                </span>
                                            <div class="icon-box-content">
                                                <p class="text-uppercase mb-0">@lang('public.orders')</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                                    <a href="{{route('customer.edit',encrypt(auth()->user()->id))}}" class="link-to-tab">
                                        <div class="icon-box text-center">
                                                <span class="icon-box-icon icon-account">
                                                    <i class="w-icon-user"></i>
                                                </span>
                                            <div class="icon-box-content">
                                                <p class="text-uppercase mb-0">@lang('public.account_details')</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                                    <a href={{route('customer.address')}} class="link-to-tab">
                                        <div class="icon-box text-center">
                                                <span class="icon-box-icon icon-wishlist">
                                                    <i class="w-icon-heart"></i>
                                                </span>
                                            <div class="icon-box-content">
                                                <p class="text-uppercase mb-0">@lang('public.address')</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                                    <a href={{route('wishlist')}} class="link-to-tab">
                                        <div class="icon-box text-center">
                                                <span class="icon-box-icon icon-wishlist">
                                                    <i class="w-icon-heart"></i>
                                                </span>
                                            <div class="icon-box-content">
                                                <p class="text-uppercase mb-0">@lang('public.wishlist')</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-4 col-xs-6 mb-4">
                                    <a href="{{route('logout')}}" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        <div class="icon-box text-center">
                                                <span class="icon-box-icon icon-logout">
                                                    <i class="w-icon-logout"></i>
                                                </span>
                                            <div class="icon-box-content">
                                                <p class="text-uppercase mb-0">@lang('public.logout')</p>
                                            </div>
                                        </div>
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane mb-4" id="account-orders">
                            <div class="icon-box icon-box-side icon-box-light">
                                    <span class="icon-box-icon icon-orders">
                                        <i class="w-icon-orders"></i>
                                    </span>
                                <div class="icon-box-content">
                                    <h4 class="icon-box-title text-capitalize ls-normal mb-0">@lang('public.orders')</h4>
                                </div>
                            </div>

                            <table class="shop-table account-orders-table mb-6">
                                <thead>
                                <tr>
                                    <th class="order-id">@lang('public.order')</th>
                                    <th class="order-date">@lang('public.date')</th>
                                    <th class="order-status">@lang('public.status')</th>
                                    <th class="order-total">@lang('public.total')</th>
                                    <th class="order-actions">@lang('public.actions')</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="order-id">#2321</td>
                                    <td class="order-date">August 20, 2021</td>
                                    <td class="order-status">Processing</td>
                                    <td class="order-total">
                                        <span class="order-price">$121.00</span> @lang('public.for')
                                        <span class="order-quantity"> 1</span> @lang('public.item')
                                    </td>
                                    <td class="order-action">
                                        <a href="#"
                                           class="btn btn-outline btn-default btn-block btn-sm btn-rounded">@lang('public.view')</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#2321</td>
                                    <td class="order-date">August 20, 2021</td>
                                    <td class="order-status">Processing</td>
                                    <td class="order-total">
                                        <span class="order-price">$150.00</span> @lang('public.for')
                                        <span class="order-quantity"> 1</span> @lang('public.item')
                                    </td>
                                    <td class="order-action">
                                        <a href="#"
                                           class="btn btn-outline btn-default btn-block btn-sm btn-rounded">@lang('public.view')</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="order-id">#2319</td>
                                    <td class="order-date">August 20, 2021</td>
                                    <td class="order-status">Processing</td>
                                    <td class="order-total">
                                        <span class="order-price">$201.00</span> @lang('public.for')
                                        <span class="order-quantity"> 1</span> @lang('public.item')
                                    </td>
                                    <td class="order-action">
                                        <a href="#"
                                           class="btn btn-outline btn-default btn-block btn-sm btn-rounded">@lang('public.view')</a>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <a href="shop-banner-sidebar.html" class="btn btn-dark btn-rounded btn-icon-right">@lang('public.go_shop')
                                <i class="w-icon-long-arrow-right"></i></a>
                        </div>

                        <div class="tab-pane" id="account-addresses">
                            <div class="icon-box icon-box-side icon-box-light">
                                    <span class="icon-box-icon icon-map-marker">
                                        <i class="w-icon-map-marker"></i>
                                    </span>
                                <div class="icon-box-content">
                                    <h4 class="icon-box-title mb-0 ls-normal">@lang('public.address')</h4>
                                </div>
                            </div>
                            <p>@lang('public.saved_address').</p>
                            <div class="row">
                                <div class="col-sm-6 mb-8">
                                    <div class="ecommerce-address billing-address pr-lg-8">
                                        <h4 class="title title-underline ls-25 font-weight-bold">@lang('public.billing_address')</h4>
                                        <address class="mb-4">
                                            <table class="address-table">
                                                <tbody>
                                                <tr>
                                                    <td>@lang('public.name'):</td>
                                                    <td>John Doe</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.company'):</td>
                                                    <td>Conia</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.address'):</td>
                                                    <td>Wall Street</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.city'):</td>
                                                    <td>California</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.country'):</td>
                                                    <td>United States (US)</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.postcode'):</td>
                                                    <td>92020</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.phone'):</td>
                                                    <td>1112223334</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </address>
                                        <a href="#"
                                           class="btn btn-link btn-underline btn-icon-right text-primary">@lang('public.edit')
                                            <i class="w-icon-long-arrow-right"></i></a>
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-8">
                                    <div class="ecommerce-address shipping-address pr-lg-8">
                                        <h4 class="title title-underline ls-25 font-weight-bold">@lang('public.shipping_address')</h4>
                                        <address class="mb-4">
                                            <table class="address-table">
                                                <tbody>
                                                <tr>
                                                    <td>@lang('public.name'):</td>
                                                    <td>John Doe</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.company'):</td>
                                                    <td>Conia</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.address'):</td>
                                                    <td>Wall Street</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.city'):</td>
                                                    <td>California</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.country'):</td>
                                                    <td>United States (US)</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.postcode'):</td>
                                                    <td>92020</td>
                                                </tr>
                                                <tr>
                                                    <td>@lang('public.phone'):</td>
                                                    <td>1112223334</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </address>
                                        <a href="#"
                                           class="btn btn-link btn-underline btn-icon-right text-primary">@lang('public.edit')
                                            <i class="w-icon-long-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane" id="account-details">
                            <div class="icon-box icon-box-side icon-box-light">
                                    <span class="icon-box-icon icon-account">
                                        <i class="w-icon-user"></i>
                                    </span>
                                <div class="icon-box-content">
                                    <h4 class="icon-box-title mb-0 ls-normal">@lang('public.account_details')</h4>
                                </div>
                            </div>
                            <form class="form account-details-form" action="#" method="post">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="firstname">@lang('public.first_name') *</label>
                                            <input type="text" id="firstname" name="firstname" class="form-control form-control-md">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="lastname">@lang('public.last_name') *</label>
                                            <input type="text" id="lastname" name="lastname" class="form-control form-control-md">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="display-name">@lang('public.display_name') *</label>
                                    <input type="text" id="display-name" name="display_name" class="form-control form-control-md mb-0">
                                    <p>@lang('public.display_name_note')</p>
                                </div>
                                <div class="form-group mb-6">
                                    <label for="email_1">@lang('public.email_address') *</label>
                                    <input type="email" id="email_1" name="email_1" class="form-control form-control-md">
                                </div>
                                <h4 class="title title-password ls-25 font-weight-bold">@lang('public.password_change')</h4>
                                <div class="form-group">
                                    <label for="cur-password">@lang('public.current_password')</label>
                                    <input type="password" class="form-control form-control-md" id="cur-password" name="cur_password">
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="new-password">@lang('public.new_password')</label>
                                            <input type="password" class="form-control form-control-md" id="new-password" name="new_password">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="conf-password">@lang('public.confirm_password')</label>
                                            <input type="password" class="form-control form-control-md" id="conf-password" name="conf_password">
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-dark btn-rounded btn-sm mb-4">@lang('public.save_changes')</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->
@endsection
