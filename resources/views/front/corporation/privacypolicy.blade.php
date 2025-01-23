@extends('front.layouts.master')
@section('content')
    <!-- start page header -->
    <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
        <img class="bg-image" src="{{ asset('front/assets/images/testimonilabg.webp') }}" alt="Privacy Policy Image">
        <div class="container overlay-content py-5">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-10">
                    <!-- start section header -->
                    <div class="section-header text-center" data-aos="fade-down">
                        <!-- start description -->
                        <div class="bg-primary d-inline-block fs-14 mb-3 px-4 py-2 rounded-5 sub-title text-uppercase">
                            Datenschutzerklärung</div>
                        <!-- end /. section header sub title -->
                        <!-- start section header -->
                        <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Datenschutzrichtlinie</h2>
                        <!-- end /. section header title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Der Schutz Ihrer persönlichen Daten ist uns sehr wichtig. Erfahren Sie mehr über unsere Datenverarbeitungspraktiken weiter unten.</div>
                        <!-- end /. section header sub title -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
        </div>
    </section>
    <!-- end /. page header -->

    <!-- start privacy policy -->
    <div class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="cs-content">
                        <h1 class="bd-title">Datenschutzerklärung</h1>
                        <h2>1. Einleitung</h2>
                        <p>Der Schutz deiner persönlichen Daten ist uns bei Justyfood sehr wichtig. Mit dieser
                            Datenschutzerklärung informieren wir dich darüber, welche Daten wir bei der Nutzung unserer
                            Plattform erheben, wie wir diese Daten verwenden und welche Rechte du in Bezug auf deine Daten
                            hast.</p>

                        <h2>2. Verantwortliche Stelle</h2>
                        <p>Verantwortlich für die Datenverarbeitung ist:</p>
                        <p><strong>Justyfood UG (haftungsbeschränkt)</strong><br>
                            Praterstraße 28<br>
                            90429 Nürnberg<br>
                            Vertreten durch: Osman Alpaslan<br>
                            E-Mail: <a href="mailto:hello@justyfood.de">hello@justyfood.de</a></p>

                        <h2>3. Erhebung und Verwendung von Daten</h2>
                        <h3>3.1. Personenbezogene Daten</h3>
                        <p>Wir erheben personenbezogene Daten, die du uns bei der Registrierung und Nutzung unserer
                            Plattform zur Verfügung stellst. Dazu gehören:</p>
                        <ul class="list-checked mb-9 mb-md-10">
                            <li>Registrierungsdaten: Name, E-Mail-Adresse, Passwort (verschlüsselt)</li>
                            <li>Profildaten: Optional kannst du weitere Angaben machen, z. B. Adresse, Telefonnummer,
                                Profilbild</li>
                            <li>Nutzungsdaten: Daten über deine Aktivitäten auf der Plattform, z. B. angesehene Angebote,
                                erstellte Anzeigen, Nachrichten</li>
                        </ul>

                        <h3>3.2. Zweck der Datenverarbeitung</h3>
                        <p>Wir verwenden deine Daten für folgende Zwecke:</p>
                        <ul class="list-checked mb-9 mb-md-10">
                            <li>Bereitstellung der Plattform: Um dir die Nutzung von Justyfood zu ermöglichen und die
                                Funktionen der Plattform bereitzustellen</li>
                            <li>Kommunikation: Um mit dir in Kontakt zu treten, z. B. bei Fragen, Problemen oder wichtigen
                                Informationen</li>
                            <li>Verbesserung der Plattform: Um die Nutzererfahrung zu verbessern und neue Funktionen zu
                                entwickeln</li>
                            <li>Missbrauchsprävention: Um die Sicherheit der Plattform zu gewährleisten und Missbrauch zu
                                verhindern</li>
                        </ul>

                        <h3>3.3. Rechtsgrundlage</h3>
                        <p>Die Rechtsgrundlage für die Verarbeitung deiner Daten ist in der Regel deine Einwilligung (Art. 6
                            Abs. 1 lit. a DSGVO) oder die Erfüllung eines Vertrages (Art. 6 Abs. 1 lit. b DSGVO). In einigen
                            Fällen kann die Verarbeitung auch zur Wahrung unserer berechtigten Interessen erforderlich sein
                            (Art. 6 Abs. 1 lit. f DSGVO), z. B. zur Missbrauchsprävention.</p>

                        <h2>4. Weitergabe von Daten</h2>
                        <p>Wir geben deine Daten nur in folgenden Fällen an Dritte weiter:</p>
                        <ul class="list-checked mb-9 mb-md-10">
                            <li>Mit deiner Einwilligung: Wenn du uns dazu deine Einwilligung erteilt hast</li>
                            <li>An Auftragsverarbeiter: An Dienstleister, die uns bei der Bereitstellung der Plattform
                                unterstützen (z. B. Hosting-Provider)</li>
                            <li>Gesetzliche Verpflichtung: Wenn wir gesetzlich dazu verpflichtet sind, z. B. an Behörden
                            </li>
                        </ul>

                        <h2>5. Cookies</h2>
                        <p>Wir verwenden Cookies, um die Funktionalität der Plattform zu verbessern und die Nutzererfahrung
                            zu optimieren. Du kannst die Verwendung von Cookies in deinen Browsereinstellungen deaktivieren.
                        </p>

                        <h2>6. Deine Rechte</h2>
                        <p>Du hast folgende Rechte in Bezug auf deine Daten:</p>
                        <ul class="list-checked mb-9 mb-md-10">
                            <li>Auskunft: Du hast das Recht, Auskunft über die von uns verarbeiteten Daten zu erhalten.</li>
                            <li>Berichtigung: Du hast das Recht, die Berichtigung falscher Daten zu verlangen.</li>
                            <li>Löschung: Du hast das Recht, die Löschung deiner Daten zu verlangen, sofern keine
                                gesetzlichen Aufbewahrungspflichten bestehen.</li>
                            <li>Einschränkung der Verarbeitung: Du hast das Recht, die Einschränkung der Verarbeitung deiner
                                Daten zu verlangen.</li>
                            <li>Widerspruch: Du hast das Recht, der Verarbeitung deiner Daten zu widersprechen.</li>
                            <li>Datenübertragbarkeit: Du hast das Recht, deine Daten in einem maschinenlesbaren Format zu
                                erhalten.</li>
                        </ul>

                        <h2>7. Kontakt</h2>
                        <p>Wenn du Fragen zum Datenschutz hast oder deine Rechte geltend machen möchtest, kannst du dich
                            jederzeit an uns wenden:</p>
                        <p><strong>Justyfood UG (haftungsbeschränkt)</strong><br>
                            Praterstraße 28<br>
                            90429 Nürnberg<br>
                            E-Mail: <a href="mailto:hello@justyfood.de">hello@justyfood.de</a></p>

                        <h2>8. Aktualisierung der Datenschutzerklärung</h2>
                        <p>Wir behalten uns vor, diese Datenschutzerklärung von Zeit zu Zeit zu aktualisieren. Die aktuelle
                            Version findest du immer auf unserer Website.</p>
                        <p><strong>Stand:</strong> 15. Dezember 2024</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. privacy policy -->
@endsection
