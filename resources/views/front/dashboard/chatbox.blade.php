@extends('front.dashboard.layouts.master')
@section('content')
<style>
    /* Default styling for larger screens */
    .body-content {
        width: 950px !important;
    }

    /* Specific width for 425px screens */
    @media (max-width: 425px) and (min-width: 376px) {
        .body-content {
            width: 425px !important;
        }
    }

    /* Specific width for 375px screens */
    @media (max-width: 375px) and (min-width: 321px) {
        .body-content {
            width: 375px !important;
        }
    }

    /* Specific width for 320px screens */
    @media (max-width: 320px) {
        .body-content {
            width: 320px !important;
        }
    }

    /* Tablet screens (768px to 1024px) */
    @media (max-width: 1024px) and (min-width: 426px) {
        .body-content {
            width: 700px !important;
        }
    }
</style>

    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <div class="chat-container m-0 overflow-hidden position-relative rounded-4 row">
                @include('Chatify::layouts.headLinks')
                <div class="messenger">
                    {{-- ----------------------Benutzer-/Gruppenlisten-Seite---------------------- --}}
                    <div class="messenger-listView {{ !!$id ? 'conversation-active' : '' }}">
                        {{-- Kopfzeile und Suchleiste --}}
                        <div class="m-header">
                            <nav>
                                <a href="#"><i class="fas fa-inbox"></i> <span
                                        class="messenger-headTitle">NACHRICHTEN</span> </a>
                                {{-- Kopfzeilen-Buttons --}}
                                <nav class="m-header-right">
                                    <a href="#"><i class="fas fa-cog settings-btn"></i></a>
                                    <a href="#" class="listView-x"><i class="fas fa-times"></i></a>
                                </nav>
                            </nav>
                            {{-- Suchfeld --}}
                            <input type="text" class="messenger-search" placeholder="Suchen" />
                            {{-- Tabs --}}
                            {{-- <div class="messenger-listView-tabs">
                            <a href="#" class="active-tab" data-view="users">
                                <span class="far fa-user"></span> Kontakte</a>
                        </div> --}}
                        </div>
                        {{-- Tabs und Listen --}}
                        <div class="m-body contacts-container">
                            {{-- Listen [Benutzer/Gruppe] --}}
                            {{-- ---------------- [ Benutzer-Tab ] ---------------- --}}
                            <div class="show messenger-tab users-tab app-scroll" data-view="users">
                                {{-- Favoriten --}}
                                <div class="favorites-section">
                                    <p class="messenger-title"><span>Favoriten</span></p>
                                    <div class="messenger-favorites app-scroll-hidden"></div>
                                </div>
                                {{-- Gespeicherte Nachrichten --}}
                                <p class="messenger-title"><span>Ihr Bereich</span></p>
                                {!! view('Chatify::layouts.listItem', ['get' => 'saved']) !!}
                                {{-- Kontakte --}}
                                <p class="messenger-title"><span>Alle Nachrichten</span></p>
                                <div class="listOfContacts"
                                    style="width: 100%;height: calc(100% - 272px);position: relative;"></div>
                            </div>
                            {{-- ---------------- [ Such-Tab ] ---------------- --}}
                            <div class="messenger-tab search-tab app-scroll" data-view="search">
                                {{-- Einträge --}}
                                <p class="messenger-title"><span>Suchen</span></p>
                                <div class="search-records">
                                    <p class="message-hint center-el"><span>Zum Suchen tippen..</span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ----------------------Nachrichtenseite---------------------- --}}
                    <div class="messenger-messagingView">
                        {{-- Kopfzeile [Gesprächsname] und Buttons --}}
                        <div class="m-header m-header-messaging">
                            <nav class="chatify-d-flex chatify-justify-content-between chatify-align-items-center">
                                {{-- Kopfzeilen-Zurück-Button, Avatar und Benutzername --}}
                                <div class="chatify-d-flex chatify-justify-content-between chatify-align-items-center">
                                    <a href="#" class="show-listView"><i class="fas fa-arrow-left"></i></a>
                                    <div class="avatar av-s header-avatar"
                                        style="margin: 0px 10px; margin-top: -5px; margin-bottom: -5px;">
                                    </div>
                                    <a href="#" class="user-name">{{ config('chatify.name') }}</a>
                                </div>
                                {{-- Kopfzeilen-Buttons --}}
                                <nav class="m-header-right">
                                    <a href="#" class="add-to-favorite"><i class="fas fa-star"></i></a>
                                    <a href="/"><i class="fas fa-home"></i></a>
                                    <a href="#" class="show-infoSide"><i class="fas fa-info-circle"></i></a>
                                </nav>
                            </nav>
                            {{-- Internetverbindung --}}
                            <div class="internet-connection">
                                <span class="ic-connected">Verbunden</span>
                                <span class="ic-connecting">Verbindet...</span>
                                <span class="ic-noInternet">Keine Internetverbindung</span>
                            </div>
                        </div>

                        {{-- Nachrichtenbereich --}}
                        <div class="m-body messages-container app-scroll">
                            <div class="messages">
                                <p class="message-hint center-el"><span>Bitte wählen Sie einen Chat aus, um Nachrichten zu senden</span></p>
                            </div>
                            {{-- Eingabeanzeige --}}
                            <div class="typing-indicator">
                                <div class="message-card typing">
                                    <div class="message">
                                        <span class="typing-dots">
                                            <span class="dot dot-1"></span>
                                            <span class="dot dot-2"></span>
                                            <span class="dot dot-3"></span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- Nachricht senden Formular --}}
                        @include('Chatify::layouts.sendForm')
                    </div>
                    {{-- ---------------------- Info-Seite ---------------------- --}}
                    <div class="messenger-infoView app-scroll">
                        {{-- Navigationsaktionen --}}
                        <nav>
                            <p>Benutzerdetails</p>
                            <a href="#"><i class="fas fa-times"></i></a>
                        </nav>
                        {!! view('Chatify::layouts.info')->render() !!}
                    </div>
                </div>
                @include('Chatify::layouts.modals')
                @include('Chatify::layouts.footerLinks')
                <div class="chat-overlay"></div>
            </div><!--/.Chat-Container-->
        </div>
    </div>
    <!--/.Body-Inhalt-->
@endsection
