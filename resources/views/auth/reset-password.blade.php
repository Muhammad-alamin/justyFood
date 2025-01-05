{{-- <x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email')" />

                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-label for="password" :value="__('Password')" />

                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-label for="password_confirmation" :value="__('Confirm Password')" />

                <x-input id="password_confirmation" class="block mt-1 w-full"
                                    type="password"
                                    name="password_confirmation" required />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('Reset Password') }}
                </x-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout> --}}


@extends('front.layouts.master')
@section('content')
<div class="p-3 p-sm-5">
    <div class="row g-4 g-xl-5 justify-content-between align-items-center">
        <div class="col-xl-5 d-flex justify-content-center">
            <div class="authentication-wrap overflow-hidden position-relative text-center text-sm-start my-5">
                <!-- Start Header Text -->
                <div class="mb-5">
                    <h2 class="display-6 fw-semibold mb-3">Passwort <span class="font-caveat text-primary">Zurücksetzen</span></h2>
                    <p class="mb-0">Setzen Sie Ihr Passwort zurück und erhalten Sie wieder Zugang zu Ihrem Konto, indem Sie die erforderlichen Details unten eingeben.</p>
                </div>
                <!-- /.End Header Text -->

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Start Form Group -->
                    <div class="form-group mb-4">
                        <label class="required">E-Mail-Adresse eingeben</label>
                        <input type="email" name="email" :value="old('email', $request->email)" required autofocus class="form-control">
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

                    <!-- Start Button -->
                    <button type="submit" id="submitButton" class="btn btn-primary btn-lg w-100" disabled>Passwort zurücksetzen</button>
                    <!-- End Button -->
                </form>
                <!-- Start Bottom Text -->
                <div class="bottom-text text-center mt-4">Erinnern Sie sich an Ihr Passwort? <a href="{{route('login')}}" class="fw-medium text-decoration-underline">Einloggen</a> </div>
                <!-- /.End Bottom Text -->
            </div>
        </div>
        <div class="col-xl-7 d-none d-xl-block">
            <div class="background-image bg-light d-flex flex-column h-100 justify-content-center p-5 rounded-4" data-image-src="assets/images/lines.svg">
                <div class="py-5 text-center">
                    <div class="mb-5">
                        <h2 class="fw-semibold">Setzen Sie Ihr Passwort zurück<br> und greifen Sie wieder auf Ihr Konto zu.</h2>
                        <p>Wir helfen Ihnen dabei, Ihr Konto wiederherzustellen. Geben Sie einfach Ihre E-Mail-Adresse ein und folgen Sie den Anweisungen, um Ihr Passwort zurückzusetzen. Es ist schnell und sicher.</p>
                    </div>
                    <img src="{{ asset('front/assets/images/forgot-password.png') }}" alt="Passwort-Zurücksetzung Illustration" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

