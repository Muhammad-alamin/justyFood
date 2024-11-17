<head>
    <?php
        $mainPageSeo = DB::table('home_page_seos')->first();
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

    @if (isset($mainPageSeo->mainpage_seo_description))
    <meta name="description" content="{{ $mainPageSeo->mainpage_seo_description }}@hasSection('description') - @yield('description') @endif">
    @else
    <meta name="description" content="@hasSection('description') @yield('description') @endif">
    @endif
    @if (isset($mainPageSeo->mainpage_seo_keywords))
    <meta name="keywords" content="{{ $mainPageSeo->mainpage_seo_keywords }}@hasSection('keywords') - @yield('keywords') @endif">
    @else
    <meta name="keywords" content="@hasSection('keywords') @yield('keywords') @endif">
    @endif
    <meta name="author" content="">

    @if (isset($mainPageSeo->mainpage_seo_title))
    <title>{{ $mainPageSeo->mainpage_seo_title }}@hasSection('title') - @yield('title') @endif</title>
    @else
    <title>@hasSection('title') @yield('title') @endif</title>
    @endif

    <meta name="author" content="Amogusto Ecommerce Marketplace">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/favicon.png') }}">

    <!-- Preload Fonts -->
    <link rel="preload" href="{{asset('front/assets/vendor/fontawesome-free/webfonts/fa-regular-400.woff2')}}" as="font" type="font/woff2"
          crossorigin="anonymous">
    <link rel="preload" href="{{asset('front/assets/vendor/fontawesome-free/webfonts/fa-solid-900.woff2')}}" as="font" type="font/woff2"
          crossorigin="anonymous">
    <link rel="preload" href="{{asset('front/assets/vendor/fontawesome-free/webfonts/fa-brands-400.woff2')}}" as="font" type="font/woff2"
          crossorigin="anonymous">
    <link rel="preload" href="{{asset('front/assets/fonts/wolmart87d5.woff?png09e')}}" as="font" type="font/woff" crossorigin="anonymous">

    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-2MX56WD75M"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-2MX56WD75M');
    </script>

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5QLZLMJW');</script>
    <!-- End Google Tag Manager -->

    <!-- WebFont Loader -->
    <script>
        WebFontConfig = {
            google: { families: ['Poppins:400,500,600,700'] }
        };
        (function(d) {
            var wf = d.createElement('script'), s = d.scripts[0];
            wf.src = '{{ asset('front/assets/js/webfont.js') }}';
            wf.async = true;
            s.parentNode.insertBefore(wf, s);
        })(document);
    </script>

    <!-- Vendor CSS -->
    <link rel="stylesheet" href="{{ asset('front/assets/vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/vendor/swiper/swiper-bundle.min.css') }}">

    <!-- Plugin CSS -->
    <link rel="stylesheet" href="{{ asset('front/assets/vendor/magnific-popup/magnific-popup.min.css') }}">

    <!-- Default CSS -->
    <link rel="stylesheet" href="{{ asset('front/assets/css/demo1.min.css') }}">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('front/assets/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/TimeCircles.css') }}">
    <link rel="stylesheet" href="{{ asset('front/assets/css/readme.css') }}">
    <link rel="stylesheet" href="https://cdn.bootcss.com/toastr.js/latest/css/toastr.min.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- jQuery Modal -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css">

    <!-- Inline JavaScript -->
    <script>
        var PRODUCT_IMAGE = "{{ asset('images/products/') }}";
        var cartRoute = "{{ route('Cart') }}";
        var homeRoute = "{{ route('Home') }}";
        var checkoutRoute = "{{ route('checkout') }}";
        var public = {
            your_cart_is_empty: "@lang('public.your_cart_is_empty')",
            continue_shopping: "@lang('public.continue_shopping')",
            subtotal: "@lang('public.subtotal')",
            view_cart: "@lang('public.view_cart')",
            checkout: "@lang('public.checkout')"
        };
    </script>

    <!-- Custom JS -->
    <script src="{{ asset('front/assets/js/custom.js') }}"></script>
</head>
