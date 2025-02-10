<!doctype html>
<html lang="de">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{csrf_token()}}">

    <title>JustFood - Online-Lebensmittelmarkt</title>
    <!-- App favicon -->
    {{--  You might want to add the favicon link if you have a specific one for the vendor  --}}
    <!-- Global Styles(used by all pages) -->
    <link href="{{asset('front/dashboard/assets/plugins/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('front/dashboard/assets/plugins/metisMenu/metisMenu.min.css')}}" rel="stylesheet">
    <link href="{{asset('front/dashboard/assets/plugins/fontawesome/css/all.min.css')}}" rel="stylesheet">
    <!-- Third party Styles(used by this page) -->
    <link rel="stylesheet" href="{{asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/fancy_fileupload.css')}}">
    <!-- Third party Styles(used by this page) -->
    <link href="{{asset('front/dashboard/assets/plugins/toastr/toastr.css')}}" rel="stylesheet">
    <link href="{{asset('front/dashboard/assets/plugins/datatables/dataTables.bootstrap5.min.css')}}" rel="stylesheet">
    <!-- App css -->
    <link href="{{asset('front/dashboard/assets/dist/css/app.min.css')}}" rel="stylesheet">
    <!-- Start Your Custom Style Now -->
    <link href="{{asset('front/dashboard/assets/dist/css/style.css')}}" rel="stylesheet">

</head>


<body class="fixed sidebar-mini" onload="printPromot()">
    <div class="wrapper">
        <!-- Page Content  -->
        <div class="content-wrapper">
            <div class="main-content">
                <div class="body-content">
                    <div class="decoration blur-2"></div>
                    <div class="decoration blur-3"></div>
                    <div class="container-xxl">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <!-- User Information -->
                                    <div class="col-sm-6">
                                        <img src="{{ asset('front/assets/images/logowhite.png') }}" class="mb-3" alt="Logo" height="40">
                                        <br>
                                        <address>
                                            <strong>{{ $invoices->full_name }}</strong><br>
                                            @if($invoices->address)
                                                {{ $invoices->address }}<br>
                                            @endif
                                            @if($invoices->city)
                                                {{ $invoices->city }}<br>
                                            @endif
                                            @if($invoices->country)
                                                {{ $invoices->country }} {{$invoices->zip}}<br>
                                            @endif
                                            @if($invoices->phone)
                                                <span title="Telefon">T:</span> {{ $invoices->phone }}<br>
                                            @endif
                                        </address>
                                    </div>

                                    <!-- Order Information -->
                                    <div class="col-sm-6 text-end">
                                        <h1 class="h3">Rechnung #{{ $invoices->invoice_id }}</h1>
                                        <div>Ausgestellt: {{ date('d. F Y') }}</div> {{-- or \Carbon\Carbon::parse()->format('d. F Y') --}}
                                        <address>
                                            <strong>Bestellstatus: </strong>{{ ucfirst($invoices->status) }}<br>
                                            <strong>Zahlungsmethode: </strong>{{ ucfirst($invoices->payment_method) }}<br>
                                        </address>
                                    </div>
                                </div>

                                <!-- Order Items Table -->
                                <div class="table-responsive">
                                    <table class="table table-striped table-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Artikelliste</th>
                                                <th>Menge</th>
                                                <th>Einzelpreis</th>
                                                <th>Gesamtpreis</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $total_amount = 0; @endphp
                                            @foreach($invoices->order_details as $item)
                                                <tr>
                                                    <td>
                                                        <div><strong>{{ $item->product_name }}</strong></div>
                                                        @if($item->product_code)
                                                            <small>Produktcode: {{ $item->product_code }}</small><br>
                                                        @endif
                                                        @if($item->product_color)
                                                            <small>Farbe: {{ $item->product_color }}</small><br>
                                                        @endif
                                                        @if($item->product_size)
                                                            <small>Größe: {{ $item->product_size }}</small><br>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->product_qty }}</td>
                                                    <td>€{{ number_format($item->product_price, 2) }}</td>
                                                    <td>€{{ number_format($item->product_price * $item->product_qty, 2) }}</td>
                                                </tr>
                                                @php $total_amount += ($item->product_price * $item->product_qty); @endphp
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Order Summary -->
                                <div class="row">
                                    <div class="col-sm-8">
                                        <p><strong>Vielen Dank, dass Sie sich für uns entschieden haben. Es war uns eine Freude, mit Ihnen zusammenzuarbeiten.</strong></p>
                                    </div>
                                    <div class="col-sm-4">
                                        <ul class="list-unstyled text-end">
                                            <li>
                                                <strong>Zwischensumme:</strong> €{{ number_format($total_amount, 2) }}
                                            </li>
                                            <li>
                                                <strong>Coupon-Rabatt:</strong> €{{ number_format($invoices->coupon_amount, 2) }}
                                            </li>
                                            <li>
                                                 <strong>MwSt:</strong> €{{ number_format($invoices->vat_amount, 2) }}
                                            </li>
                                                <li>
                                                <strong>Liefergebühr:</strong> €{{ number_format($invoices->delivery_charge, 2) }}
                                            </li>
                                            <li>
                                                <strong>Gesamtsumme:</strong> €{{ number_format($total_amount - $invoices->coupon_amount + $invoices->vat_amount + $invoices->delivery_charge, 2) }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/.main content-->
            <div class="overlay"></div>
        </div>
        <!--/.wrapper-->
    </div>
    <script>
        function printPromot() {
            window.print();
        }
    </script>
    <!-- Global script(used by all pages) -->
<script src="{{asset('front/dashboard/assets/plugins/jQuery/jquery.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/metisMenu/metisMenu.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>
<!-- Third Party Scripts(used by this page) -->
<script src="{{asset('front/dashboard/assets/plugins/toastr/toastr.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/datatables/dataTables.bootstrap5.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/jquery.counterup/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/jquery.counterup/jquery.counterup.min.js')}}"></script>
<!-- Page Scripts(used by all page) -->
<script src="{{asset('front/dashboard/assets/dist/js/app.min.js')}}"></script>
<!-- Page Active Scripts(used by this page) -->
<script src="{{asset('front/dashboard/assets/dist/js/dashboard.js')}}"></script>

<script src="{{asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.ui.widget.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fileupload.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.iframe-transport.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fancy-fileupload.js')}}"></script>
</body>

</html>
