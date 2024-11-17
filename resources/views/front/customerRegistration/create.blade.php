@extends('front.layouts.master')
@section('content')
    <!-- Start of Main -->
    <main class="main login-page">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">@lang('public.register_account')</h1>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{ url('/') }}">@lang('public.home')</a></li>
                    <li>@lang('public.login')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->
        <div class="page-content">
            <div class="container">
                <div class="login-popup">
                    <div class="tab tab-nav-boxed tab-nav-center tab-nav-underline">
                        <ul class="nav nav-tabs text-uppercase" role="tablist">
                            <li class="nav-item">
                                <a href="#sign-up" class="nav-link">@lang('public.sign_up')</a>
                            </li>
                        </ul>
                        <div class=" align-items-center">
                            <form method="post" action="{{ route('customer.store') }}">
                                @csrf
                                <div class="tab-pane " id="">
                                    <div class="form-group">
                                        <label>@lang('public.username')</label>
                                    <input type="text" class="form-control" name="username" id="username" oninvalid="this.setCustomValidity('Bitte füllen Sie dieses Feld aus')" required >
                                        @error('username')<i class="text-danger" style="color: red">{{ $message }}</i>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label>@lang('public.email')</label>
                                        <input type="email" class="form-control" name="email" id="email" oninvalid="this.setCustomValidity('Bitte füllen Sie dieses Feld aus')"  required>
                                        @error('email')<i class="text-danger" style="color: red">{{ $message }}</i>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label>@lang('public.mobile')</label>
                                        <input type="text" class="form-control" name="mobile" id="mobile" oninvalid="this.setCustomValidity('Bitte füllen Sie dieses Feld aus')" required>
                                        @error('mobile')<i class="text-danger" style="color: red">{{ $message }}</i>@enderror
                                    </div>
                                    <div class="form-group mb-0">
                                        <label>@lang('public.password')</label>
                                        <input type="password" class="form-control" name="password" id="password" oninvalid="this.setCustomValidity('Bitte füllen Sie dieses Feld aus')"  required>
                                        @error('password')<i class="text-danger" style="color: red">{{ $message }}</i>@enderror
                                    </div>
                                    <div class="form-group mb-0">
                                        <label>@lang('public.confirm_password')</label>
                                        <input type="password" class="form-control" name="password_confirmation" id="confirmed_password" oninvalid="this.setCustomValidity('Bitte füllen Sie dieses Feld aus')"  required>
                                    </div>
                                    <div class="form-checkbox d-flex align-items-center justify-content-between">
                                        <input type="checkbox" class="custom-checkbox" id="remember1" name="remember1">
                                        <label for="remember1">@lang('public.remember_me')</label>
                                        <a href="{{ route('password.request') }}">@lang('public.forgot_password')</a>
                                    </div>
                                    <div class="form-note-s2 text-center pt-4"> @lang('public.already_have_account') <a href="{{ route('login') }}">@lang('public.sign_in')</a>
                                    </div>
                                    <br>
                                    <button type="submit" class="btn btn-primary">@lang('public.sign_up_button')</button>
                                </div>
                            </form>
                        </div>
                        {{-- <p class="text-center">@lang('public.sign_in_with_social')</p>
                        <div class="social-icons social-icon-border-color d-flex justify-content-center">
                            <a href="javascript:void(0)" class="social-icon social-facebook w-icon-facebook">@lang('public.social_facebook')</a>
                            <a href="javascript:void(0)" class="social-icon social-twitter w-icon-twitter">@lang('public.social_twitter')</a>
                            <a href="javascript:void(0)" class="social-icon social-google fab fa-google">@lang('public.social_google')</a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- End of Main -->

    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Get the form element
    const form = document.querySelector('form');

    // Add an event listener for form submission
    form.addEventListener('submit', function(event) {
        const fields = form.querySelectorAll('input[required]');
        let valid = true;

        fields.forEach(function(field) {
            if (!field.value) {
                valid = false;
                // Check if a custom message exists, if not use a default one
                let message = field.dataset.errorMessage || 'Dieses Feld ist erforderlich.';
                field.setCustomValidity(message);
            } else {
                field.setCustomValidity('');
            }
        });

        if (!valid) {
            event.preventDefault(); // Prevent form submission if validation fails
            // Trigger a change event to show the error message
            fields.forEach(function(field) {
                field.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
    });

    // Add a change event listener to display the error messages
    const inputs = form.querySelectorAll('input[required]');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            // Reset the validity state
            input.setCustomValidity('');
        });
    });
});
</script>

@endsection
