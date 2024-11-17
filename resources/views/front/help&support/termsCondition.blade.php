@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">Hilfe und Support</h1>
                <h4 class="page-subtitle">@lang('public.terms_conditions')</h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">@lang('public.home')</a></li>
                    <li>Hilfe und Support</li>
                    <li>@lang('public.terms_conditions')</li>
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
                            <h2>AGB | Prokauf Handels GmbH</h2>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 1 Geltungsbereich
                            </span>
                            <span style="font-size: 1.4rem;">
                                (1) Diese Allgemeinen Geschäftsbedingungen (AGB) gelten für alle Geschäftsbeziehungen zwischen uns und unseren Kunden, die im Folgenden auch als „Käufer“ bezeichnet werden.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) Unsere AGB finden ausschließlich Anwendung. Abweichende, entgegenstehende oder ergänzende AGB des Käufers werden nur dann und insoweit Vertragsbestandteil, als wir ihrer Geltung ausdrücklich zugestimmt haben. Dieses Zustimmungserfordernis gilt unabhängig von unserem Wissen über die AGB des Käufers.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 2 Vertragspartner
                            </span>
                            <span style="font-size: 1.4rem;">
                                Der Kaufvertrag kommt zustande mit:
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                Prokauf Handels GmbH<br>
                                Gustav Mahler Promenade 5<br>
                                5020 Salzburg<br>
                                Österreich<br>
                                Vertreten durch die Geschäftsführung<br>
                                Eingetragen im Handelsregister des zuständigen Gerichts in Salzburg.<br>
                                (im Folgenden auch: „Anbieter“).
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 3 Vertragsschluss; Registrierung und Gastzugang
                            </span>
                            <span style="font-size: 1.4rem;">
                                (1) Sofern nicht anders angegeben, können Sie alle Waren in unserem Online-Shop unter www.amogusto.com bestellen. Alle Angebote in unserem Online-Shop sind unverbindlich und stellen kein rechtliches Angebot dar. Durch das Hinzufügen der ausgewählten Waren in den Warenkorb und das Anklicken des Kästchens „AGB akzeptieren“ sowie durch das Klicken des Buttons „zahlungspflichtig bestellen“ unterbreiten Sie ein verbindliches Angebot zum Abschluss eines Kaufvertrages über die ausgewählten Waren. Vor dem Absenden können Sie jederzeit Waren im Warenkorb ändern.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) Nach Eingang der Bestellung erhalten Sie von uns eine automatisch generierte Übersicht Ihrer Bestellung. Dies stellt eine unverbindliche Bestellbestätigung dar. Wir informieren Sie, dass Ihre Bestellung bei uns eingegangen ist. Der rechtsverbindliche Vertrag kommt erst mit unserer Annahme zustande, was entweder durch unsere Auftragsbestätigung oder durch die Auslieferung der Produkte an Sie erfolgt.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (3) Für die Durchführung Ihrer Bestellung muss zunächst ein Benutzerkonto mit Gewerbenachweis auf unserer Webseite erstellt werden. Dazu müssen Sie Ihre E-Mail-Adresse angeben und ein Passwort wählen.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (4) Sie sind allein verantwortlich für die Richtigkeit und Aktualität Ihrer angegebenen Daten.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 4 Persönliche Angaben in der Bestellung oder im Web-Shop
                            </span>
                            <span style="font-size: 1.4rem;">
                                Mit der Absendung der Bestellung oder Ihrer Registrierung im Web-Shop versichern Sie, dass alle von Ihnen gemachten Angaben, insbesondere Name, Anschrift und E-Mail-Adresse, der Wahrheit entsprechen. Bei Änderungen kontaktieren Sie uns bitte umgehend unter der E-Mail-Adresse: gioriga.bertol@amogusto.com oder über unser Kontaktformular.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 5 Bezahlung
                            </span>
                            <span style="font-size: 1.4rem;">
                                Folgende Zahlungsmethoden stehen Ihnen zur Verfügung:
                            </span>
                            <ul class="list-style-none list-type-check">
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">PayPal: </span>
                                    Sie bezahlen den Rechnungsbetrag über den Online-Zahlungsdienstleister PayPal. Hierfür müssen Sie entweder registriert sein oder sich registrieren.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">Vorkasse: </span>
                                    Bei Auswahl der Vorkasse nennen wir Ihnen in der Auftragsbestätigung unsere Bankverbindung, auf die Sie den Betrag überweisen.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">Kreditkarte: </span>
                                    Sie übermitteln uns bei der Bestellung Ihre Kreditkartendaten. Nach der Legitimation fordern wir Ihr Kreditkartenunternehmen zur Einleitung der Zahlung auf.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">BillPay Lastschrift: </span>
                                    Nach erfolgreicher Prüfung erteilen Sie BillPay ein SEPA-Lastschriftmandat.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">Sofort: </span>
                                    Sie werden auf die Webseite von Sofort GmbH weitergeleitet und müssen sich legitimieren.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">Giropay: </span>
                                    Sie werden auf die Webseite Ihrer Bank weitergeleitet und müssen sich legitimieren.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">Amazon Pay: </span>
                                    Im Bestellprozess werden Sie auf die Webseite von Amazon weitergeleitet, um dort zu bezahlen.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">Klarna: </span>
                                    Wir bieten verschiedene Zahlungsmöglichkeiten über Klarna an, einschließlich Rechnung und Ratenkauf.
                                </li>
                                <br>
                                <li style="font-size: 1.4rem;">
                                    <span class="font-weight-bold" style="font-size: 1.4rem;">Kauf auf Rechnung über BillPay: </span>
                                    Nach erfolgreicher Prüfung können Sie die Rechnung direkt an BillPay zahlen.
                                </li>
                            </ul>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 6 Preise / Preisgarantie und Versandkosten
                            </span>
                            <span style="font-size: 1.4rem;">
                            (1) Die angegebenen Preise sind netto und zzgl. der gesetzlichen MwSt. Die Preisgarantie ist vor dem Einkauf des gewünschten Artikels geltend zu machen. Diese wird nach Möglichkeit durch AmoGusto.com erfüllt - sollte AmoGusto.com nicht dazu imstande sein, so ist AmoGusto berechtigt, das Geschäft abzulehnen.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) Zusätzlich berechnen wir die in der Artikelbeschreibung ausdrücklich angegebenen Versandkosten.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 7 Einlösen von Gutscheinen
                            </span>
                            <span style="font-size: 1.4rem;">
                                (1) Gutscheine können im Web-Shop unter www.amogusto.com durch Eingabe des darauf angegebenen Codes eingelöst werden.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) Gutscheine können auf das gesamte Sortiment angewendet werden, jedoch nicht in Kombination mit Rabattcodes oder anderen Gutscheinen.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (3) Gutscheine sind nur vor Abschluss des Bestellvorgangs einlösbar. Eine nachträgliche Einlösung ist nicht möglich.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (4) Gutscheine sind drei Jahre ab Ausstellungsdatum gültig.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (5) Gutscheine können auch auf Waren angewendet werden, deren Wert über dem Gutscheinwert liegt.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (6) Das Guthaben eines Gutscheins wird nicht in Bargeld ausgezahlt.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (7) Bei Ausübung des Widerrufsrechts wird das Wertguthaben nach Rückgabe der Ware nicht erstattet.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (8) Das aktuelle Guthaben eines Gutscheins kann über unsere E-Mail-Adresse service@prokauf.de angefragt werden.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (9) Der Gutschein ist übertragbar, wir können an den jeweiligen Inhaber leisten.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 8 Lieferung
                            </span>
                            <span style="font-size: 1.4rem;">
                                Die Ware wird spätestens am dritten Werktag nach Zahlungseingang an die vom Käufer angegebene Lieferadresse versendet.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 9 Abschluss eines Abonnement-Vertrags, Laufzeit und Kündigung
                            </span>
                            <span style="font-size: 1.4rem;">
                                (1) Für bestimmte Waren kann ein Abonnement-Vertrag geschlossen werden. Dieser kommt zustande, wenn Sie die Option „Im Abo bestellen“ auswählen und ein Lieferintervall festlegen.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) Der Vertrag wird auf unbestimmte Zeit geschlossen.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (3) Sie können den Vertrag jederzeit ohne Kündigungsfrist beenden, indem Sie den Anweisungen auf der Webseite folgen.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (4) Wir können den Vertrag ebenfalls mit einer angemessenen Frist kündigen.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (5) Mit Wirksamwerden der Kündigung endet der Vertrag.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (6) Verkäufe, die vor Eingang der Kündigung vorbereitet wurden, bleiben von der Kündigung unberührt.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 10 Eigentumsvorbehalt
                            </span>
                            <span style="font-size: 1.4rem;">
                                Die bestellte Ware bleibt bis zur vollständigen Zahlung in unserem Eigentum.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 11 Gewährleistung
                            </span>
                            <span style="font-size: 1.4rem;">
                                Es gelten die gesetzlichen Gewährleistungsbestimmungen.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 12 Haftung
                            </span>
                            <span style="font-size: 1.4rem;">
                                (1) Für Schäden, die durch vorsätzliches oder grob fahrlässiges Verhalten unsererseits oder unserer Erfüllungsgehilfen verursacht wurden, haften wir unbeschränkt.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) In anderen Fällen haften wir nur bei Verletzung wesentlicher Vertragspflichten bis zur Höhe des vorhersehbaren Schadens.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (3) Die Haftungsausschlüsse gelten auch für unsere gesetzlichen Vertreter.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (4) Diese Haftungsbeschränkungen gelten nicht bei Arglist oder Schäden an Leben, Körper oder Gesundheit.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 13 Transportbeschädigungen
                            </span>
                            <span style="font-size: 1.4rem;">
                                Bitte reklamieren Sie offensichtliche Transportschäden sofort beim Paketdienst und kontaktieren Sie uns umgehend.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 14 Vertragstextspeicherung
                            </span>
                            <span style="font-size: 1.4rem;">
                                Wir speichern den Vertragstext und senden Ihnen diesen nach Vertragsschluss per E-Mail zu.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 15 Vertragssprache
                            </span>
                            <span style="font-size: 1.4rem;">
                                Die für den Vertragsschluss zur Verfügung stehende Sprache ist Deutsch.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 16 Änderungsvorbehalt
                            </span>
                            <span style="font-size: 1.4rem;">
                                (1) Wir behalten uns vor, diese AGB jederzeit zu ändern.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) Änderungen werden Ihnen mindestens zwei Monate vor Inkrafttreten mitgeteilt.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (3) Bei Ablehnung der Änderungen können beide Parteien den Vertrag außerordentlich kündigen.
                            </span>
                            <br><br>

                            <span class="mr-3 font-weight-bold text-default section-desc mx-auto" style="font-size: 1.4rem;">
                                § 17 Schlussbestimmungen
                            </span>
                            <span style="font-size: 1.4rem;">
                                (1) Es gilt das Recht der Republik Österreich mit Ausnahme des UN-Kaufrechts.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (2) Für Streitigkeiten ist der Sitz des Anbieters zuständig, sofern der Käufer Kaufmann ist.
                            </span>
                            <br>
                            <span style="font-size: 1.4rem;">
                                (3) Der Vertrag bleibt auch bei rechtlicher Unwirksamkeit einzelner Punkte in Kraft.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection