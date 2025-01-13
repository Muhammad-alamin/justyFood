@extends('front.layouts.master')
@section('content')
    <!-- start page header -->
    <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
        <img class="bg-image" src="{{ asset('front/assets/images/testimonilabg.webp') }}" alt="FAQ Image">
        <div class="container overlay-content py-5">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-10">
                    <!-- start section header -->
                    <div class="section-header text-center" data-aos="fade-down">
                        <!-- start description -->
                        <div class="bg-primary d-inline-block fs-14 mb-3 px-4 py-2 rounded-5 sub-title text-uppercase">
                            FAQ</div>
                        <!-- end /. section header sub title -->
                        <!-- start section header -->
                        <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Frequently Asked Questions</h2>
                        <!-- end /. section header title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Antworten auf die häufigsten Fragen zu Justyfood.</div>
                        <!-- end /. section header sub title -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
        </div>
    </section>
    <!-- end /. page header -->

    <!-- start faq content -->
    <div class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="cs-content">
                        <h1 class="bd-title">Häufige Fragen zu Justyfood</h1>
                        <div class="accordion" id="faqAccordion">
                            <!-- FAQ Item 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        1. Was ist Justyfood?
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Justyfood ist eine Online-Plattform, die es ermöglicht, Lebensmittel zu teilen und zu retten. Private Nutzer (C2C) können überschüssige Lebensmittel kostenlos anbieten und abholen, während gewerbliche Anbieter (B2C) Lebensmittelreste kostengünstig verkaufen können.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        2. Wie funktioniert Justyfood?
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Registriere dich einfach auf unserer Plattform und erstelle ein Profil. Als privater Nutzer kannst du dann Angebote einstellen oder nach Lebensmitteln in deiner Nähe suchen. Als gewerblicher Anbieter kannst du nach der Registrierung und Auswahl eines Abonnements ebenfalls Angebote erstellen. Die Kontaktaufnahme und Abwicklung erfolgt direkt zwischen den Nutzern.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        3. Ist Justyfood kostenlos?
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Für private Nutzer ist die Nutzung von Justyfood komplett kostenlos. Gewerbliche Anbieter wählen ein kostenpflichtiges Abonnement gemäß unserer Preisliste.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        4. Welche Lebensmittel kann ich anbieten/abholen?
                                    </button>
                                </h2>
                                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Grundsätzlich können alle Lebensmittel angeboten werden, die noch genießbar sind. Achte jedoch darauf, dass die Lebensmittel den geltenden Hygienevorschriften entsprechen. Biete keine Lebensmittel an, die bereits verdorben sind.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 5 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingFive">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                        5. Wie erfolgt die Übergabe der Lebensmittel?
                                    </button>
                                </h2>
                                <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Die Übergabe der Lebensmittel wird zwischen den Nutzern individuell vereinbart. Dies kann z.B. eine persönliche Übergabe an einem vereinbarten Ort oder eine Abholung beim Anbieter sein.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 6 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSix">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                        6. Was passiert, wenn ich Lebensmittel anbiete, die nicht abgeholt werden?
                                    </button>
                                </h2>
                                <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Wir empfehlen, im Angebotstext anzugeben, was mit den Lebensmitteln geschehen soll, falls sie nicht abgeholt werden. So können andere Nutzer sie z.B. direkt beim Anbieter abholen oder du spendest sie an eine soziale Einrichtung.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 7 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSeven">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                        7. Welche Vorteile bietet Justyfood für gewerbliche Anbieter?
                                    </button>
                                </h2>
                                <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Justyfood bietet gewerblichen Anbietern die Möglichkeit, Lebensmittelüberschüsse zu reduzieren, neue Kunden zu gewinnen und einen Beitrag zur Nachhaltigkeit zu leisten.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 8 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingEight">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                        8. An wen kann ich mich wenden, wenn ich Fragen oder Probleme habe?
                                    </button>
                                </h2>
                                <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Unser Kundenservice steht dir bei Fragen und Problemen gerne zur Verfügung. Du erreichst uns per E-Mail unter hello@justyfood.de.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 9 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingNine">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                        9. Welche Daten werden von Justyfood erhoben?
                                    </button>
                                </h2>
                                <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Wir erheben nur die Daten, die für die Nutzung der Plattform notwendig sind, z.B. Name, E-Mail-Adresse und optional deine Adresse für die Umkreissuche. Details findest du in unserer Datenschutzerklärung.
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Item 10 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTen">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                                        10. Wie kann ich meinen Account löschen?
                                    </button>
                                </h2>
                                <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Du kannst deinen Account jederzeit in deinen Profileinstellungen löschen.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. faq content -->
@endsection
