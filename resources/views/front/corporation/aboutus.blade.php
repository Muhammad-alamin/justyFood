@extends('front.layouts.master')
@section('content')
        <!-- start page header -->
        <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
            <img class="bg-image" src="{{ asset('front/assets/images/testimonilabg.webp') }}" alt="Über uns Bild">
            <div class="container overlay-content py-5">
                <div class="row justify-content-center">
                    <div class="col-sm-10 col-md-10 col-lg-10">
                        <!-- start section header -->
                        <div class="section-header text-center" data-aos="fade-down">
                            <!-- start description -->
                            <div class="bg-primary d-inline-block fs-14 mb-3 px-4 py-2 rounded-5 sub-title text-uppercase">
                                Über Justyfood</div>
                            <!-- end /. section header sub title -->
                            <!-- start section header -->
                            <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Über uns</h2>
                            <!-- end /. section header title -->
                            <!-- start description -->
                            <div class="sub-title fs-16">Entdecken Sie, wer wir sind, unsere Geschichte und wie wir einen Unterschied in der Welt der Lebensmittelnachhaltigkeit machen.</div>
                            <!-- end /. section header sub title -->
                        </div>
                        <!-- end /. section header -->
                    </div>
                </div>
            </div>
        </section>
        <!-- end /. page header -->

    <!-- start about us -->
    <div class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="cs-content">
                        <h1 class="bd-title">Über Justyfood</h1>
                        <p>Justyfood ist mehr als nur eine Plattform – es ist unsere Mission, Lebensmittelverschwendung zu bekämpfen und einen Beitrag zu einer nachhaltigeren Welt zu leisten. Wir glauben, dass jeder Einzelne einen Unterschied machen kann, und wir bieten die Plattform, um dies zu ermöglichen.</p>

                        <h2>Unsere Geschichte</h2>
                        <p>Die Idee zu Justyfood entstand aus der einfachen Beobachtung, dass täglich Unmengen an Lebensmitteln im Müll landen, während gleichzeitig viele Menschen Schwierigkeiten haben, sich ausreichend zu ernähren. Wir wollten eine Lösung schaffen, die diese beiden Probleme angeht. So entstand Justyfood – eine Plattform, die Menschen verbindet und den bewussten Umgang mit Lebensmitteln fördert.</p>

                        <h2>Unser Team</h2>
                        <p>Wir sind ein junges, dynamisches Team mit einer gemeinsamen Leidenschaft: Lebensmittel retten und Menschen zusammenbringen. Unser Gründer, Osman Alpaslan, ist ein engagierter Unternehmer mit einer Vision für eine nachhaltigere Zukunft.</p>

                        <h2>Unsere Vision</h2>
                        <p>Wir träumen von einer Welt, in der Lebensmittel wertgeschätzt und nicht verschwendet werden. Mit Justyfood wollen wir einen Beitrag dazu leisten, indem wir:</p>
                        <ul class="list-checked mb-9 mb-md-10">
                            <li>Private Haushalte verbinden: Lebensmittel teilen statt wegwerfen.</li>
                            <li>Gewerblichen Anbietern eine Plattform bieten: Lebensmittelüberschüsse zu fairen Preisen anbieten.</li>
                            <li>Bewusstsein schaffen: Für einen verantwortungsvollen Umgang mit Lebensmitteln.</li>
                        </ul>

                        <h2>Mach mit!</h2>
                        <p>Werde Teil der Justyfood-Community und hilf uns, Lebensmittelverschwendung zu reduzieren. Gemeinsam können wir einen Unterschied machen!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. about us -->
@endsection
