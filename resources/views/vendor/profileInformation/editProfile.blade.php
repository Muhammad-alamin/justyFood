@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-inner card-inner-lg">
                                        <div class="nk-block-head">
                                            <div class="nk-block-head-content">
                                                <h4 class="nk-block-title">Profil</h4>
                                                <div class="nk-block-des">
                                                    <p>Info bearbeiten</p>
                                                </div>
                                            </div>
                                        </div>
                                        <form action="{{route('vendor.profile.information.update',encrypt($user->id))}}" method="post">
                                            @csrf
                                            @method('put')
                                            <div class="form-group">
                                                <label for="name" class="form-label">Name</label>
                                                <input type="text" name="name" class="form-control form-control-lg" id="name" value="{{old('name', isset($user)?$user->name:null)}}" placeholder="Geben Sie den Benutzernamen ein">
                                                @error('name')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="email" class="form-label">E-Mail</label>
                                                <input type="email" name="email" class="form-control form-control-lg" id="email" value="{{old('email', isset($user)?$user->email:null)}}" placeholder="Geben Sie die E-Mail-Adresse des Benutzers ein">
                                                @error('email')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>

                                            <div class="form-group">
                                                <label for="email" class="form-label">Handynummer (optional)</label>
                                                <input type="text" name="mobile" class="form-control form-control-lg" id="mobile" value="{{old('mobile', isset($user)?$user->mobile:null)}}" placeholder="Geben Sie Ihre gültige Handynummer ein">
                                                @error('mobile')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Adresse</label>
                                                <input type="text" name="address" class="form-control form-control-lg" id="address" value="{{old('address', isset($user)?$user->address:null)}}" placeholder="Geben Sie Ihre Adresse ein">
                                                @error('address')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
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
                                            <div class="form-group">
                                                <label for="city" class="form-label">Stadt</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="city" class="form-control form-control-lg" id="city"
                                                           value="{{ old('city', isset($user) ? $user->city : null) }}" placeholder="Geben Sie Ihre Stadt ein">
                                                    @error('city')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Bundesland</label>
                                                <input type="text" name="state" class="form-control form-control-lg" id="state" value="{{old('state', isset($user)?$user->state:null)}}" placeholder="Geben Sie Ihr Bundesland ein">
                                                @error('state')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Postleitzahl</label>
                                                <input type="text" name="zip" class="form-control form-control-lg" id="zip" value="{{old('zip', isset($user)?$user->zip:null)}}" placeholder="Geben Sie Ihre Postleitzahl ein">
                                                @error('zip')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Website-Link (optional)</label>
                                                <input type="text" name="website" class="form-control"
                                                value="{{ old('user_website', auth()->user()->user_website ?? '') }}"
                                                placeholder="https://website.com">
                                                @error('website')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">Facebook-Link (optional)</label>
                                                <input type="text" name="facebook" class="form-control"
                                                value="{{ old('user_fb', auth()->user()->user_fb ?? '') }}"
                                                placeholder="https://facebook.com">
                                                @error('facebook')<i class="text-danger">{{$message}}</i>@enderror
                                            </div>
                                            {{-- <div class="form-group">
                                                <label class="form-label" for="default-06">Select Role</label>
                                                <div class="form-control-wrap ">
                                                    <div class="form-control-select">
                                                        <select class="form-control" id="default-06" name="role_as">
                                                            <option selected="" disabled="" >Select Role</option>
                                                            <option  value="vendor" {{$user->role_as == "vendor" ? 'selected' : ''}}>Vendor</option>
                                                            <option  value="manager" {{$user->role_as == "manager" ? 'selected' : ''}}>Manager</option>
                                                            <option  value="employee" {{$user->role_as == "employee" ? 'selected' : ''}}>Employee</option>
                                                            <option  value="customer" {{$user->role_as == 'customer' ? 'selected' : ''}}>Customer</option>
                                                        </select>
                                                        @error('role_as')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="name" class="form-label">NID Number</label>
                                                <input type="text" name="nid" class="form-control form-control-lg" id="nid" value="{{old('nid', isset($user)?$user->nid:null)}}" placeholder="Enter Nid Number">
                                                @error('nid')<i class="text-danger">{{$message}}</i>@enderror
                                            </div> --}}
                                            {{-- <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="product_status" class="form-label">Benutzerstatus</label>
                                                            <div class="form-check">
                                                                <input type="radio" name="status" class="form-check-input" @if(old('status',isset($user)?$user->status:null)  == 'Active') checked @endif value="Active" id="Active">
                                                                <label  for="active">Aktiv</label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input type="radio" name="status" class="form-check-input" @if(old('status',isset($user)?$user->status:null)  == 'Inactive') checked @endif value="Inactive" id="Inactive">
                                                                <label for="inactive">Inaktiv</label>
                                                            </div>
                                                            @error('status')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div> --}}
                                            <div class="form-group">
                                                <label class="form-label" for="password">Passwort</label>
                                                <div class="form-control-wrap">
                                                    <a href="#" class="form-icon form-icon-right passcode-switch" data-target="password">
                                                        <em class="passcode-icon icon-show icon ni ni-eye"></em>
                                                        <em class="passcode-icon icon-hide icon ni ni-eye-off"></em>
                                                    </a>
                                                    <input type="password" name="password" class="form-control form-control-lg" id="password" placeholder="Geben Sie das Benutzerpasswort ein">
                                                    @error('password')<i class="text-danger">{{$message}}</i>@enderror
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="form-label" for="password">Passwort bestätigen</label>
                                                <div class="form-control-wrap">
                                                    <input type="password" name="password_confirmation" class="form-control form-control-lg" id="password_confirmation" placeholder="Bestätigen Sie das Passwort">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <button class="btn btn-md btn-primary btn-block">Aktualisieren</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
