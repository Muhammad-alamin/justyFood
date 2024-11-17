@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">@lang('public.corporation')</h1>
                <h4 class="page-subtitle">@lang('public.about_us')</h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">@lang('public.home')</a></li>
                    <li>@lang('public.corporation')</li>
                    <li>@lang('public.about_us')</li>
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
                            <p class="mb-4">Warum Sie uns wählen sollten: Eine Geschichte über Leidenschaft und Qualität</p>
                            <p class="mb-4">Die Geschichte unserer Firma beginnt nicht in einem großen Büro oder in einem Konferenzraum voller Vorschläge, sondern in einem kleinen Auto, das leise über die serpentinenreichen Straßen zwischen Deutschland und Italien rollt. Unser Gründer, eine Person mit unerschütterlicher Leidenschaft für gute Qualität und echten Geschmack, machte auf seinen Reisen regelmäßig Halt an einer unscheinbaren Tankstelle direkt nach der italienischen Grenze. </p>
                            <p class="mb-4">Es ist ein vertrauter Anblick: Er steigt aus, streicht sich die Jacke glatt und geht, in der Erwartung, sich mit einer Tasse Kaffee zu belohnen, die kurzweiligen Minuten der Reise zu überbrücken. Doch was ihn dort erwartet, ist mehr als nur ein flüchtiger Kaffee – es ist ein kleinen Stück Italien. </p>
                            <p class="mb-4">Jedes Mal, wenn er diesen ersten Schluck nimmt, wird er von einem reichen, vollmundigen Aroma empfangen, das ihn sofort an die malerischen Gassen von Florenz und die geschäftigen Plätze Roms erinnert. Der Kaffee, frisch gebrüht und mit viel Liebe zubereitet, schmeckt so gut, dass jede Tasse wie ein kleines Meisterwerk wirkt - eine ganz besondere Geste, die dem hektischen Alltag einen Hauch von italienischer Gelassenheit verleiht.</p>
                            <p class="mb-4">Er fragt sich oft, wie es möglich ist, dass dieser Kaffee an einer Tankstelle so viel besser schmeckt als in den besten Restaurants und Cafés in Deutschland. Schnell wird ihm klar, dass es nicht nur um die Bohnen geht. Es ist die Leidenschaft der Barista, die Hingabe zur Handwerkskunst und die Wertschätzung für jede einzelne Tasse, die diesen Kaffee zu einem Erlebnis machen. Diese Erkenntnis hat sich tief in sein Herz eingeprägt und ihn dazu inspiriert, die gleiche Philosophie in seiner eigenen Arbeit und in seinem eigenen Unternehmen zu verfolgen.</p>
                            <p class="mb-4">Zurück in Deutschland, träumt er von einem Ort, an dem Inspiration und Qualität aufeinandertreffen. Er beschließt, seinen eigenen Standard für Exzellenz zu setzen – inspiriert von den kleinen Tankstellen, die ihn so oft auf seinen Reisen erfreut haben. So wurde unser Unternehmen geboren, mit dem festen Credo, nur die besten Zutaten zu verwenden, die besten Handwerker einzustellen und eine Atmosphäre zu schaffen, in der jeder Kunde sich genauso gut fühlen kann wie bei seiner ersten italienischen Kaffee-Tankstelle.</p>
                            <p class="mb-4">Heute lehnen wir uns nicht nur auf das Erbe der italienischen Kaffee-Kultur zurück, sondern setzen es fort und bringen das italienische Flair direkt zu Ihnen. Wir legen Wert auf Qualität, Vielfalt und das gewisse Etwas, das jeder Tasse begegnen lässt – ganz so, wie es unser Gründer bei seinen Reisen immer wieder erlebt hat.</p>
                            <p class="mb-4">Deshalb sollten Sie uns wählen: Wir versprechen nicht nur Produkte von höchster Qualität, sondern auch eine kleine Reise in jedem Schluck – eine Reise, die inspiriert, verbindet und wirklich schmeckt. Willkommen in unserem Kaffee-Paradies, wo der erste Schluck immer ein wenig wie nach Hause kommen ist – egal ob Sie gerade aus Deutschland kommen oder schon längst in Italien angelandet sind.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->
@endsection
