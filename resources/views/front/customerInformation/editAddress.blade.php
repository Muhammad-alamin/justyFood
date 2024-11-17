@extends('front.layouts.master')
@section('content')

    <!-- Start of Main -->
    <main class="main">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">@lang('public.my_account')</h1>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="demo1.html">@lang('public.home')</a></li>
                    <li>@lang('public.my_account')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content pt-2">
            <div class="container">
                <div class="tab tab-vertical ">
                    <ul class="nav nav-tabs mb-6">
                        <li class="link-item">
                            <a href="{{ route('customer.dashboard', encrypt(auth()->user()->id)) }}">@lang('public.dashboard')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('customer.orders') }}">@lang('public.orders')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('customer.edit', encrypt(auth()->user()->id)) }}">@lang('public.account_details')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('customer.address') }}">@lang('public.address')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('wishlist') }}">@lang('public.wishlist')</a>
                        </li>
                        <li class="link-item">
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <em class="icon ni ni-signout"></em><span>@lang('public.logout')</span>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>

                    <div class="tab-pane" id="account-addresses">
                        <div class="icon-box icon-box-side icon-box-light">
                            <span class="icon-box-icon icon-map-marker">
                                <i class="w-icon-map-marker"></i>
                            </span>
                            <div class="icon-box-content">
                                <h4 class="icon-box-title mb-0 ls-normal">@lang('public.addresses')</h4>
                            </div>
                        </div>
                        <!-- <p>@lang('public.the_following_addresses')</p> -->
                        <div class="row">
                            <div class="col-sm-12 mb-12">
                                <form action="{{ route('customer.address.update', encrypt(auth()->user()->id)) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="ecommerce-address billing-address pr-lg-8">
                                        <h4 class="title title-underline ls-25 font-weight-bold">@lang('public.billing_address')</h4>
                                        <div class="row gutter-sm">
                                            <div class="col-xs-12">
                                                <div class="form-group">
                                                    <label>@lang('public.full_name')</label>
                                                    <input type="text" class="form-control form-control-md" value="{{ old('name', isset(auth()->user()->name) ? auth()->user()->name : null) }}" name="name" id="name">
                                                    @error('name')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row gutter-sm">
                                            <div class="col-xs-12">
                                                <div class="form-group">
                                                    <label>@lang('public.email')</label>
                                                    <input type="text" class="form-control form-control-md" value="{{ old('email', isset(auth()->user()->email) ? auth()->user()->email : null) }}" name="email" id="email">
                                                    @error('email')<i class="text-danger">{{ $message }}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>@lang('public.mobile')</label>
                                            <input type="text" placeholder="@lang('public.house_number_street_name')"
                                                class="form-control form-control-md mb-2" value="{{ old('mobile', isset(auth()->user()->mobile) ? auth()->user()->mobile : null) }}" name="mobile" id="mobile">
                                            @error('mobile')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <div class="form-group">
                                            <label>@lang('public.country')</label>
                                            <div class="select">
                                                <select name="country" id="country" class="form-control form-control-md">
                                                    @if(auth()->user()->country != null)
                                                        <option value="{{ auth()->user()->country }}">{{ auth()->user()->country }}</option>
                                                    @else
                                                    <option value="Afghanistan">Afghanistan</option>
                                                        <option value="Åland Islands">Åland-Inseln</option>
                                                        <option value="Albania">Albanien</option>
                                                        <option value="Algeria">Algerien</option>
                                                        <option value="American Samoa">Amerikanisch-Samoa</option>
                                                        <option value="Andorra">Andorra</option>
                                                        <option value="Angola">Angola</option>
                                                        <option value="Anguilla">Anguilla</option>
                                                        <option value="Antarctica">Antarktis</option>
                                                        <option value="Antigua and Barbuda">Antigua und Barbuda</option>
                                                        <option value="Argentina">Argentinien</option>
                                                        <option value="Armenia">Armenien</option>
                                                        <option value="Aruba">Aruba</option>
                                                        <option value="Australia">Australien</option>
                                                        <option value="Austria">Österreich</option>
                                                        <option value="Azerbaijan">Aserbaidschan</option>
                                                        <option value="Bahamas">Bahamas</option>
                                                        <option value="Bahrain">Bahrain</option>
                                                        <option value="Bangladesh">Bangladesch</option>
                                                        <option value="Barbados">Barbados</option>
                                                        <option value="Belarus">Weißrussland</option>
                                                        <option value="Belgium">Belgien</option>
                                                        <option value="Belize">Belize</option>
                                                        <option value="Benin">Benin</option>
                                                        <option value="Bermuda">Bermuda</option>
                                                        <option value="Bhutan">Bhutan</option>
                                                        <option value="Bolivia">Bolivien</option>
                                                        <option value="Bosnia and Herzegovina">Bosnien und Herzegowina</option>
                                                        <option value="Botswana">Botswana</option>
                                                        <option value="Bouvet Island">Bouvetinsel</option>
                                                        <option value="Brazil">Brasilien</option>
                                                        <option value="British Indian Ocean Territory">Britisches Territorium im Indischen Ozean</option>
                                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                                        <option value="Bulgaria">Bulgarien</option>
                                                        <option value="Burkina Faso">Burkina Faso</option>
                                                        <option value="Burundi">Burundi</option>
                                                        <option value="Cambodia">Kambodscha</option>
                                                        <option value="Cameroon">Kamerun</option>
                                                        <option value="Canada">Kanada</option>
                                                        <option value="Cape Verde">Kap Verde</option>
                                                        <option value="Cayman Islands">Kaimaninseln</option>
                                                        <option value="Central African Republic">Zentralafrikanische Republik</option>
                                                        <option value="Chad">Tschad</option>
                                                        <option value="Chile">Chile</option>
                                                        <option value="China">China</option>
                                                        <option value="Christmas Island">Weihnachtsinsel</option>
                                                        <option value="Cocos (Keeling) Islands">Kokosinseln</option>
                                                        <option value="Colombia">Kolumbien</option>
                                                        <option value="Comoros">Komoren</option>
                                                        <option value="Congo">Kongo</option>
                                                        <option value="Congo, The Democratic Republic of The">Demokratische Republik Kongo</option>
                                                        <option value="Cook Islands">Cookinseln</option>
                                                        <option value="Costa Rica">Costa Rica</option>
                                                        <option value="Cote D'ivoire">Elfenbeinküste</option>
                                                        <option value="Croatia">Kroatien</option>
                                                        <option value="Cuba">Kuba</option>
                                                        <option value="Cyprus">Zypern</option>
                                                        <option value="Czech Republic">Tschechische Republik</option>
                                                        <option value="Denmark">Dänemark</option>
                                                        <option value="Djibouti">Dschibuti</option>
                                                        <option value="Dominica">Dominica</option>
                                                        <option value="Dominican Republic">Dominikanische Republik</option>
                                                        <option value="Ecuador">Ecuador</option>
                                                        <option value="Egypt">Ägypten</option>
                                                        <option value="El Salvador">El Salvador</option>
                                                        <option value="Equatorial Guinea">Äquatorialguinea</option>
                                                        <option value="Eritrea">Eritrea</option>
                                                        <option value="Estonia">Estland</option>
                                                        <option value="Ethiopia">Äthiopien</option>
                                                        <option value="Falkland Islands (Malvinas)">Falklandinseln (Malvinas)</option>
                                                        <option value="Faroe Islands">Färöer-Inseln</option>
                                                        <option value="Fiji">Fidschi</option>
                                                        <option value="Finland">Finnland</option>
                                                        <option value="France">Frankreich</option>
                                                        <option value="French Guiana">Französisch-Guayana</option>
                                                        <option value="French Polynesia">Französisch-Polynesien</option>
                                                        <option value="French Southern Territories">Französische Süd- und Antarktisgebiete</option>
                                                        <option value="Gabon">Gabun</option>
                                                        <option value="Gambia">Gambia</option>
                                                        <option value="Georgia">Georgien</option>
                                                        <option value="Germany">Deutschland</option>
                                                        <option value="Ghana">Ghana</option>
                                                        <option value="Gibraltar">Gibraltar</option>
                                                        <option value="Greece">Griechenland</option>
                                                        <option value="Greenland">Grönland</option>
                                                        <option value="Grenada">Grenada</option>
                                                        <option value="Guadeloupe">Guadeloupe</option>
                                                        <option value="Guam">Guam</option>
                                                        <option value="Guatemala">Guatemala</option>
                                                        <option value="Guernsey">Guernsey</option>
                                                        <option value="Guinea">Guinea</option>
                                                        <option value="Guinea-bissau">Guinea-Bissau</option>
                                                        <option value="Guyana">Guyana</option>
                                                        <option value="Haiti">Haiti</option>
                                                        <option value="Heard Island and Mcdonald Islands">Heard- und McDonald-Inseln</option>
                                                        <option value="Holy See (Vatican City State)">Heiliger Stuhl (Vatikanstadt)</option>
                                                        <option value="Honduras">Honduras</option>
                                                        <option value="Hong Kong">Hongkong</option>
                                                        <option value="Hungary">Ungarn</option>
                                                        <option value="Iceland">Island</option>
                                                        <option value="India">Indien</option>
                                                        <option value="Indonesia">Indonesien</option>
                                                        <option value="Iran, Islamic Republic of">Iran</option>
                                                        <option value="Iraq">Irak</option>
                                                        <option value="Ireland">Irland</option>
                                                        <option value="Isle of Man">Isle of Man</option>
                                                        <option value="Israel">Israel</option>
                                                        <option value="Italy">Italien</option>
                                                        <option value="Jamaica">Jamaika</option>
                                                        <option value="Japan">Japan</option>
                                                        <option value="Jersey">Jersey</option>
                                                        <option value="Jordan">Jordanien</option>
                                                        <option value="Kazakhstan">Kasachstan</option>
                                                        <option value="Kenya">Kenia</option>
                                                        <option value="Kiribati">Kiribati</option>
                                                        <option value="Korea, Democratic People's Republic of">Nordkorea</option>
                                                        <option value="Korea, Republic of">Südkorea</option>
                                                        <option value="Kuwait">Kuwait</option>
                                                        <option value="Kyrgyzstan">Kirgisistan</option>
                                                        <option value="Lao People's Democratic Republic">Laos</option>
                                                        <option value="Latvia">Lettland</option>
                                                        <option value="Lebanon">Libanon</option>
                                                        <option value="Lesotho">Lesotho</option>
                                                        <option value="Liberia">Liberia</option>
                                                        <option value="Libyan Arab Jamahiriya">Libysch-Arabische Dschamahirija</option>
                                                        <option value="Liechtenstein">Liechtenstein</option>
                                                        <option value="Lithuania">Litauen</option>
                                                        <option value="Luxembourg">Luxemburg</option>
                                                        <option value="Macao">Macao</option>
                                                        <option value="Macedonia, The Former Yugoslav Republic of">Nordmazedonien</option>
                                                        <option value="Madagascar">Madagaskar</option>
                                                        <option value="Malawi">Malawi</option>
                                                        <option value="Malaysia">Malaysia</option>
                                                        <option value="Maldives">Malediven</option>
                                                        <option value="Mali">Mali</option>
                                                        <option value="Malta">Malta</option>
                                                        <option value="Marshall Islands">Marshallinseln</option>
                                                        <option value="Martinique">Martinique</option>
                                                        <option value="Mauritania">Mauretanien</option>
                                                        <option value="Mauritius">Mauritius</option>
                                                        <option value="Mayotte">Mayotte</option>
                                                        <option value="Mexico">Mexiko</option>
                                                        <option value="Micronesia, Federated States of">Mikronesien</option>
                                                        <option value="Moldova, Republic of">Moldau</option>
                                                        <option value="Monaco">Monaco</option>
                                                        <option value="Mongolia">Mongolei</option>
                                                        <option value="Montenegro">Montenegro</option>
                                                        <option value="Montserrat">Montserrat</option>
                                                        <option value="Morocco">Marokko</option>
                                                        <option value="Mozambique">Mosambik</option>
                                                        <option value="Myanmar">Myanmar</option>
                                                        <option value="Namibia">Namibia</option>
                                                        <option value="Nauru">Nauru</option>
                                                        <option value="Nepal">Nepal</option>
                                                        <option value="Netherlands">Niederlande</option>
                                                        <option value="Netherlands Antilles">Niederländische Antillen</option>
                                                        <option value="New Caledonia">Neukaledonien</option>
                                                        <option value="New Zealand">Neuseeland</option>
                                                        <option value="Nicaragua">Nicaragua</option>
                                                        <option value="Niger">Niger</option>
                                                        <option value="Nigeria">Nigeria</option>
                                                        <option value="Niue">Niue</option>
                                                        <option value="Norfolk Island">Norfolkinsel</option>
                                                        <option value="Northern Mariana Islands">Nördliche Marianen</option>
                                                        <option value="Norway">Norwegen</option>
                                                        <option value="Oman">Oman</option>
                                                        <option value="Pakistan">Pakistan</option>
                                                        <option value="Palau">Palau</option>
                                                        <option value="Palestinian Territory, Occupied">Besetztes Palästinensisches Gebiet</option>
                                                        <option value="Panama">Panama</option>
                                                        <option value="Papua New Guinea">Papua-Neuguinea</option>
                                                        <option value="Paraguay">Paraguay</option>
                                                        <option value="Peru">Peru</option>
                                                        <option value="Philippines">Philippinen</option>
                                                        <option value="Pitcairn">Pitcairninseln</option>
                                                        <option value="Poland">Polen</option>
                                                        <option value="Portugal">Portugal</option>
                                                        <option value="Puerto Rico">Puerto Rico</option>
                                                        <option value="Qatar">Katar</option>
                                                        <option value="Reunion">Réunion</option>
                                                        <option value="Romania">Rumänien</option>
                                                        <option value="Russian Federation">Russland</option>
                                                        <option value="Rwanda">Ruanda</option>
                                                        <option value="Saint Helena">St. Helena</option>
                                                        <option value="Saint Kitts and Nevis">St. Kitts und Nevis</option>
                                                        <option value="Saint Lucia">St. Lucia</option>
                                                        <option value="Saint Pierre and Miquelon">Saint-Pierre und Miquelon</option>
                                                        <option value="Saint Vincent and The Grenadines">St. Vincent und die Grenadinen</option>
                                                        <option value="Samoa">Samoa</option>
                                                        <option value="San Marino">San Marino</option>
                                                        <option value="Sao Tome and Principe">São Tomé und Príncipe</option>
                                                        <option value="Saudi Arabia">Saudi-Arabien</option>
                                                        <option value="Senegal">Senegal</option>
                                                        <option value="Serbia">Serbien</option>
                                                        <option value="Seychelles">Seychellen</option>
                                                        <option value="Sierra Leone">Sierra Leone</option>
                                                        <option value="Singapore">Singapur</option>
                                                        <option value="Slovakia">Slowakei</option>
                                                        <option value="Slovenia">Slowenien</option>
                                                        <option value="Solomon Islands">Salomonen</option>
                                                        <option value="Somalia">Somalia</option>
                                                        <option value="South Africa">Südafrika</option>
                                                        <option value="South Georgia and The South Sandwich Islands">Südgeorgien und die Südlichen Sandwichinseln</option>
                                                        <option value="Spain">Spanien</option>
                                                        <option value="Sri Lanka">Sri Lanka</option>
                                                        <option value="Sudan">Sudan</option>
                                                        <option value="Suriname">Suriname</option>
                                                        <option value="Svalbard and Jan Mayen">Svalbard und Jan Mayen</option>
                                                        <option value="Swaziland">Swasiland</option>
                                                        <option value="Sweden">Schweden</option>
                                                        <option value="Switzerland">Schweiz</option>
                                                        <option value="Syrian Arab Republic">Syrien</option>
                                                        <option value="Taiwan, Province of China">Taiwan</option>
                                                        <option value="Tajikistan">Tadschikistan</option>
                                                        <option value="Tanzania, United Republic of">Tansania</option>
                                                        <option value="Thailand">Thailand</option>
                                                        <option value="Timor-leste">Timor-Leste</option>
                                                        <option value="Togo">Togo</option>
                                                        <option value="Tokelau">Tokelau</option>
                                                        <option value="Tonga">Tonga</option>
                                                        <option value="Trinidad and Tobago">Trinidad und Tobago</option>
                                                        <option value="Tunisia">Tunesien</option>
                                                        <option value="Turkey">Türkei</option>
                                                        <option value="Turkmenistan">Turkmenistan</option>
                                                        <option value="Turks and Caicos Islands">Turks- und Caicosinseln</option>
                                                        <option value="Tuvalu">Tuvalu</option>
                                                        <option value="Uganda">Uganda</option>
                                                        <option value="Ukraine">Ukraine</option>
                                                        <option value="United Arab Emirates">Vereinigte Arabische Emirate</option>
                                                        <option value="United Kingdom">Vereinigtes Königreich</option>
                                                        <option value="United States">Vereinigte Staaten</option>
                                                        <option value="United States Minor Outlying Islands">Kleinere Amerikanische Überseeinseln</option>
                                                        <option value="Uruguay">Uruguay</option>
                                                        <option value="Uzbekistan">Usbekistan</option>
                                                        <option value="Vanuatu">Vanuatu</option>
                                                        <option value="Venezuela">Venezuela</option>
                                                        <option value="Viet Nam">Vietnam</option>
                                                        <option value="Virgin Islands, British">Britische Jungferninseln</option>
                                                        <option value="Virgin Islands, U.S.">Amerikanische Jungferninseln</option>
                                                        <option value="Wallis and Futuna">Wallis und Futuna</option>
                                                        <option value="Western Sahara">Westsahara</option>
                                                        <option value="Yemen">Jemen</option>
                                                        <option value="Zambia">Zambia</option>
                                                        <option value="Zimbabwe">Zimbabwe</option>
                                                    @endif
                                                </select>
                                                @error('country')<i class="text-danger">{{ $message }}</i>@enderror
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>@lang('public.city')</label>
                                            <input type="text" placeholder="@lang('public.house_number_street_name')"
                                                class="form-control form-control-md mb-2" value="{{ old('city', isset($users) ? $users->city : null) }}" name="city" id="city">
                                            @error('city')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label>@lang('public.address')</label>
                                            <input type="text"
                                                class="form-control form-control-md mb-2" value="{{ old('address', isset($users) ? $users->address : null) }}" name="address" id="address">
                                            @error('address')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label>@lang('public.state')</label>
                                            <input type="text" placeholder="@lang('public.house_number_street_name')"
                                                class="form-control form-control-md mb-2" value="{{ old('state', isset($users) ? $users->state : null) }}" name="state" id="state">
                                            @error('state')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label>@lang('public.zip_code')</label>
                                            <input type="text" placeholder="@lang('public.house_number_street_name')"
                                                class="form-control form-control-md mb-2" value="{{ old('zip', isset($users) ? $users->zip : null) }}" name="zip" id="zip">
                                            @error('zip')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                        <button type="submit"
                                            class="btn btn-link btn-underline btn-icon-right text-primary">@lang('public.save_changes')<i class="w-icon-long-arrow-right"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->

@endsection
