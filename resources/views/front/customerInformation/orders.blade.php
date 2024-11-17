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
                <ul class="nav nav-tabs mb-6">
                        <li class="link-item">
                            <a href="{{ route('customer.dashboard', encrypt(auth()->user()->id)) }}">@lang('public.dashboard')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('customer.orders') }}">@lang('public.orders')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('customer.edit', encrypt(auth()->user()->id)) }}">@lang('public.account_details')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('customer.address') }}">@lang('public.address')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('wishlist') }}">@lang('public.wishlist')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <em class="icon ni ni-signout"></em><span>@lang('public.logout')</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>

                    <div class="tab-content mb-6">
                        <div class="tab-pane active in" id="account-dashboard">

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
                            @foreach($orders as $order)
                                <tr>
                                    <td class="order-id">{{$order->order_id}}</td>
                                    <td class="order-date">{{$order->order_date}}</td>
                                        @if($order->status == 'Pending')
                                        <td class="order-status">@lang('public.Pending')</td>
                                        @elseif($order->status == 'Processing')
                                        <td class="order-status">@lang('public.Processing')</td>
                                        @elseif($order->status == 'Shipped')
                                        <td class="order-status">@lang('public.Shipped')</td>
                                        @elseif($order->status == 'Canceled')
                                        <td class="order-status">@lang('public.Canceled')</td>
                                        @elseif($order->status == 'Delivered')
                                        <td class="order-status">@lang('public.Delivered')</td>
                                        @endif
                                    <td class="order-total">
                                        <span class="order-price">{{$order->grand_total + $order->delivery_charge + $order->vat_amount}}</span>
                                    </td>
                                    <td class="order-action">
                                        <a href="{{route('customer.orders.details', \Illuminate\Support\Facades\Crypt::encryptString($order->id))}}"
                                           class="btn btn-outline btn-default btn-block btn-sm btn-rounded" style="text-transform: lowercase !important;">@lang('public.view')</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                        <a href="{{route('Home')}}" class="btn btn-dark btn-rounded btn-icon-right">@lang('public.go_shop')
                            <i class="w-icon-long-arrow-right"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->

@endsection
