<div class="nk-wrap "> main header @s --> <div class="nk-header nk-header-fixed is-light">
        <div class="container-fluid">
            <div class="nk-header-wrap">
                <div class="nk-menu-trigger d-xl-none ml-n1">
                    <a href="#" class="nk-nav-toggle nk-quick-nav-icon" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
                </div>
                <div class="nk-header-brand d-xl-none">
                    <a href="{{route('admin.dashboard')}}" class="logo-link">
                        <img class="logo-light logo-img" src="{{asset('assets/admin_logo1.png')}}" srcset="{{asset('assets/admin_logo1.png')}} 2x" alt="logo">
                        <img class="logo-dark logo-img" src="{{asset('assets/admin_logo1.png')}}" srcset="{{asset('assets/admin_logo1.png')}} 2x" alt="logo-dark">
                    </a>
                    <style>
                        .logo-container {
                            position: relative;
                            height: 100px;
                        }

                        .logo {
                            width: 150px;
                            margin-top: 20px;
                            height: auto;
                            position: relative;
                            top: 50%;
                            left: 50%;
                            transform: translate(-50%, -50%);
                        }
                    </style>
                </div><!-- .nk-header-brand -->
                <div class="nk-header-tools">
                    <ul class="nk-quick-nav">
                        {{-- <form method="post" action="{{route('admin.cacheClear')}}">
                            @csrf
                            <div class="nk-header-search ms-3 ms-xl-0 d-mb-flex hide-mb-xs">
                                <button type="submit" class="btn btn-outline-info">Clear Cache</button>
                            </div><!-- .nk-header-news -->
                        </form> --}}
                        <li class="">
                            <a href="{{route('home')}}" class=" nk-quick-nav-icon" >
                                <div class="icon-status icon-status-na"><em class="icon ni ni-globe"></em></div>
                            </a>
                        </li>
                        <li class="dropdown user-dropdown">
                            <a href="#" class="dropdown-toggle mr-n1" data-toggle="dropdown">
                                <div class="user-toggle">
                                    <div class="user-avatar sm">
                                        <img src="{{asset('images/profile/'.auth()->user()->avatar)}}">
                                    </div>
                                    <div class="user-info d-none d-xl-block">
                                        @if(auth()->user()->role_as == 'admin')
                                        <div class="user-status user-status-active">Administator</div>
                                        @elseif(auth()->user()->role_as == 'vendor')
                                            <div class="user-status user-status-active">Vendor</div>
                                        @elseif(auth()->user()->role_as == 'customer')
                                            <div class="user-status user-status-active">Customer</div>
                                        @elseif(auth()->user()->role_as == 'manager')
                                            <div class="user-status user-status-active">Manager</div>
                                        @endif
                                        <div class="user-name dropdown-indicator">{{ Auth::user()->name }}</div>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
                                <div class="dropdown-inner user-card-wrap bg-lighter d-none d-md-block">
                                    <div class="user-card">
                                        <div class="user-avatar">
                                            <img src="{{asset('images/profile/'.auth()->user()->avatar)}}">
                                        </div>
                                        <div class="user-info">
                                            <span class="lead-text">{{ Auth::user()->name }}</span>
                                            <span class="sub-text">{{ Auth::user()->email }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="dropdown-inner">
                                    <ul class="link-list">
                                        <li><a href="{{route('admin.view.profile')}}"><em class="icon ni ni-user-alt"></em><span>View Profile</span></a></li>
                                        {{-- <li><a class="dark-switch" id="darkSwitch" href=""><em class="icon ni ni-moon"></em><span>Dark Mode</span></a></li> --}}
                                    </ul>
                                </div>
                                <div class="dropdown-inner">
                                    <ul class="link-list">
                                        <li>
                                            <a class="" href="{{ route('logout') }}"
                                               onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                                <em class="icon ni ni-signout"></em><span>Sign out</span>
                                            </a>

                                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                @csrf
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div><!-- .nk-header-wrap -->
        </div><!-- .container-fliud -->
    </div>
    <!-- main header @e
