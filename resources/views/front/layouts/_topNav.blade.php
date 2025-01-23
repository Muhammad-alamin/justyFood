<!-- start navbar -->
<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand m-0" href="{{ route('home') }}">
            <span class="logo-container">
                <img class="logo-white" src="{{ asset('front/assets/images/logodark.png') }}" alt="">
                <img class="logo-dark" src="{{ asset('front/assets/images/logowhite.png') }}" alt="">
            </span>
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
            <!-- start button -->
            @if (Route::has('login'))
                @auth()
                    @if (auth()->user()->role_as == 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="d-flex align-items-center justify-content-center p-0 btn-user" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                            data-bs-title="Admin-Dashboard">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house-add" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h4a.5.5 0 1 0 0-1h-4a.5.5 0 0 1-.5-.5V7.207l5-5 6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z">
                                </path>
                                <path
                                    d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0m-3.5-2a.5.5 0 0 0-.5.5v1h-1a.5.5 0 0 0 0 1h1v1a.5.5 0 1 0 1 0v-1h1a.5.5 0 1 0 0-1h-1v-1a.5.5 0 0 0-.5-.5">
                                </path>
                            </svg>
                        </a>
                    @elseif (auth()->user()->role_as == 'vendor')
                        <a href="{{ route('vendor.dashboard') }}"
                            class="d-flex align-items-center justify-content-center p-0 btn-user" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                            data-bs-title="Verkäufer-Dashboard">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house-add" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h4a.5.5 0 1 0 0-1h-4a.5.5 0 0 1-.5-.5V7.207l5-5 6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z">
                                </path>
                                <path
                                    d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0m-3.5-2a.5.5 0 0 0-.5.5v1h-1a.5.5 0 0 0 0 1h1v1a.5.5 0 1 0 1 0v-1h1a.5.5 0 1 0 0-1h-1v-1a.5.5 0 0 0-.5-.5">
                                </path>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard', \Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id)) }}"
                            class="d-flex align-items-center justify-content-center p-0 btn-user" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" data-bs-custom-class="custom-tooltip" data-bs-title="Dashboard">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house-add" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h4a.5.5 0 1 0 0-1h-4a.5.5 0 0 1-.5-.5V7.207l5-5 6.646 6.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293z">
                                </path>
                                <path
                                    d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0m-3.5-2a.5.5 0 0 0-.5.5v1h-1a.5.5 0 0 0 0 1h1v1a.5.5 0 1 0 1 0v-1h1a.5.5 0 1 0 0-1h-1v-1a.5.5 0 0 0-.5-.5">
                                </path>
                            </svg>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="d-flex align-items-center justify-content-center p-0 btn-user"
                        data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                        data-bs-title="Anmelden">
                        <i class="fa-solid fa-user-plus"></i>
                    </a>
                @endauth
            @endif
            <!-- end /. button -->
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
                <a href="signin.html" class="btn btn-primary d-flex gap-2 hstack justify-content-center rounded-3">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-plus-circle" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
                        <path
                            d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z" />
                    </svg>
                    <div class="vr d-none d-sm-inline-block"></div>
                    <span>Angebot hinzufügen</span>
                </a>
                <!-- end /. button -->
            </div>
        </div>
    </div>
</nav>
<!-- end /. navbar -->
