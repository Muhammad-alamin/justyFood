@extends('front.layouts.master')
@section('content')
<!-- Start of Main -->
<main class="main order">
    <!-- Start of Breadcrumb -->
    <nav class="breadcrumb-nav">
        <div class="container">
            <ul class="breadcrumb shop-breadcrumb bb-no">
                <li class="passed"><a href="cart.html">@lang('public.shopping_cart')</a></li>
                <li class="passed"><a href="checkout.html">@lang('public.checkout')</a></li>
                <li class="active"><a href="order.html">@lang('public.order_complete')</a></li>
            </ul>
        </div>
    </nav>
    <!-- End of Breadcrumb -->

    <!-- Start of PageContent -->
    <div class="page-content mb-10 pb-2">
        <div class="container">
            <div class="order-success text-center font-weight-bolder text-dark">
                <i class="fas fa-check"></i>
                @lang('public.order_received')
            </div>
            <!-- End of Order Success -->

            <ul class="order-view list-style-none">
                <li>
                    <label>@lang('public.order_number')</label>
                    <strong>{{Session::get('order_id')}}</strong>
                </li>
                <li>
                    <label>@lang('public.status')</label>
                    @if( Session::get('status') == 'Processing')
                    <strong>@lang('public.Processing')</strong>
                    @endif
                </li>
                <li>
                    <label>@lang('public.date')</label>
                    <strong>{{Session::get('date')}}</strong>
                </li>
                <li>
                    <label>@lang('public.total')</label>
                    <strong>€ {{number_format(Session::get('grand_total') + Session::get('delivery_charge') + Session::get('vat_amount'),2)}}</strong>
                </li>
                <li>
                    <label>@lang('public.payment_method')</label>
                    @if( Session::get('payment_method') == 'card')
                    <strong>@lang('public.card')</strong>
                    @endif
                </li>
            </ul>
            <!-- End of Order View -->

            <!-- Button Alignment: Continue Shopping on the left, Generate Invoice on the right -->
            <div class="d-flex justify-content-between mt-6">
                <!-- Continue Shopping Button -->
                <a href="{{route('Home')}}" class="btn btn-success btn-rounded btn-icon-left btn-back">
                    <i class="w-icon-long-arrow-left"></i>@lang('public.continue_shopping')
                </a>

                <!-- Generate Invoice Button -->
                <a href="{{route('front.invoice',\Illuminate\Support\Facades\Crypt::encryptString(Session::get('order_table_id')))}}" class="btn btn-primary">
                <span>@lang('public.generate_invoice')</span>
                </a>
            </div>
            <!-- End of Button Alignment -->
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->
@endsection

<?php

Session::forget('order_id');
Session::forget('status');
Session::forget('date');
Session::forget('grand_total');
Session::forget('delivery_charge');
Session::forget('vat_amount');
Session::forget('payment_method');

?>
