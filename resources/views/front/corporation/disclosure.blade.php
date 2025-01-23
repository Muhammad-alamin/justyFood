@extends('front.layouts.master')
@section('content')
    <!-- start page header -->
    <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
        <img class="bg-image" src="{{ asset('front/assets/images/testimonilabg.webp') }}" alt="Disclosure Image">
        <div class="container overlay-content py-5">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-10">
                    <!-- start section header -->
                    <div class="section-header text-center" data-aos="fade-down">
                        <!-- start description -->
                        <div class="bg-primary d-inline-block fs-14 mb-3 px-4 py-2 rounded-5 sub-title text-uppercase">
                            Impressum</div>
                        <!-- end /. section header sub title -->
                        <!-- start section header -->
                        <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Rechtliche Hinweise</h2>
                        <!-- end /. section header title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Hier finden Sie alle notwendigen rechtlichen und regulatorischen Informationen zu unserer Plattform.</div>
                        <!-- end /. section header sub title -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
        </div>
    </section>
    <!-- end /. page header -->

    <!-- start disclosure -->
    <div class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="cs-content">
                        <h1 class="bd-title">Impressum</h1>
                        <h2>Angaben gemäß § 5 TMG:</h2>
                        <p><strong>Justyfood UG (haftungsbeschränkt)</strong><br>
                            Praterstraße 28<br>
                            90429 Nürnberg<br>
                            Vertreten durch: Osman Alpaslan</p>

                        <h2>Kontakt:</h2>
                        <p>E-Mail: <a href="mailto:hello@justyfood.de">hello@justyfood.de</a><br>
                            Website: <a href="https://www.justyfood.de" target="_blank">https://www.justyfood.de</a></p>

                        <h2>Registereintrag:</h2>
                        <p>Eintragung im Handelsregister.<br>
                            Registergericht: Amtsgericht Nürnberg<br>
                            Registernummer: HRB 43428</p>

                        <h2>Umsatzsteuer-ID:</h2>
                        <p>Umsatzsteuer-Identifikationsnummer gemäß §27 a Umsatzsteuergesetz:<br>
                            <strong>DE369457756</strong></p>

                        <h2>Verantwortlich für den Inhalt nach § 55 Abs. 2 RStV:</h2>
                        <p>Osman Alpaslan<br>
                            Praterstraße 28<br>
                            90429 Nürnberg</p>

                        <h2>Hinweise zur Plattformnutzung:</h2>
                        <p>Justyfood ist eine Plattform, die private Nutzer und gewerbliche Anbieter zum Teilen und zum kostengünstigen Erwerb von Lebensmitteln verbindet. Die Nutzung der Plattform erfolgt auf eigene Verantwortung. Justyfood übernimmt keine Haftung für die Qualität, die Herkunft oder die Unbedenklichkeit der angebotenen Lebensmittel.</p>

                        <h2>Streitschlichtung:</h2>
                        <p>Die Europäische Kommission stellt eine Plattform zur Online-Streitbeilegung (OS) bereit: <a href="https://ec.europa.eu/consumers/odr" target="_blank">https://ec.europa.eu/consumers/odr</a>. <br>
                            Unsere E-Mail-Adresse finden Sie oben im Impressum.</p>
                        <p>Wir sind nicht bereit oder verpflichtet, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. disclosure -->
@endsection
