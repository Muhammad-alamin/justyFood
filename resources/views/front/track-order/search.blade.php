@extends('front.layouts.master')
@section('content')

    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <h1 class="page-title">@lang('public.track_order')</h1>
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
                            <h3 class="banner-title">@lang('public.check_order_status')</h3>
                            <p></p>
                            <form action="{{route('track.order.search')}}" method="get" class="input-wrapper input-wrapper-inline justify-content-center">
                                <input class="form-control mb-4" type="text" name="order_num"
                                       placeholder="@lang('public.order_number_placeholder')" autocomplete="off" />
                                <button type="submit" class="btn btn-dark btn-rounded mb-4">@lang('public.track_order_button')
                                    <i class="w-icon-long-arrow-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!-- End of Page Content -->
    </main>
    <!-- End of Main -->

@endsection
