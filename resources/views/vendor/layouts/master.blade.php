
@include('vendor.layouts._head')

<body class="nk-body npc-general has-sidebar no-touch nk-nio-theme {{ session('theme') === 'dark' ? 'dark-mode' : 'light-mode' }}" theme="{{ session('theme') ?? 'light' }}">


<div class="nk-app-root">
    <!-- main @s -->
    <div class="nk-main ">
        @include('vendor.layouts._leftNav')
        <!-- wrap @s -->
        @include('vendor.layouts._topNav')


        @yield('content')

@include('vendor.layouts._footer')
        </div>
        <!-- wrap @e -->
    </div>
    <!-- main @e -->
</div>
<!-- app-root @e -->

@include('vendor.layouts._jsScript')
</body>

</html>

