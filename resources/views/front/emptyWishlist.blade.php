@extends('front.layouts.master')
@section('content')
    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title">@lang('public.wishlist')</h1>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav mb-2">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="demo1.html">@lang('public.home')</a></li>
                    <li>@lang('public.wishlist')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of Page Content -->
        <div class="page-content mb-10 pb-2">
            <div class="container">
                <div class="text-center" style="text-align: center; justify-items: center">
                    <h4 class="text-danger text-center font-size-lg">@lang('public.empty_wishlist')</h4>
                    <br>
                    <a class="button text-center btn btn-rounded btn-dark" href="{{route('front.shop')}}">@lang('public.continue_shopping')</a>
                </div>
            </div>
            <!-- End of Compare Table -->
        </div>
        <!-- End of Page Content -->
    </main>
    <!-- End of Main -->
@endsection
