@extends('front.dashboard.layouts.master')
@section('content')
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <form method="post" action="{{ route('customer.update.profile', encrypt(auth()->user()->id)) }}"
                enctype="multipart/form-data">
                @csrf
                <!-- Start Page Header -->
                <div class="card mb-3 p-3">
                    <!-- Profile Cover -->
                    <div class="profile-cover">
                        <div class="profile-cover-img-wrapper">
                            <img class="profile-cover-img"
                                src="{{ asset('images/user-header-image/' . auth()->user()->header_image) }}"
                                alt="">
                            <div class="end-0 me-3 mt-3 position-absolute top-0">
                                <button type="button" id="uploadHeaderButton"
                                    class="align-items-center btn btn-light btn-sm d-flex fw-medium gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        fill="currentColor" class="bi bi-card-image" viewBox="0 0 16 16">
                                        <path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"></path>
                                        <path
                                            d="M1.5 2A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2zm13 1a.5.5 0 0 1 .5.5v6l-3.775-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12v.54A.505.505 0 0 1 1 12.5v-9a.5.5 0 0 1 .5-.5z">
                                        </path>
                                    </svg>
                                    Header hochladen
                                </button>
                                <input type="file" id="headerImage" name="header_image" style="display: none;"
                                    accept="image/*">
                            </div>
                            <script>
                                document.getElementById('uploadHeaderButton').addEventListener('click', function() {
                                    document.getElementById('headerImage').click();
                                });
                            </script>

                        </div>
                    </div>
                    <!-- /. End Profile Cover -->
                    <div class="text-center">
                        <!-- Start Image -->
                        <img class="bg-white p-1 position-relative profile-cover-avatar rounded-circle shadow"
                            src="{{ asset('storage/users-avatar/' . auth()->user()->avatar) }}"
                            alt="">
                        <!-- /. End Image -->

                        <!-- Start Title -->
                        <h4 class="align-items-center justify-content-center d-flex gap-2 mt-3 mb-2 fw-semibold">
                            {{ auth()->user()->name }}
                            @if (auth()->user()->is_verified)
                                <!-- Assuming there's an 'is_verified' column -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                                    class="bi bi-patch-check-fill text-success" viewBox="0 0 16 16">
                                    <path
                                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                    </path>
                                </svg>
                            @endif
                        </h4>
                        <!-- /. End Title -->

                        <ul class="fs-14 fw-medium list-inline list-separator mb-0 mb-2 text-muted justify-content-center">
                            <li class="list-inline-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-buildings me-1" viewBox="0 0 16 16">
                                    <path
                                        d="M14.763.075A.5.5 0 0 1 15 .5v15a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5V14h-1v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V10a.5.5 0 0 1 .342-.474L6 7.64V4.5a.5.5 0 0 1 .276-.447l8-4a.5.5 0 0 1 .487.022ZM6 8.694 1 10.36V15h5zM7 15h2v-1.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 .5.5V15h2V1.309l-7 3.5z" />
                                    <path
                                        d="M2 11h1v1H2zm2 0h1v1H4zm-2 2h1v1H2zm2 0h1v1H4zm4-4h1v1H8zm2 0h1v1h-1zm-2 2h1v1H8zm2 0h1v1h-1zm2-2h1v1h-1zm0 2h1v1h-1zM8 7h1v1H8zm2 0h1v1h-1zm2 0h1v1h-1zM8 5h1v1H8zm2 0h1v1h-1zm2 0h1v1h-1zm0-2h1v1h-1z" />
                                </svg>
                                <span>{{ auth()->user()->mobile ?? 'Nicht angegeben' }}</span>
                            </li>
                            <li class="list-inline-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-geo-alt me-1" viewBox="0 0 16 16">
                                    <path
                                        d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10" />
                                    <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                </svg>
                                <a href="#">{{ auth()->user()->address ?? 'Standort unbekannt' }}</a>
                            </li>
                            <li class="list-inline-item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-calendar2-plus me-1" viewBox="0 0 16 16">
                                    <path
                                        d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M2 2a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z" />
                                    <path
                                        d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5zM8 8a.5.5 0 0 1 .5.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5.5 0 0 1 0-1h1.5V8.5A.5.5 0 0 1 8 8" />
                                </svg>
                                <span>Beigetreten {{ auth()->user()->created_at->format('M Y') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- /. End Page Header -->

                <div class="card mb-4">
                    <div class="card-header position-relative">
                        <h6 class="fs-17 fw-semi-bold mb-0">Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-sm-6 col-lg-4">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class="required fw-medium mb-2">Name</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ old('name', auth()->user()->name ?? null) }}" placeholder="Name" required>
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Telefon</label>
                                    <input type="number" class="form-control" name="mobile"
                                        value="{{ old('mobile', auth()->user()->mobile ?? null) }}"
                                        placeholder="(123) 456 - 789">
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-lg-4">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class="required fw-medium mb-2">E-Mail-Adresse</label>
                                    <input type="email" class="form-control" name="email"
                                        value="{{ old('email', auth()->user()->email ?? null) }}"
                                        placeholder="example@email.com" required>
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-lg-6">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Adresse</label>
                                    <input type="text" class="form-control" name="address"
                                        value="{{ old('address', auth()->user()->address ?? null) }}"
                                        placeholder="Bitte geben Sie Ihre gültige Adresse ein.">
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-lg-6">
                                <!-- start form group -->
                                <!-- Add file input for profile picture -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Profilbild für ein neues Profil</label>
                                    <input type="file" class="form-control" id="image" name="image" placeholder="Profilbild für ein neues Profil">
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-12">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Beschreibung</label>
                                    <textarea class="form-control" name="description" rows="7" placeholder="Bitte geben Sie bis zu 4000 Zeichen ein.">{{ old('user_description', auth()->user()->user_description ?? '') }}</textarea>
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-sm-12">
                                <hr>
                            </div>
                           {{-- <div class="col-sm-6 col-md-12 col-lg-6">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class="fw-medium mb-2">Facebook-Link<span
                                            class="fs-13 ms-1 text-muted">(optional)</span></label>
                                    <input type="text" name="facebook" class="form-control"
                                        value="{{ old('user_fb', auth()->user()->user_fb ?? '') }}"
                                        placeholder="https://facebook.com">
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-sm-6 col-md-12 col-lg-6">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class="fw-medium mb-2">Website-Link<span
                                            class="fs-13 ms-1 text-muted">(optional)</span></label>
                                    <input type="text" name="website" class="form-control"
                                        value="{{ old('user_website', auth()->user()->user_website ?? '') }}"
                                        placeholder="https://website.com">
                                </div>
                                <!-- end /. form group -->
                            </div> --}}
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header position-relative">
                        <h6 class="fs-17 fw-semi-bold mb-0">Passwort ändern</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <!-- start form group -->
                                <div class="">
                                    <label class="required fw-medium mb-2">Aktuelles Passwort</label>
                                    <input type="password" name="cur_password" class="form-control">
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-sm-6">
                                <!-- start form group -->
                                <div class="">
                                    <label class="required fw-medium mb-2">Neues Passwort</label>
                                    <input type="password" name="new_password" class="form-control">
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-sm-12">
                                <!-- start form group -->
                                <div class="">
                                    <label class="required fw-medium mb-2">Passwort bestätigen</label>
                                    <input type="password" name="conf_password" class="form-control">
                                </div>
                                <!-- end /. form group -->
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary hstack gap-2">
                    <span>Informationen aktualisieren</span>
                </button>
        </div>

        </form>
    </div>
    <!--/.body content-->
@endsection
