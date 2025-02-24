<!-- start navbar -->
<nav class="custom-navbar navbar navbar-expand-lg @if(request()->routeIs('home')) navbar-fixed navbar-transfarent @endif">
    <div class="container">
        <a class="navbar-brand m-0" href="{{ route('home') }}">
                <img class="logo-white" src="{{ asset('front/assets/images/logodark.png') }}" style="height: 48px !important;" alt="">
                <img class="logo-dark" src="{{ asset('front/assets/images/logowhite.png') }}" style="height: 48px !important;" alt="">
        </a>
        <style>
            .logo-container {
                display: inline-block;
                /* Ensures proper width adjustment */
                width: 190px;
                height: 53px;
            }

            .logo-container img {
                width: auto;
                /* Maintains the aspect ratio */
                height: 100%;
            }
        </style>
        <div class="d-flex order-lg-2">
            <!-- start button -->
            @if (\Illuminate\Support\Facades\Auth::check())
                @php
                    $wishlistCount = \App\Models\Wishlist::where('user_id', auth()->user()->id)->count();
                @endphp
                <a href="{{ route('customer.wishlist.index') }}"
                    class="d-flex align-items-center justify-content-center p-0 btn-user position-relative"
                    data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                    data-bs-title="Favorit">
                    <i class="fa-solid fa-heart"></i>
                    <span id="wishlist-count"
                        class="align-items-center bg-primary d-flex end-0 fs-11 justify-content-center nav-count position-absolute rounded-circle text-white wishlist-count">
                        {{ $wishlistCount }}
                    </span>
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="d-flex align-items-center justify-content-center p-0 btn-user position-relative"
                    data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                    data-bs-title="Favorit">
                    <i class="fa-solid fa-heart"></i>
                    <span id="wishlist-count"
                        class="align-items-center bg-primary d-flex end-0 fs-11 justify-content-center nav-count position-absolute rounded-circle text-white">0</span>
                </a>
            @endif

            <!-- end /. button -->
            @if (Route::has('login'))
                @auth()
                    <div class="nav-item dropdown" style="margin-top: 10px; margin-left: 5px;">
                        <a class="nav-link material-ripple"
                        href="#"  // Keep this as # for the dropdown to function on large screens
                        id="avatar-link"
                        data-bs-toggle="dropdown" aria-expanded="false">
                            @if (!empty(auth()->user()->avatar))
                                @if (auth()->user()->role_as == 'admin')
                                    <img src="{{ asset('storage/users-avatar/' . auth()->user()->avatar) }}" alt="" class="rounded-circle me-2" width="30" height="30">
                                @elseif (auth()->user()->role_as == 'vendor')
                                    <img src="{{ asset('storage/users-avatar/' . auth()->user()->avatar) }}" alt="" class="rounded-circle me-2" width="30" height="30">
                                @else
                                    <img src="{{ asset('storage/users-avatar/' . auth()->user()->avatar) }}" alt="r" class="rounded-circle me-2" width="30" height="30">
                                @endif
                            @else
                                <img src="{{ asset('storage/users-avatar/avatar.png') }}" alt="" class="rounded-circle me-2" width="30" height="30">
                            @endif
                        </a>
                        <ul class="dropdown-menu" id="dropdown-menu">
                            @if (auth()->user()->role_as == 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('category.create') }}">Category Create</a></li>
                                <li><a class="dropdown-item" href="{{ route('category.index') }}">Category List</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.parent-sub-category') }}">Parent Sub Category Create</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.parent-sub-category.list') }}">Parent Sub Category List</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.child-sub-category') }}">Child Sub Category Create</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.child-sub-category.list') }}">Child Sub Category List</a></li>
                                <li><a class="dropdown-item" href="{{ route('slider.create') }}">Slider Create</a></li>
                                <li><a class="dropdown-item" href="{{ route('slider.index') }}">Slider List</a></li>
                                <li><a class="dropdown-item" href="{{ route('brand-commission.create') }}">Set Commission</a></li>
                                <li><a class="dropdown-item" href="{{ route('brand-commission.index') }}">Commission List</a></li>
                                <li><a class="dropdown-item" href="{{ route('add-coupon') }}">Add Coupon</a></li>
                                <li><a class="dropdown-item" href="{{ route('view-coupons') }}">View Coupon</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.mainPage_seo.create') }}">Main Page Seo</a></li>
                                <li><a class="dropdown-item" href="{{ route('order.index') }}">Orders</a></li>
                                <li><a class="dropdown-item" href="{{ route('daily.report') }}">Daily Report</a></li>
                                <li><a class="dropdown-item" href="{{ route('monthly.report') }}">Monthly Report</a></li>
                                <li><a class="dropdown-item" href="{{ route('yearly.report') }}">Yearly Report</a></li>
                                <li><a class="dropdown-item" href="{{ route('withdraw.index') }}">Approved Payment ID</a></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Abmelden</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            @elseif (auth()->user()->role_as == 'vendor')
                            <li><a class="dropdown-item" href="{{ route('vendor.dashboard') }}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{ route('products.create') }}">Lebensmittel hinzufügen</a></li>
                            <li><a class="dropdown-item" href="{{ route('products.index') }}">Lebensmittelliste</a></li>
                            <li><a class="dropdown-item" href="{{ route('stock.product') }}">Bestandsverwaltung</a></li>
                            <li><a class="dropdown-item" href="{{ route('vendor.order.index') }}">Bestellungen</a></li>
                            <li><a class="dropdown-item" href="{{ route('vendor.daily.report') }}">Tagesbericht</a></li>
                            <li><a class="dropdown-item" href="{{ route('vendor.monthly.report') }}">Monatsbericht</a></li>
                            <li><a class="dropdown-item" href="{{ route('vendor.yearly.report') }}">Jahresbericht</a></li>
                            <li><a class="dropdown-item" href="{{ route('vendor.payment.create') }}">Konto hinzufügen/bearbeiten</a></li>
                            <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Abmelden</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            @else
                                <li><a class="dropdown-item" href="{{ route('customer.dashboard', \Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id)) }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('front.addlisting.create') }}">Angebot hinzufügen</a></li>
                                <li><a class="dropdown-item" href="{{ route('front.addlisting.index') }}">Liste der Angebote</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.order.index') }}">Bestellungen</a></li>
                                <li><a class="dropdown-item" href="{{ URL('/chatify/'.auth()->user()->id) }}">Nachricht</a></li>
                                <li><a class="dropdown-item" href="{{ route('your.ratings.index') }}">Dein Feedback</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.ratings.index') }}">Kundenfeedback</a></li>
                                <li><a class="dropdown-item" href="{{ route('customer.wishlist.index') }}">Wunschliste</a></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Abmelden</a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center p-0 btn-user"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                        data-bs-title="Anmelden">
                        <i class="fa-solid fa-user-plus"></i>
                    </a>
                @endauth
            @endif

            <style>
                /* Mobile-specific styles */
                @media (max-width: 768px) { /* Adjust the breakpoint as needed */
                    .nav-item {
                        /* Make sure the avatar link takes up the full space. This is important if the surrounding elements might otherwise restrict its size*/
                        display: block;  /* Or inline-block if you need inline behavior */
                    }

                    /* Ensure the link is clickable on mobile by making it a block-level element */
                    .nav-item a.nav-link {
                        display: block;
                        width: 100%;  /* Adjust width as needed */
                        height: 100%; /* Adjust height as needed */
                        /* padding: 0;    Reset padding to control appearance */
                        text-decoration: none; /* Remove underline */
                    }


                }
            </style>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const avatarLink = document.getElementById('avatar-link');

                    if (window.innerWidth <= 768) {
                        if (avatarLink.getAttribute('data-bs-toggle') !== null) {
                            avatarLink.removeAttribute('data-bs-toggle');
                        }

                        // Check if the user is authenticated before accessing role_as
                        @if(auth()->check())
                            avatarLink.href = @json(auth()->user()->role_as == 'admin' ? route('admin.dashboard')
                                                        : (auth()->user()->role_as == 'vendor' ? route('vendor.dashboard')
                                                            : route('customer.dashboard', \Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id))))
                        @else
                            avatarLink.href = "{{ route('login') }}"; // Or any default route for unauthenticated users
                        @endif
                    } else {
                        // Add back the dropdown functionality
                        avatarLink.setAttribute('data-bs-toggle', 'dropdown');
                        avatarLink.href = '#'; // or whatever default href you need for the dropdown to work
                    }
                });

                // Re-evaluate on window resize to handle tablet scenarios
                window.addEventListener('resize', function() {
                    const avatarLink = document.getElementById('avatar-link');

                    if (window.innerWidth <= 768) {
                        if (avatarLink.getAttribute('data-bs-toggle') !== null) {
                            avatarLink.removeAttribute('data-bs-toggle');
                        }

                        // Check if the user is authenticated before accessing role_as
                        @if(auth()->check())
                            avatarLink.href = @json(auth()->user()->role_as == 'admin' ? route('admin.dashboard')
                                                        : (auth()->user()->role_as == 'vendor' ? route('vendor.dashboard')
                                                            : route('customer.dashboard', \Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id))))
                        @else
                            avatarLink.href = "{{ route('login') }}"; // Or any default route for unauthenticated users
                        @endif
                    } else {
                        // Add back the dropdown functionality
                        avatarLink.setAttribute('data-bs-toggle', 'dropdown');
                        avatarLink.href = '#'; // or whatever default href you need for the dropdown to work
                    }
                });
            </script>
            <!-- start button -->
            <button type="button" id="themeToggleBtn"
                class="align-items-center bg-transparent border-0 btn-user d-flex justify-content-center p-0">
                <i class="fa-solid fa-moon"></i>
            </button>
            <!-- end /. button -->
            <!-- start button -->
            @if (auth()->check() && auth()->user()->role_as === 'vendor')
            <a href="{{ route('products.create') }}"
                class="btn btn-primary d-none d-sm-flex fw-medium gap-2 hstack rounded-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-plus-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                    <path
                        d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                </svg>
                <div class="vr d-none d-sm-inline-block"></div>
                <span class="d-none d-sm-inline-block">Angebot hinzufügen</span>
            </a>
            @elseif(auth()->check() && auth()->user()->role_as === 'admin')
            <a href="{{ route('front.addlisting.create') }}"
                class="btn btn-primary d-none d-sm-flex fw-medium gap-2 hstack rounded-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-plus-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                    <path
                        d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                </svg>
                <div class="vr d-none d-sm-inline-block"></div>
                <span class="d-none d-sm-inline-block">Angebot hinzufügen</span>
            </a>
            @else
            <a href="{{ route('front.addlisting.create') }}"
                class="btn btn-primary d-none d-sm-flex fw-medium gap-2 hstack rounded-5">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                    class="bi bi-plus-circle" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                    <path
                        d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                </svg>
                <div class="vr d-none d-sm-inline-block"></div>
                <span class="d-none d-sm-inline-block">Angebot hinzufügen</span>
            </a>
            @endif
            <!-- end /. button -->
            <!-- start navbar toggle button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Navigation umschalten">
                <span id="nav-icon" class="">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
            <!-- end /. navbar toggle button -->
        </div>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav m-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Startseite</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('seller.create') }}">Als Unternehmen registrieren</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('front.blog') }}">Blogs</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('front.aboutus') }}">Über uns</a>
                </li>
            </ul>
            <div class="d-sm-none">
                <!-- start button -->
                @if (auth()->check() && auth()->user()->role_as === 'vendor')
                <a href="{{ route('products.create') }}" class="btn btn-primary d-flex gap-2 hstack justify-content-center rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                        <path
                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                    </svg>
                    <div class="vr d-none d-sm-inline-block"></div>
                    <span>Angebot hinzufügen</span>
                </a>
                @elseif(auth()->check() && auth()->user()->role_as === 'admin')
                <a href="{{ route('front.addlisting.create') }}" class="btn btn-primary d-flex gap-2 hstack justify-content-center rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                        <path
                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                    </svg>
                    <div class="vr d-none d-sm-inline-block"></div>
                    <span>Angebot hinzufügen</span>
                </a>
                @else
                <a href="{{ route('front.addlisting.create') }}" class="btn btn-primary d-flex gap-2 hstack justify-content-center rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                        <path
                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                    </svg>
                    <div class="vr d-none d-sm-inline-block"></div>
                    <span>Angebot hinzufügen</span>
                </a>
                @endif
                <!-- end /. button -->
            </div>
        </div>
    </div>
</nav>
<!-- end /. navbar -->
