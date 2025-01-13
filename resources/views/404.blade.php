@extends('front.layouts.master')
@section('content')
    <div class="py-5 bg-light mx-3 mb-3 rounded-4">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-9 col-lg-7 text-center">
                    <!-- Start Fehlertext -->
                    <h2 class="error-text font-caveat text-primary">404</h2>
                    <!-- Ende /. Fehlertext -->
                    <div class="">
                        <h2 class="fw-semibold mb-3 text-capitalize">Seite nicht gefunden.</h2>
                        <p class="fs-16">Der Server hat etwas Unerwartetes festgestellt, das die Anfrage nicht abschließen
                            konnte. Wir entschuldigen uns. Sie können zur Hauptseite zurückkehren:</p>
                        <!-- Start Schaltfläche -->
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg mt-3">
                            <span>Zur Startseite</span>
                        </a>
                        <!-- Ende /. Schaltfläche -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
