@extends('front.layouts.master')
@section('content')
    <!-- start page header -->
    <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
        <img class="bg-image" src="{{ asset('front/assets/images/testimonilabg.webp') }}" alt="Blog Image">
        <div class="container overlay-content py-5">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-10">
                    <!-- start section header -->
                    <div class="section-header text-center" data-aos="fade-down">
                        <!-- start description -->
                        <div class="bg-primary d-inline-block fs-14 mb-3 px-4 py-2 rounded-5 sub-title text-uppercase">
                            Blog</div>
                        <!-- end /. section header sub title -->
                        <!-- start section header -->
                        <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Blog</h2>
                        <!-- end /. section header title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Erfahre, wie du mit Foodsharing aktiv gegen Lebensmittelverschwendung vorgehst und einen Beitrag zum Klimaschutz leistest.</div>
                        <!-- end /. section header sub title -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
        </div>
    </section>
    <!-- end /. page header -->

    <!-- start blog content -->
    <div class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="cs-content">
                        <h1 class="bd-title">Foodsharing: So rettest du Lebensmittel & schützt das Klima</h1>
                        <p>Klimakleber sorgen für Schlagzeilen. Doch während sie Straßen blockieren, gibt es Menschen, die leise und effektiv das Klima schützen: Foodsharer.</p>

                        <h2>Was ist Foodsharing?</h2>
                        <p>Foodsharing ist eine Bewegung gegen Lebensmittelverschwendung. Über Online-Plattformen wie Justyfood und lokale Initiativen werden überschüssige Lebensmittel von Privatpersonen, Geschäften und Restaurants kostenlos weitergegeben.</p>

                        <h2>Foodsharing: Dein Beitrag zum Klimaschutz</h2>
                        <p>Wusstest du, dass Lebensmittelverschwendung massiv zum Klimawandel beiträgt? Foodsharing wirkt dem entgegen:</p>
                        <ul class="list-checked mb-9 mb-md-10">
                            <li><strong>Weniger Treibhausgase:</strong> Die Produktion von Lebensmitteln verursacht Unmengen an Treibhausgasen. Foodsharing vermeidet diese Emissionen.</li>
                            <li><strong>Ressourcenschonung:</strong> Wasser, Energie, Land – alles wertvolle Ressourcen, die bei der Lebensmittelproduktion verbraucht werden. Foodsharing schont sie.</li>
                            <li><strong>Weniger Müll:</strong> Weniger Lebensmittel im Müll bedeuten weniger Methanemissionen auf Deponien.</li>
                        </ul>

                        <h2>Foodsharing vs. Klimakleber: Der bessere Weg?</h2>
                        <p>Klimakleber wollen Aufmerksamkeit erregen – keine Frage. Ihre Methoden sind aber umstritten. Foodsharing bietet einen konstruktiven Ansatz:</p>
                        <ul class="list-checked mb-9 mb-md-10">
                            <li><strong>Direkte Wirkung:</strong> Foodsharing reduziert die Lebensmittelverschwendung und schützt so direkt das Klima.</li>
                            <li><strong>Mehr Akzeptanz:</strong> Foodsharing ist positiv besetzt und wird von vielen unterstützt.</li>
                            <li><strong>Gemeinschaft:</strong> Foodsharing bringt Menschen zusammen und stärkt den Zusammenhalt.</li>
                        </ul>

                        <h2>Fazit</h2>
                        <p>Foodsharing ist effektiver Klimaschutz. Mach mit und werde Teil der Bewegung! Rette Lebensmittel, schütze die Umwelt und stärke deine Community.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. blog content -->
@endsection
