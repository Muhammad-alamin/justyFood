@extends('front.layouts.master')
@section('content')
     <!-- Start of Main -->
     <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">Warum Uns Wählen</h1>
                <h4 class="page-subtitle">Kontaktieren Sie Uns</h4>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{  route('Home') }}">Startseite</a></li>
                    <li>Warum Uns Wählen</li>
                    <li>Kontaktieren Sie Uns</li>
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
                            <a href="{{ route('termsCondition') }}" class=" active">AGB (Allgemeine Geschäftsbedingungen)</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('returns')}}" class="">Rücksendungen</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('shipping')}}" class="">Versand</a>
                        </li>
                        {{-- <li class="link-item">
                            <a href="javascript:void(0)" class="">Zahlungsmethoden</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('sell') }}" class="">Wie Verkaufen</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('aboutUs') }}" class="">Über Uns</a>
                        </li> --}}
                    </ul>

                            <div class="tab-content mb-6">
                                <h4 class="title mb-3">Schicken Sie Uns Eine Nachricht</h4>
                                <br>
                                <!-- Display success or error messages -->
                                @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                                @endif

                                @if($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <br>
                                <form class="form contact-us-form" action="{{ route('contactus') }}" method="post">
                                @csrf
                                <div class="form-group">
                                    <label for="username">Ihr Name</label>
                                    <input type="text" id="username" name="username" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="email_1">Ihre E-Mail</label>
                                    <input type="email" id="email_1" name="email_1" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="message">Ihre Nachricht</label>
                                    <textarea id="message" name="message" cols="30" rows="5" class="form-control" required></textarea>
                                </div>
                                <button type="submit" class="btn btn-dark btn-rounded">Jetzt Senden</button>
                            </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->
@endsection
