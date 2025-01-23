@extends('front.layouts.master')

@section('content')
    <!-- start page header -->
    <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
        <img class="bg-image" src="{{ asset('front/assets/images/contactusbanner.png') }}" alt="Bild">
        <div class="container overlay-content py-5">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6 col-lg-6">
                    <!-- start section header -->
                    <div class="section-header" data-aos="fade-down">
                        <!-- start description -->
                        <div class="bg-primary d-inline-block fs-14 mb-3 px-4 py-2 rounded-5 sub-title text-uppercase">Kontaktieren Sie uns</div>
                        <!-- end /. section header sub title -->
                        <!-- start section header -->
                        <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Haben Sie Fragen?<br>
                            <span class="font-caveat text-white">Lassen Sie es uns wissen!</span>
                        </h2>
                        <!-- end /. section header title -->
                        <p class="mb-0">Es ist eine alte Tatsache, dass ein Leser vom lesbaren Inhalt einer Seite abgelenkt wird, wenn er sich das Layout ansieht. Der springende Punkt bei der Verwendung von Lorem Ipsum ist, dass es eine mehr oder weniger normale Verteilung von Buchstaben aufweist, im Gegensatz zur Verwendung von "Inhalt hier, Inhalt hier", wodurch es wie lesbares Englisch aussieht.</p>
                    </div>
                    <!-- end /. section header -->
                </div>
                <div class="col-md-5 col-lg-4">
                    <h5 class="fw-bold mb-4">Allgemeiner Kontakt</h5>
                    <div class="mb-5">
                        <div>1123 Fiktive Str., San Francisco<br class="d-none d-xxl-block">, CA 94103</div>
                        <div class="mt-4">
                            <a class="d-block fw-medium mb-1" href="#">
                                <i class="fa-solid fa-phone me-2"></i><span>(123) 456-7890</span>
                            </a>
                            <a class="email-link d-block fw-medium" href="#">
                                <i class="fa-solid fa-envelope me-2"></i>
                                hallo@justyfood.de
                            </a>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-4">Folgen Sie uns</h5>
                    <div class="d-flex gap-3">
                        <a href="javascript:void(0)" class="fb d-flex align-items-center justify-content-center fs-19 rounded mr-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="javascript:void(0)" class="tw d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="javascript:void(0)" class="ins d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-instagram"></i></a>
                        <a href="javascript:void(0)" class="pr d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                        <a href="javascript:void(0)" class="li d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end /. page header -->
    <div class="py-5 bg-light mx-3 rounded-4 my-3">
        <div class="container py-5">
            <div class="row justify-content-between">
                <div class="col-md-6 col-xl-5">
                    <h3 class="h1 mb-4 font-caveat text-primary">Meine Kontaktdaten</h3>
                    <!-- Start Form Group -->
                    <form action="{{ route('front.contactus.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="required fw-medium mb-2">Vollständiger Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="David Hall" required>
                        </div>
                        <div class="mb-4">
                            <label class="required fw-medium mb-2">Ihre E-Mail</label>
                            <input type="email" name="customer_email" class="form-control" placeholder="hallo@email.com" required>
                        </div>
                </div>
                <div class="col-md-6 col-xl-5">
                    <h3 class="h1 mb-4 font-caveat text-primary">Meine Nachricht</h3>
                    <div class="mb-4">
                        <label class="required fw-medium mb-2">Ihre Kommentare</label>
                        <textarea name="description" class="form-control" rows="7" placeholder="Sagen Sie uns, womit wir Ihnen helfen können!" required></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="authorize_data" value="1" id="flexCheckDefault" required>
                        <label class="form-check-label" for="flexCheckDefault">
                            JA, ICH GENEHMIGE DIE VERWENDUNG MEINER PERSÖNLICHEN DATEN GEMÄSS DER AUF DER WEBSITE BESCHRIEBENEN DATENSCHUTZRICHTLINIE.
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2 mt-4">
                        <span>Nachricht senden</span>
                        <span class="vr"></span>
                        <i class="fa-arrow-right fa-solid fs-14"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
