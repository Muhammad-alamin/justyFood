{{-- <x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email')" />

                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <div class="flex items-center justify-end mt-4">
                <x-button>
                    {{ __('Email Password Reset Link') }}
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
                    <p class="mb-0">Passwort vergessen? Kein Problem. Geben Sie einfach Ihre E-Mail-Adresse ein, und wir senden Ihnen einen Link zum Zurücksetzen des Passworts, mit dem Sie ein neues Passwort erstellen können.</p>
                </div>
                <!-- /.End Header Text -->
                <!-- Session Status -->
                @if (session('status'))
                <div class="mb-4 text-green-600" style="color: green;">
                    {{ __('Wir haben Ihnen den Link zum Zurücksetzen Ihres Passworts per E-Mail geschickt!') }}
                </div>
                @endif

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <!-- Start Form Group -->
                    <div class="form-group mb-4">
                        <label class="required">E-Mail-Adresse eingeben</label>
                        <input type="email" name="email" :value="old('email')" required autofocus class="form-control">
                    </div>
                    <!-- /.End Form Group -->
                    <!-- Start Button -->
                    <button type="submit" class="btn btn-primary btn-lg w-100">Passwort-Zurücksetzungslink senden</button>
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

