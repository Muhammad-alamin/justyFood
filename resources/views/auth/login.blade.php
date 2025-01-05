@extends('front.layouts.master')
@section('content')
    <div class="p-3 p-sm-5">
        <div class="row g-4 g-xl-5 justify-content-between">
            <div class="col-xl-5 d-flex justify-content-center">
                <div class="authentication-wrap overflow-hidden position-relative text-center text-sm-start my-5">
                    <!-- Start Header Text -->
                    <div class="mb-5">
                        <h2 class="display-6 fw-semibold mb-3">Willkommen zurück! Bitte <span
                                class="font-caveat text-primary">melden Sie sich an</span>, um fortzufahren.</h2>
                        <p class="mb-0">Entsperren Sie eine Welt exklusiver Inhalte, genießen Sie Sonderangebote und seien
                            Sie der Erste, der aufregende Neuigkeiten und Updates erhält, indem Sie unserer Community
                            beitreten!</p>
                    </div>


                    <!-- /.End Header Text -->
                    <!-- Start Social Button Wrapper -->
                    <div class="d-grid gap-3 mb-3">
                        <!-- Start Social login Button -->
                        <a class="align-items-center btn btn-lg btn-primary d-flex google-btn position-relative text-start"
                            href="{{ url('authorized/google') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-google" viewBox="0 0 16 16">
                                <path
                                    d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.689 7.689 0 0 1 5.352 2.082l-2.284 2.284A4.347 4.347 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.792 4.792 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.702 3.702 0 0 0 1.599-2.431H8v-3.08h7.545z" />
                            </svg>
                            <span class="ms-3">Melden Sie sich mit Google an</span>
                        </a>
                        <!-- Start Social login Button -->
                    </div>
                    <!-- /.End Social Button Wrapper -->
                    <!-- Start Text -->
                    <p class="mb-0">Wir werden nichts ohne Ihre Erlaubnis posten, und Ihre persönlichen Daten werden
                        privat gehalten</p>
                    <!-- /.End Text -->
                    <!-- Start Divider -->
                    <div class="align-items-center d-flex my-5">
                        <hr class="flex-grow-1 m-0"> <span class="fs-16 fw-bold px-3 text-dark">Oder</span>
                        <hr class="flex-grow-1 m-0">
                    </div>
                    <!-- /.End Divider -->
                    <form method="POST" action="{{ route('login') }}" class="register-form">
                        @csrf
                        <!-- Start Form Group -->
                        <div class="form-group mb-4">
                            <label class="required">E-Mail-Adresse eingeben</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                id="email" value="{{ old('email', Cookie::get('remember_email')) }}" required>
                            @error('email')
                                <div class="invalid-feedback text-start">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- /.End Form Group -->

                        <!-- Start Form Group -->
                        <div class="form-group mb-4">
                            <label class="required">Passwort</label>
                            <input id="password" type="password"
                                class="form-control password @error('password') is-invalid @enderror" name="password"
                                value="{{ Cookie::get('remember_password') ? decrypt(Cookie::get('remember_password')) : '' }}"
                                required autocomplete="current-password">
                            <i data-bs-toggle="#password" class="fa-regular fa-eye-slash toggle-password"
                                style="top: 30px !important"></i>
                            @error('password')
                                <div class="invalid-feedback text-start">{{ $message }}</div>
                            @enderror
                        </div>
                        <!-- /.End Form Group -->

                        <!-- Start Checkbox -->
                        <div class="form-check mb-4 text-start">
                            <input  class="form-check-input" id="flexCheckDefault" type="checkbox" name="remember" {{ Cookie::has('remember_email') ? 'checked' : '' }}>
                            <label class="form-check-label" for="flexCheckDefault">Erinnere dich das nächste Mal an
                                mich</label>
                        </div>
                        <!-- /.End Checkbox -->

                        <!-- Start Forgot Password -->
                        @if (Route::has('password.request'))
                            <div class="text-end mb-3">
                                <a class="text-decoration-underline" href="{{ route('password.request') }}">Haben Sie Ihr
                                    Passwort vergessen?</a>
                            </div>
                        @endif
                        <!-- /.End Forgot Password -->

                        <!-- Start Button -->
                        <button type="submit" class="btn btn-primary btn-lg w-100">Einloggen</button>
                        <!-- End Button -->
                    </form>

                    <!-- Start Bottom Text -->
                    <div class="bottom-text text-center mt-4"> Haben Sie noch kein Konto? <a
                            href="{{ route('customer.create') }}"
                            class="fw-medium text-decoration-underline">Registrieren</a>
                    </div>
                    <!-- /.End Bottom Text -->
                </div>
            </div>
            <div class="col-xl-7 d-none d-xl-block">
                <div class="background-image bg-light d-flex flex-column h-100 justify-content-center p-5 rounded-4"
                    data-image-src="assets/images/lines.svg">
                    <div class="py-5 text-center">
                        <div class="mb-5">
                            <h2 class="fw-semibold">Organisieren Sie mühelos Ihren<br> Arbeitsplatz mit Leichtigkeit.</h2>
                            <p>Es ist ein allgemein anerkannter Fakt, dass ein Leser beim Betrachten des Layouts einer Seite
                                von den lesbaren Inhalten abgelenkt wird.</p>
                        </div>
                        <img src="{{ asset('front/assets/images/login.png') }}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    // Check if the "Remember Me" checkbox is checked and store email in localStorage
    document.getElementById('flexCheckDefault').addEventListener('change', function() {
        if (this.checked) {
            localStorage.setItem('remember_email', document.getElementById('email').value);
        } else {
            localStorage.removeItem('remember_email');
        }
    });

    // On page load, check if email is stored in localStorage
    window.onload = function() {
        var rememberedEmail = localStorage.getItem('remember_email');
        if (rememberedEmail) {
            document.getElementById('email').value = rememberedEmail;
        }
    }
</script>
