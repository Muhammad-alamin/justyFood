@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">@lang('public.corporation')</h1>
                <h4 class="page-subtitle">Impressum</h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">@lang('public.home')</a></li>
                    <li>@lang('public.corporation')</li>
                    <li>Impressum</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content pt-2">
            <div class="container">
                <div class="tab tab-vertical row gutter-lg">
                    <ul class="nav nav-tabs mb-6" role="tablist">
                        <li class="link-item">
                            <a href="javascript:void(0)" class="active">@lang('public.terms_conditions')</a>
                        </li>
                        <li class="link-item">
                            <a href="javascript:void(0)" class="">@lang('public.returns')</a>
                        </li>
                        <li class="link-item">
                            <a href="javascript:void(0)" class="">@lang('public.shipping')</a>
                        </li>
                    </ul>

                    <div class="tab-content mb-6">
                        <div class="tab-pane active in" id="account-dashboard">
                            <p class="mb-4">Prokauf Handels GmbH</p>
                            <p class="mb-4">Gustav Mahler Promenade 5</p>
                            <p class="mb-4">5020 Salzburg</p>
                            <p class="mb-4">Geschäftsführer: Erich Schuhmacher</p>
                            <p class="mb-4">+393333263488</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->
@endsection
