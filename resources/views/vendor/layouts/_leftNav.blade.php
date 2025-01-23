<!-- sidebar @s -->
<div class="nk-sidebar nk-sidebar-fixed is-light " data-content="sidebarMenu">
    <div class="nk-sidebar-element nk-sidebar-head">
        <br>
        <div class="nk-sidebar-brand">
            <a href="javascript:void(0)" class="logo-link nk-sidebar-logo">
                <div class="logo-container">
                    <img  class="logo-dark" src="{{ asset('front/assets/images/logowhite.png') }}" data-logo="{{ asset('front/assets/images/logowhite.png') }}" alt="Light Logo">
                    <img  class="logo-white d-none" src="{{ asset('front/assets/images/logodark.png') }}" data-logo="{{ asset('front/assets/images/logodark.png') }}" alt="Dark Logo">
                 </div>
            </a>
        </div>
        <div class="nk-menu-trigger mr-n2">
            <a href="#" class="nk-nav-toggle nk-quick-nav-icon d-xl-none" data-target="sidebarMenu"><em class="icon ni ni-arrow-left"></em></a>
            <a href="#" class="nk-nav-compact nk-quick-nav-icon d-none d-xl-inline-flex" data-target="sidebarMenu"><em class="icon ni ni-menu"></em></a>
        </div>
    </div><!-- .nk-sidebar-element -->
    <div class="nk-sidebar-element">
        <div class="nk-sidebar-content">
            <div class="nk-sidebar-menu" data-simplebar>
                <ul class="nk-menu">
                    <li class="nk-menu-item">
                        <a href="{{route('vendor.dashboard')}}" class="nk-menu-link" @if(request()->routeIs('admin.dashboard')) active @endif>
                            <span class="nk-menu-icon"><em class="icon ni ni-dashboard-fill"></em></span>
                            <span class="nk-menu-text">Dashboard</span>
                        </a>
                    </li><!-- .nk-menu-item -->
                    {{-- <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-layers-fill"></em></span>
                            <span class="nk-menu-text">Shop</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('brand.create')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Shop erstellen</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('brand.index')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Shop-Liste</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item --> --}}

                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-package-fill"></em></span>
                            <span class="nk-menu-text">Lebensmittelangebot</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('products.create')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Lebensmittel hinzufügen</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('products.index')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Lebensmittelliste</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->

                    {{-- <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-package-fill"></em></span>
                            <span class="nk-menu-text">Service</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.service.create')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Service hinzufügen</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.service.index')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Service-Liste</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item --> --}}

                    {{-- <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-note-add-fill"></em></span>
                            <span class="nk-menu-text">Kampagne</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.campaign.list')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Kampagnenliste</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.campaign.allProduct')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Produktliste</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('campaign.product.list')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Kampagnenproduktliste</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item --> --}}
                    {{-- <li class="nk-menu-item">
                        <a href="{{ URL('/chatify')}}" target="_blank" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-chat-fill"></em></span>
                            <span class="nk-menu-text">Chat Box</span>
                        </a>
                    </li> --}}
                    <li class="nk-menu-item">
                        <a href="{{route('stock.product')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-folder-fill"></em></span>
                            <span class="nk-menu-text">Bestandsverwaltung</span>
                        </a>
                    </li>

                    <li class="nk-menu-item">
                        <a href="{{route('vendor.order.index')}}" class="nk-menu-link">
                            <span class="nk-menu-icon"><em class="icon ni ni-bag-fill"></em></span>
                            <span class="nk-menu-text">Bestellungen</span>
                        </a>
                    </li>

                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-report-fill"></em></span>
                            <span class="nk-menu-text">Verkaufsbericht</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.daily.report')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Tagesbericht</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.monthly.report')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Monatsbericht</span>
                                </a>
                            </li>
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.yearly.report')}}" class="nk-menu-link">
                                    <span class="nk-menu-icon"></span>
                                    <span class="nk-menu-text">Jahresbericht</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->

                    <li class="nk-menu-item has-sub">
                        <a href="#" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="icon ni ni-wallet"></em></span>
                            <span class="nk-menu-text">Zahlung</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.payment.create')}}" class="nk-menu-link @if(request()->routeIs('vendor.payment.create'))  active @endif">
                                    <span class="nk-menu-text">Konto hinzufügen/bearbeiten</span>
                                </a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item -->

                    {{-- <li class="nk-menu-item has-sub">
                        <a href="javascript:void(0)" class="nk-menu-link nk-menu-toggle">
                            <span class="nk-menu-icon"><em class="ni ni-user-add-fill"></em></span>
                            <span class="nk-menu-text">Kontakt</span>
                        </a>
                        <ul class="nk-menu-sub">
                            <li class="nk-menu-item">
                                <a href="{{route('vendor.customerMessage')}}" class="nk-menu-link @if(request()->routeIs('vendor.customerMessage'))  active @endif"><span class="nk-menu-text">Kundennachrichten</span></a>
                            </li>
                        </ul><!-- .nk-menu-sub -->
                    </li><!-- .nk-menu-item --> --}}
                </ul><!-- .nk-menu -->
            </div><!-- .nk-sidebar-menu -->
        </div><!-- .nk-sidebar-content -->
    </div><!-- .nk-sidebar-element -->
</div>
<!-- sidebar @e -->
