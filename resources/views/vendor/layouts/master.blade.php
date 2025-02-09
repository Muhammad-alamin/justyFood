<!doctype html>
<html lang="en">

@include('vendor.layouts._head')

<body class="fixed sidebar-mini">
    <!-- Start preloader -->
    {{-- <!-- <div class="page-loader page-loader-active">
        <div class="page-loader-content">
            <div class="page-loader-logo">
                <img src="assets/dist/img/logo.png" alt="Logo">
            </div>
            <div class="page-loader-progress">
                <div class="page-loader-bar"></div>
                <div class="page-loader-percent">0%</div>
            </div>
        </div>
    </div> --> --}}
    <!-- End /. preloader -->
    <div class="wrapper">
        @include('vendor.layouts._leftNav')
        <!-- Page Content  -->
        <div class="content-wrapper">
            <div class="main-content">
                @include('vendor.layouts._topNav')
                <!-- End /. navbar -->
                @yield('content')

            </div>
            <!--/.main content-->
            @include('vendor.layouts._footer')
            <div class="overlay"></div>
        </div>
        <!--/.wrapper-->
    </div>
    @include('vendor.layouts._jsScript')
    {{-- {!! Toastr::message() !!} --}}

</body>

</html>
