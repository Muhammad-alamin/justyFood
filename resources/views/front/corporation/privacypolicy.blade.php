@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">@lang('public.corporation')</h1>
                <h4 class="page-subtitle">@lang('public.privacy_policy')</h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">@lang('public.home')</a></li>
                    <li>@lang('public.corporation')</li>
                    <li>@lang('public.privacy_policy')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content pt-2">
            <div class="container">
                <div class="tab tab-vertical row gutter-lg">
                    <ul class="nav nav-tabs mb-6" role="tablist">
                        <li class="link-item">
                            <a href="javascript:void(0)" class="active">@lang('public.terms_conditions')</a>
                        </li>
                        <li class="link-item">
                            <a href="javascript:void(0)" class="">@lang('public.returns')</a>
                        </li>
                        <li class="link-item">
                            <a href="javascript:void(0)" class="">@lang('public.shipping')</a>
                        </li>
                    </ul>

                    <div class="tab-content mb-6">
                        <div class="tab-pane active in" id="account-dashboard">
                            <!-- New Datenschutzerklärung Section -->
        <p class="mb-4"><strong>Datenschutzerklärung | Unsere Plattform</strong></p>
        <p class="mb-4">Vielen Dank für Ihr Interesse an unserem Online-Angebot. Der Schutz Ihrer persönlichen Daten liegt uns besonders am Herzen. Im Folgenden erläutern wir, wie wir mit Ihren Daten umgehen, welche Rechte Ihnen zustehen und wie Sie diese in Anspruch nehmen können.</p>

        <p class="mb-4"><strong>I. Identität des Verantwortlichen</strong></p>
        <p class="mb-4">Für die Nutzung unserer Plattform sind wir gemäß Art. 4 Nr. 7 DSGVO die verantwortliche Stelle:</p>
        <ul class="mb-4">
            <li>Unternehmen: Prokauf Handels GmbH</li>
            <li>Geschäftsführer: Aaron Rosenthal</li>
            <li>Adresse: Gustav Mahler Promenade 5, 5020 Salzburg</li>
            <li>Tel: +43 662 6408 00 19</li>
            <li>E-Mail: giorgia.bertol@amogusto.com</li>
        </ul>

        <p class="mb-4"><strong>II. Datenverarbeitung für die Erbringung von Dienstleistungen</strong></p>
        <p class="mb-4">Hiermit informieren wir Sie über die Verarbeitung Ihrer personenbezogenen Daten, wenn Sie unsere Dienste auf unserer Plattform nutzen.</p>

        <p class="mb-4"><strong>1. Eröffnung eines Kundenkontos und Vertragsabwicklung</strong></p>
        <p class="mb-4">a) Beschreibung und Umfang der Datenverarbeitung Wir bieten Ihnen die Möglichkeit, sich auf unserer Plattform mit einem Kundenkonto zu registrieren. Hierfür benötigen wir folgende personenbezogene Daten von Ihnen:</p>
        <ul class="mb-4">
            <li>Anrede</li>
            <li>Vorname, Nachname</li>
            <li>E-Mail-Adresse</li>
        </ul>
        <p class="mb-4">Zur Durchführung von Bestellungen ist es zudem erforderlich, dass Sie uns folgende Daten bereitstellen:</p>
        <ul class="mb-4">
            <li>Anschrift</li>
            <li>Kreditkartendaten</li>
        </ul>
        <p class="mb-4">b) Rechtsgrundlage der Datenverarbeitung Die Verarbeitung Ihrer Daten erfolgt gemäß Art. 6 Abs. 1 lit. b DSGVO.</p>
        <p class="mb-4">c) Zweck der Datenverarbeitung Der Zweck ist die Vertragsabwicklung, insbesondere die Bearbeitung Ihrer Bestellungen.</p>
        <p class="mb-4">d) Dauer der Speicherung Wir löschen Ihre personenbezogenen Daten, sobald sie für den Zweck ihrer Verarbeitung nicht mehr erforderlich sind. Dies geschieht in der Regel nach Ablauf der gesetzlichen Aufbewahrungsfristen.</p>

        <p class="mb-4"><strong>2. Datenweitergabe an Versanddienstleister und Lieferanten</strong></p>
        <p class="mb-4">a) Beschreibung und Umfang der Datenverarbeitung Zur Auslieferung bestellter Waren geben wir Ihren Namen und Ihre Anschrift an das beauftragte Versandunternehmen weiter.</p>
        <p class="mb-4">b) Rechtsgrundlage der Datenverarbeitung Die Weitergabe Ihrer Daten erfolgt auf Grundlage von Art. 6 Abs. 1 lit. b DSGVO.</p>
        <p class="mb-4">c) Zweck der Datenverarbeitung Der Zweck ist die Durchführung Ihrer Bestellung.</p>
        <p class="mb-4">d) Dauer der Speicherung Ihre Daten werden nach Abschluss der Bestellung gelöscht, sofern keine gesetzlichen Aufbewahrungspflichten bestehen.</p>

        <p class="mb-4"><strong>3. Einsatz von Zahlungsdienstleistern</strong></p>
        <p class="mb-4">a) Beschreibung und Umfang der Datenverarbeitung Falls Sie sich für die Zahlung über einen Dienstleister entscheiden, übermitteln wir Ihre personenbezogenen Daten an diesen, um die Transaktionen abzuwickeln.</p>
        <p class="mb-4">b) Rechtsgrundlage der Datenverarbeitung Hierbei stützen wir uns auf Ihre Einwilligung und die Durchführung des Vertrages.</p>
        <p class="mb-4">c) Zweck der Datenverarbeitung Die Datenverarbeitung dient der sicheren Durchführung von Zahlungen.</p>
        <p class="mb-4">d) Dauer der Speicherung Die Daten werden nur so lange gespeichert, wie sie für die Erfüllung der vertraglichen Verpflichtungen benötigt werden.</p>

        <p class="mb-4"><strong>III. Ihre Rechte</strong></p>
        <p class="mb-4">Sie haben verschiedene Rechte, die Sie jederzeit aktivieren können:</p>
        <ul class="mb-4">
            <li>1. Auskunftsrecht: Sie haben das Recht, Auskunft über die Verarbeitung Ihrer personenbezogenen Daten zu verlangen.</li>
            <li>2. Recht auf Berichtigung: Sie können die Berichtigung unrichtiger personenbezogener Daten verlangen.</li>
            <li>3. Recht auf Löschung: Sie haben das Recht, die Löschung Ihrer personenbezogenen Daten zu verlangen, solange keine gesetzlichen Aufbewahrungspflichten dem entgegenstehen.</li>
            <li>4. Recht auf Einschränkung der Verarbeitung: Unter bestimmten Bedingungen können Sie die Einschränkung der Verarbeitung Ihrer Daten verlangen.</li>
            <li>5. Recht auf Datenübertragbarkeit: Sie haben das Recht, Ihre Daten in einem strukturierten, gängigen und maschinenlesbaren Format zu erhalten.</li>
            <li>6. Widerspruchsrecht: Sie können jederzeit der Verarbeitung Ihrer personenbezogenen Daten widersprechen, wenn diese auf einem berechtigten Interesse basiert.</li>
            <li>7. Recht auf Beschwerde: Wenn Sie der Ansicht sind, dass Ihre Daten nicht ordnungsgemäß verarbeitet werden, haben Sie das Recht, sich bei der zuständigen Aufsichtsbehörde zu beschweren.</li>
        </ul>

        <p class="mb-4"><strong>IV. Aufbewahrungsfristen</strong></p>
        <p class="mb-4">Ihre personenbezogenen Daten werden nur so lange aufbewahrt, wie es zur Erfüllung der oben genannten Zwecke erforderlich ist oder gesetzliche Aufbewahrungspflichten bestehen.</p>

        <p class="mb-4">Wenn Sie Fragen zu unserer Datenschutzerklärung oder zur Verarbeitung Ihrer personenbezogenen Daten haben, wenden Sie sich bitte an uns.</p>

        <!-- End of Datenschutzerklärung Section -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->
@endsection
