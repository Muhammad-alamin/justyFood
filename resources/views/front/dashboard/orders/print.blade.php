<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{csrf_token()}}">

    <title>JustFood - Online Food Market</title>
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{asset('front/dashboard/assets/dist/img/favicon.png')}}">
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
                                        <img src="{{ asset('assets/dist/img/logo.png') }}" class="mb-3" alt="" height="40">
                                        <br>
                                        <address>
                                            <strong>{{ $user->name }}</strong><br>
                                            <a href="mailto:{{ $user->email }}">{{ $user->email }}</a><br>
                                            @if($user->address)
                                                {{ $user->address }}<br>
                                            @endif
                                            @if($user->city)
                                                {{ $user->city }}<br>
                                            @endif
                                            @if($user->country)
                                                {{ $user->country }}<br>
                                            @endif
                                            @if($user->phone)
                                                <abbr title="Phone">P:</abbr> {{ $user->phone }}<br>
                                            @endif
                                        </address>
                                    </div>

                                    <!-- Order Information -->
                                    <div class="col-sm-6 text-end">
                                        <h1 class="h3">Invoice #{{ $order->invoice_id }}</h1>
                                        <div>Issued: {{ \Carbon\Carbon::parse($order->order_date)->format('F d, Y') }}</div>
                                        <address>
                                            <strong>Order Status: </strong>{{ ucfirst($order->status) }}<br>
                                            <strong>Payment Method: </strong>{{ ucfirst($order->payment_method) }}<br>
                                        </address>
                                    </div>
                                </div>

                                <!-- Order Items Table -->
                                <div class="table-responsive">
                                    <table class="table table-striped table-nowrap">
                                        <thead>
                                            <tr>
                                                <th>Item List</th>
                                                <th>Quantity</th>
                                                <th>Unit Price</th>
                                                <th>Total Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($orderDetails as $item)
                                                <tr>
                                                    <td>
                                                        <div><strong>{{ $item->product_name }}</strong></div>
                                                        @if($item->product_code)
                                                            <small>Product Code: {{ $item->product_code }}</small><br>
                                                        @endif
                                                        @if($item->product_color)
                                                            <small>Color: {{ $item->product_color }}</small><br>
                                                        @endif
                                                        @if($item->product_size)
                                                            <small>Size: {{ $item->product_size }}</small><br>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->product_qty }}</td>
                                                    <td>${{ number_format($item->product_price, 2) }}</td>
                                                    <td>${{ number_format($item->product_price * $item->product_qty, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Order Summary -->
                                <div class="row">
                                    <div class="col-sm-8">
                                        <p><strong>Thank you very much for choosing us. It was a pleasure to have worked with you.</strong></p>
                                    </div>
                                    <div class="col-sm-4">
                                        <ul class="list-unstyled text-end">
                                            <li>
                                                <strong>Sub - Total amount:</strong> ${{ number_format($order->product_price, 2) }}
                                            </li>
                                            <li>
                                                <strong>Coupon Discount:</strong> ${{ number_format($order->coupon_amount, 2) }}
                                            </li>
                                            <li>
                                                <strong>Grand Total:</strong> ${{ number_format($order->grand_total, 2) }}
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
