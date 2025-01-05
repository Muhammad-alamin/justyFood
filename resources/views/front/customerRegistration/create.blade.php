@extends('front.layouts.master')
@section('content')
<div class="p-3 p-sm-5">
    <div class="row g-4 g-xl-5 justify-content-between">
        <div class="col-xl-5 d-flex justify-content-center">
            <div class="authentication-wrap overflow-hidden position-relative text-center text-sm-start my-5">
                <!-- Start Header Text -->
                <div class="mb-5">
                    <h2 class="display-6 fw-semibold mb-3">Willkommen zurück! Bitte <span class="font-caveat text-primary">Registrieren Sie sich</span>, um fortzufahren.</h2>
                    <p class="mb-0">Entdecken Sie eine Welt exklusiver Inhalte, genießen Sie Sonderangebote und erhalten Sie als Erster spannende Neuigkeiten, indem Sie unserer Community beitreten!</p>
                </div>
                <!-- /.End Header Text -->
                <!-- Start Social Button Wrapper -->
                <div class="d-grid gap-3 mb-3">
                    <!-- Start Social login Button -->
                    <a class="align-items-center btn btn-lg btn-primary d-flex google-btn position-relative text-start" href="#">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-google" viewBox="0 0 16 16">
                            <path d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.689 7.689 0 0 1 5.352 2.082l-2.284 2.284A4.347 4.347 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.792 4.792 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.702 3.702 0 0 0 1.599-2.431H8v-3.08h7.545z" />
                        </svg>
                        <span class="ms-3">Mit Google anmelden</span>
                    </a>
                </div>
                <!-- /.End Social Button Wrapper -->
                <!-- Start Text -->
                <p class="mb-0">Wir werden ohne Ihre Erlaubnis nichts veröffentlichen und Ihre persönlichen Daten bleiben privat.</p>
                <!-- /.End Text -->
                <!-- Start Divider -->
                <div class="align-items-center d-flex my-5">
                    <hr class="flex-grow-1 m-0"> <span class="fs-16 fw-bold px-3 text-dark">Oder</span>
                    <hr class="flex-grow-1 m-0">
                </div>
                <!-- /.End Divider -->
                <form class="register-form" method="post" action="{{ route('customer.store') }}">
                    @csrf
                    <!-- Start Form Group -->
                    <div class="form-group mb-4">
                        <label class="required">Vollständiger Name</label>
                        <input type="text" class="form-control" name="username" id="username" value="{{ old('username') }}" required>
                        @error('username')<i class="text-danger">{{ $message }}</i>@enderror
                    </div>
                    <!-- /.End Form Group -->

                    <!-- Start Form Group -->
                    <div class="form-group mb-4">
                        <label class="required">E-Mail</label>
                        <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" required>
                        @error('email')<i class="text-danger">{{ $message }}</i>@enderror
                    </div>
                    <!-- /.End Form Group -->

                    <!-- Start Form Group -->
                    <div class="form-group mb-4">
                        <label class="required">Passwort</label>
                        <input id="password" type="password" class="form-control password" name="password" required>
                        <i data-bs-toggle="#password" class="fa-regular fa-eye-slash toggle-password" style="top: 30px !important"></i>
                        <div id="passwordStrength">
                            <small><span id="uppercase" class="text-danger">Großbuchstabe</span></small>,
                            <small><span id="lowercase" class="text-danger">Kleinbuchstabe</span></small>,
                            <small><span id="number" class="text-danger">Zahl</span></small>,
                            <small><span id="special" class="text-danger">Sonderzeichen</span></small>,
                            <small><span id="length" class="text-danger">Mindestens 8 Zeichen</span></small>
                        </div>
                    </div>

                    <!-- /.End Form Group -->

                    <!-- Start Form Group -->
                    <div class="form-group mb-4">
                        <label class="required">Passwort bestätigen</label>
                        <input id="confirmPassword" type="password" class="form-control c-password" name="password_confirmation" required>
                        <i data-bs-toggle="#confirmPassword" class="fa-regular fa-eye-slash toggle-password" style="top: 30px !important"></i>
                        <small id="passwordMatch" class="text-danger" style="display: none;">Passwörter stimmen nicht überein</small>
                    </div>
                    <!-- /.End Form Group -->

                    <!-- Start Checkbox -->
                    <div class="form-check mb-4 text-start">
                        <input class="form-check-input" type="checkbox" name="terms" id="flexCheckDefault" required>
                        <label class="form-check-label" for="flexCheckDefault">
                            Mit der Anmeldung stimmen Sie den <a href="{{route('front.general-terms-condition')}}" target="_blank" class="text-decoration-underline">Nutzungsbedingungen</a> zu.
                        </label>
                    </div>
                    <!-- /.End Checkbox -->

                    <!-- Start Button -->
                    <button type="submit" id="submitButton" class="btn btn-primary btn-lg w-100" disabled>Registrieren</button>
                    <!-- End Button -->
                </form>

                <!-- Start Bottom Text -->
                <div class="bottom-text mt-4"> Sie haben bereits ein Konto? <a href="{{route('login')}}" class="fw-medium text-decoration-underline">Anmelden</a> </div>
                <!-- /.End Bottom Text -->
            </div>
        </div>
        <div class="col-xl-7 d-none d-xl-block">
            <div class="background-image bg-light d-flex flex-column h-100 justify-content-center p-5 rounded-4" data-image-src="assets/images/lines.svg">
                <div class="py-5 text-center">
                    <div class="mb-5">
                        <h2 class="fw-semibold">Organisieren Sie mühelos Ihren<br> Arbeitsplatz mit Leichtigkeit.</h2>
                        <p>Es ist eine allgemein bekannte Tatsache, dass der Leser vom lesbaren<br> Inhalt einer Seite abgelenkt wird, wenn er sich das Layout ansieht.</p>
                    </div>
                    <img src="{{ asset('front/assets/images/register.png') }}" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


