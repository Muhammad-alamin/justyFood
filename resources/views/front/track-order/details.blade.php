@extends('front.layouts.master')
@section('content')

    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <h1 class="page-title">@lang('public.order_status')</h1>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav mb-10 pb-1">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="demo1.html">@lang('public.home')</a></li>
                    <li><a href="#">@lang('public.elements')</a></li>
                    <li>@lang('public.call_to_action')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of Page Content -->
        <div class="page-content mb-10 pb-2">
            <div class="container">
                <section class="cta-section mb-10 pt-1">
                    <div class="banner banner-newsletter show-code-action">
                        <div class="banner-content text-center">
                            @if($order_num->status == 'Pending')
                                <h5 class="banner-title">@lang('public.order_status_message', ['status' => __('public.Pending')])</h5>
                            @elseif($order_num->status == 'Processing')
                                <h5 class="banner-title">@lang('public.order_status_message', ['status' => __('public.Processing')])</h5>
                            @elseif($order_num->status == 'Shipped')
                                <h5 class="banner-title">@lang('public.order_status_message', ['status' => __('public.Shipped')])</h5>
                            @elseif($order_num->status == 'Canceled')
                                <h5 class="banner-title">@lang('public.order_status_message', ['status' => __('public.Canceled')])</h5>
                            @elseif($order_num->status == 'Delivered')
                                <h5 class="banner-title">@lang('public.order_status_message', ['status' => __('public.Delivered')])</h5>
                            @endif
                            <p class="text-center text-success">@lang('public.note')</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!-- End of Page Content -->
    </main>
    <!-- End of Main -->

@endsection
