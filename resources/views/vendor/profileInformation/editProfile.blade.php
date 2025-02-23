@extends('vendor.layouts.master')

@section('content')
    <style>
        .body-content {
            margin-top: 20px;
        }

        .card-header {
            background-color: #f8f9fa;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .required::after {
            content: " *";
            color: red;
        }
    </style>
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <form method="post"
                  action="{{ route('vendor.profile.information.update', encrypt($user->id)) }}"
                  enctype="multipart/form-data">
                @csrf
                @method('put')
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
                                            d="M1.5 2A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2zm13 1a.5.5 0 0 1 .5.5v6l-3.775-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12v.54A.505.505 0 0 1 1 12.5v-9a.5 0 0 1 .5-.5z">
                                        </path>
                                    </svg>
                                    Header hochladen
                                </button>
                                <input type="file" id="headerImage" name="header_image" style="display: none;"
                                       accept="image/*">
                            </div>
                            <script>
                                document.getElementById('uploadHeaderButton').addEventListener('click', function () {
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                     fill="currentColor" class="bi bi-patch-check-fill text-success"
                                     viewBox="0 0 16 16">
                                    <path
                                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                    </path>
                                </svg>
                            @endif
                        </h4>
                        <!-- /. End Title -->

                        <ul class="fs-14 fw-medium list-inline list-separator mb-0 mb-2 text-muted justify-content-center">
                            <li class="list-inline-item">
                                <i class="fa-solid fa-phone me-2"></i>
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
                                        d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5 0 0 1-.5-.5zM8 8a.5.5 0 0 1 .5.5V10H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V11H6a.5 0 0 1 0-1h1.5V8.5A.5 0 0 1 8 8" />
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
                                           value="{{ old('name', auth()->user()->name ?? null) }}" placeholder="Name"
                                           required>
                                    @error('name')
                                    <i class="text-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Telefon</label>
                                    <input type="text" class="form-control" name="mobile"
                                           value="{{ old('mobile', auth()->user()->mobile ?? null) }}"
                                           placeholder="01xxxxxxxxx">
                                    @error('mobile')
                                    <i class="text-danger">{{ $message }}</i>
                                    @enderror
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
                                    @error('email')
                                    <i class="text-danger">{{ $message }}</i>
                                    @enderror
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
                                    @error('address')
                                    <i class="text-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-lg-6">
                                 <div class="form-group">
                                    <label class="form-label" for="default-06">Land auswählen</label>
                                    <div class="form-control-wrap ">
                                        <div class="form-control-select">
                                            <select class="form-control" id="default-06" name="country">
                                                <option selected="" disabled="">Land auswählen</option>
                                                @php
                                                    $countries = [
                                                        'Afghanistan' => 'Afghanistan',
                                                        'Albania' => 'Albanien',
                                                        'Algeria' => 'Algerien',
                                                         'Andorra' => 'Andorra',
                                                        'Angola' => 'Angola',
                                                        'Antigua and Barbuda' => 'Antigua und Barbuda',
                                                        'Argentina' => 'Argentinien',
                                                        'Armenia' => 'Armenien',
                                                        'Australia' => 'Australien',
                                                        'Austria' => 'Österreich',
                                                        'Azerbaijan' => 'Aserbaidschan',
                                                        'Bahamas' => 'Bahamas',
                                                        'Bahrain' => 'Bahrain',
                                                        'Bangladesh' => 'Bangladesch',
                                                        'Barbados' => 'Barbados',
                                                        'Belarus' => 'Weißrussland',
                                                        'Belgium' => 'Belgien',
                                                        'Belize' => 'Belize',
                                                        'Benin' => 'Benin',
                                                        'Bhutan' => 'Bhutan',
                                                        'Bolivia' => 'Bolivien',
                                                         'Bosnia and Herzegovina' => 'Bosnien und Herzegowina',
                                                        'Botswana' => 'Botswana',
                                                        'Brazil' => 'Brasilien',
                                                         'Brunei' => 'Brunei',
                                                        'Bulgaria' => 'Bulgarien',
                                                        'Burkina Faso' => 'Burkina Faso',
                                                        'Burundi' => 'Burundi',
                                                         'Cabo Verde' => 'Kap Verde',
                                                        'Cambodia' => 'Kambodscha',
                                                        'Cameroon' => 'Kamerun',
                                                        'Canada' => 'Kanada',
                                                        'Central African Republic' => 'Zentralafrikanische Republik',
                                                        'Chad' => 'Tschad',
                                                        'Chile' => 'Chile',
                                                        'China' => 'China',
                                                        'Colombia' => 'Kolumbien',
                                                        'Comoros' => 'Komoren',
                                                        'Congo' => 'Kongo',
                                                        'Costa Rica' => 'Costa Rica',
                                                        'Croatia' => 'Kroatien',
                                                        'Cuba' => 'Kuba',
                                                        'Cyprus' => 'Zypern',
                                                        'Czech Republic' => 'Tschechien',
                                                        'Denmark' => 'Dänemark',
                                                        'Djibouti' => 'Dschibuti',
                                                        'Dominica' => 'Dominica',
                                                        'Dominican Republic' => 'Dominikanische Republik',
                                                        'Ecuador' => 'Ecuador',
                                                        'Egypt' => 'Ägypten',
                                                        'El Salvador' => 'El Salvador',
                                                        'Equatorial Guinea' => 'Äquatorialguinea',
                                                        'Eritrea' => 'Eritrea',
                                                        'Estonia' => 'Estland',
                                                         'Eswatini' => 'Eswatini',
                                                        'Ethiopia' => 'Äthiopien',
                                                        'Fiji' => 'Fidschi',
                                                        'Finland' => 'Finnland',
                                                        'France' => 'Frankreich',
                                                        'Gabon' => 'Gabun',
                                                        'Gambia' => 'Gambia',
                                                        'Georgia' => 'Georgien',
                                                        'Germany' => 'Deutschland',
                                                        'Ghana' => 'Ghana',
                                                        'Greece' => 'Griechenland',
                                                        'Grenada' => 'Grenada',
                                                        'Guatemala' => 'Guatemala',
                                                        'Guinea' => 'Guinea',
                                                        'Guinea-Bissau' => 'Guinea-Bissau',
                                                        'Guyana' => 'Guyana',
                                                        'Haiti' => 'Haiti',
                                                        'Honduras' => 'Honduras',
                                                        'Hungary' => 'Ungarn',
                                                        'Iceland' => 'Island',
                                                        'India' => 'Indien',
                                                        'Indonesia' => 'Indonesien',
                                                        'Iran' => 'Iran',
                                                        'Iraq' => 'Irak',
                                                        'Ireland' => 'Irland',
                                                        'Israel' => 'Israel',
                                                        'Italy' => 'Italien',
                                                        'Jamaica' => 'Jamaika',
                                                        'Japan' => 'Japan',
                                                        'Jordan' => 'Jordanien',
                                                        'Kazakhstan' => 'Kasachstan',
                                                        'Kenya' => 'Kenia',
                                                        'Kiribati' => 'Kiribati',
                                                         'Kuwait' => 'Kuwait',
                                                        'Kyrgyzstan' => 'Kirgistan',
                                                        'Laos' => 'Laos',
                                                        'Latvia' => 'Lettland',
                                                        'Lebanon' => 'Libanon',
                                                        'Lesotho' => 'Lesotho',
                                                        'Liberia' => 'Liberia',
                                                         'Libya' => 'Libyen',
                                                        'Liechtenstein' => 'Liechtenstein',
                                                        'Lithuania' => 'Litauen',
                                                        'Luxembourg' => 'Luxemburg',
                                                         'Madagascar' => 'Madagaskar',
                                                        'Malawi' => 'Malawi',
                                                        'Malaysia' => 'Malaysia',
                                                        'Maldives' => 'Malediven',
                                                        'Mali' => 'Mali',
                                                        'Malta' => 'Malta',
                                                        'Marshall Islands' => 'Marshallinseln',
                                                        'Mauritania' => 'Mauretanien',
                                                        'Mauritius' => 'Mauritius',
                                                        'Mexico' => 'Mexiko',
                                                         'Micronesia' => 'Mikronesien',
                                                        'Moldova' => 'Moldawien',
                                                        'Monaco' => 'Monaco',
                                                        'Mongolia' => 'Mongolei',
                                                        'Montenegro' => 'Montenegro',
                                                        'Morocco' => 'Marokko',
                                                        'Mozambique' => 'Mosambik',
                                                        'Myanmar' => 'Myanmar',
                                                        'Namibia' => 'Namibia',
                                                        'Nauru' => 'Nauru',
                                                        'Nepal' => 'Nepal',
                                                        'Netherlands' => 'Niederlande',
                                                        'New Zealand' => 'Neuseeland',
                                                        'Nicaragua' => 'Nicaragua',
                                                        'Niger' => 'Niger',
                                                        'Nigeria' => 'Nigeria',
                                                         'North Korea' => 'Nordkorea',
                                                        'North Macedonia' => 'Nordmazedonien',
                                                        'Norway' => 'Norwegen',
                                                        'Oman' => 'Oman',
                                                        'Pakistan' => 'Pakistan',
                                                        'Palau' => 'Palau',
                                                         'Palestine' => 'Palästina',
                                                        'Panama' => 'Panama',
                                                         'Papua New Guinea' => 'Papua-Neuguinea',
                                                        'Paraguay' => 'Paraguay',
                                                        'Peru' => 'Peru',
                                                        'Philippines' => 'Philippinen',
                                                        'Poland' => 'Polen',
                                                        'Portugal' => 'Portugal',
                                                        'Qatar' => 'Katar',
                                                        'Romania' => 'Rumänien',
                                                        'Russia' => 'Russische Föderation',
                                                        'Rwanda' => 'Ruanda',
                                                         'Saint Kitts and Nevis' => 'St. Kitts und Nevis',
                                                        'Saint Lucia' => 'St. Lucia',
                                                         'Saint Vincent and the Grenadines' => 'St. Vincent und die Grenadinen',
                                                        'Samoa' => 'Samoa',
                                                        'San Marino' => 'San Marino',
                                                         'Sao Tome and Principe' => 'São Tomé und Príncipe',
                                                        'Saudi Arabia' => 'Saudi-Arabien',
                                                        'Senegal' => 'Senegal',
                                                        'Serbia' => 'Serbien',
                                                        'Seychelles' => 'Seychellen',
                                                        'Sierra Leone' => 'Sierra Leone',
                                                        'Singapore' => 'Singapur',
                                                        'Slovakia' => 'Slowakei',
                                                        'Slovenia' => 'Slowenien',
                                                        'Solomon Islands' => 'Salomonen',
                                                        'Somalia' => 'Somalia',
                                                        'South Africa' => 'Südafrika',
                                                         'South Korea' => 'Südkorea',
                                                         'South Sudan' => 'Südsudan',
                                                        'Spain' => 'Spanien',
                                                        'Sri Lanka' => 'Sri Lanka',
                                                        'Sudan' => 'Sudan',
                                                        'Suriname' => 'Suriname',
                                                        'Sweden' => 'Schweden',
                                                        'Switzerland' => 'Schweiz',
                                                        'Syria' => 'Syrien',
                                                        'Taiwan' => 'Taiwan',
                                                        'Tajikistan' => 'Tadschikistan',
                                                        'Tanzania' => 'Tansania',
                                                        'Thailand' => 'Thailand',
                                                        'Timor-Leste' => 'Timor-Leste',
                                                        'Togo' => 'Togo',
                                                        'Tonga' => 'Tonga',
                                                         'Trinidad and Tobago' => 'Trinidad und Tobago',
                                                        'Tunisia' => 'Tunesien',
                                                        'Turkey' => 'Türkei',
                                                        'Turkmenistan' => 'Turkmenistan',
                                                        'Tuvalu' => 'Tuvalu',
                                                        'Uganda' => 'Uganda',
                                                        'Ukraine' => 'Ukraine',
                                                        'United Arab Emirates' => 'Vereinigte Arabische Emirate',
                                                        'United Kingdom' => 'Vereinigtes Königreich',
                                                        'United States' => 'Vereinigte Staaten',
                                                        'Uruguay' => 'Uruguay',
                                                        'Uzbekistan' => 'Usbekistan',
                                                        'Vanuatu' => 'Vanuatu',
                                                         'Vatican City' => 'Heiliger Stuhl (Vatikanstadt)',
                                                        'Venezuela' => 'Venezuela',
                                                        'Vietnam' => 'Vietnam',
                                                        'Yemen' => 'Jemen',
                                                        'Zambia' => 'Sambia',
                                                        'Zimbabwe' => 'Simbabwe'
                                                    ];
                                                @endphp
                                                @foreach($countries as $english => $german)
                                                    <option value="{{ $english }}" {{ old('country', isset($user) ? $user->country : null) == $english ? 'selected' : '' }}>{{ $german }}</option>
                                                @endforeach
                                            </select>
                                            @error('country')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                    </div>
                                  </div>
                            </div>
                            <div class="col-lg-6">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Facebook-Link</label>
                                    <input type="url" class="form-control" name="facebook"
                                           value="{{ old('facebook', auth()->user()->user_fb ?? null) }}"
                                           placeholder="https://facebook.com/yourpage">
                                    @error('user_fb')
                                    <i class="text-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <!-- end /. form group -->
                            </div>

                            <div class="col-lg-6">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Webseiten-Link</label>
                                    <input type="url" class="form-control" name="website"
                                           value="{{ old('website', auth()->user()->user_website ?? null) }}"
                                           placeholder="https://yourwebsite.com">
                                    @error('user_website')
                                    <i class="text-danger">{{ $message }}</i>
                                    @enderror
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-lg-6">
                                <!-- start form group -->
                                <!-- Add file input for profile picture -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Profilbild für ein neues Profil</label>
                                    <input type="file" class="form-control" id="image" name="image"
                                           placeholder="Profilbild für ein neues Profil" style="height: 38px;">
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-12">
                                <!-- start form group -->
                                <div class="form-group">
                                    <label class=" fw-medium mb-2">Beschreibung</label>
                                    <textarea class="form-control" name="description" rows="7"
                                              placeholder="Bitte geben Sie bis zu 4000 Zeichen ein.">{{ old('user_description', auth()->user()->user_description ?? '') }}</textarea>
                                </div>
                                <!-- end /. form group -->
                            </div>
                            <div class="col-sm-12">
                                <hr>
                            </div>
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
