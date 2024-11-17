@extends('front.layouts.master')
@section('content')
    <!-- Start of Main -->
    <main class="main checkout">
        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb shop-breadcrumb bb-no">
                    <li class="passed"><a href="{{ route('Cart') }}">@lang('public.shopping_cart')</a></li>
                    <li class="active"><a href="{{ route('checkout') }}">@lang('public.checkout')</a></li>
                    <li><a href="javascript:void(0)">@lang('public.order_complete')</a></li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->
    </main>
    <!-- End of Main -->
        <div class="text-center" style="text-align: center; justify-items: center">
            <h4 class="text-danger text-center font-size-lg"><i class="  w-icon-exclamation-triangle font-weight-bold"> </i> @lang('public.payment_cancel')</h4>
            <br>
            <a class="button text-center btn btn-rounded btn-dark" href="{{ route('front.shop') }}">@lang('public.continue_shopping')</a>
        </div>
        <br>

@endsection