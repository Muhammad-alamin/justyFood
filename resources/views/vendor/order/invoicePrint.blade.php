<!DOCTYPE html>
<html lang="en" class="js">

<head>
    <base href="../">
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="A powerful and conceptual dashboard template designed specifically for developers and programmers.">
    <!-- Fav Icon  -->
    {{-- <link rel="shortcut icon" href="{{asset('assets/favicon.png')}}"> --}}
    <!-- Page Title  -->
    <title>JustyFood</title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{asset('seller/assets/css/dashlite.css')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('seller/assets/css/theme.css')}}">
</head>

<body class="bg-white" onload="printPromot()">
<div class="nk-block">
    <div class="invoice invoice-print">
    <div class="invoice-wrap">
        <div class="invoice-brand text-center">
            <img src="{{ asset('assets/admin_logo1.png') }}" srcset="{{ asset('assets/admin_logo1.png') }} 1x" alt="">
        </div>
        <div class="invoice-head">
            <div class="invoice-contact">
                <span class="overline-title">Invoice to</span>
                <div class="invoice-contact-info">
                    <h4 class="title">{{$invoices->full_name}}</h4>
                    <ul class="list-plain">
                        <li><em class="icon ni ni-map-pin-fill"></em><span>{{$invoices->address}}<br>{{$invoices->city.' '.$invoices->zip.' '.$invoices->country}}</span></li>
                        <li><em class="icon ni ni-call-fill"></em><span>{{$invoices->phone}}</span></li>
                    </ul>
                </div>
            </div>
            <div class="invoice-desc">
                <h3 class="title">Invoice</h3>
                <ul class="list-plain">
                    <li class="invoice-id"><span>Invoice ID</span>:<span>{{$invoices->invoice_id}}</span></li>
                    <li class="invoice-date"><span>Date</span>:<span>{{date('d-m-Y')}}</span></li>
                </ul>
            </div>
        </div><!-- .invoice-head -->
        <div class="invoice-bills">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Product</th>
                        <th></th>
                        <th></th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $total_amount = 0; ?>
                    @foreach($invoices->order_details as $invoice)
                    <tr>
                        <td>{{$invoice->product_name}} @if ($invoice->product_size == null) @else{{$invoice->product_size}} @endif </td>
                        @if($invoice->product_color == null)
                        <td></td>
                        @else
                        <td>{{$invoice->product_color}}</td>
                        @endif
                        <td ></td>
                        <td>{{number_format($invoice->product_price)}}</td>
                        <td>{{$invoice->product_qty}}</td>
                        <td>{{number_format($invoice->product_price*$invoice->product_qty)}}</td>
                    </tr>
                    <?php $total_amount = $total_amount + ($invoice->product_price*$invoice->product_qty); ?>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr>
                        <td colspan="4"></td>
                        <td colspan="1">Subtotal</td>
                        <td>{{number_format($total_amount,2)}}</td>
                    </tr>
                    {{-- <tr>
                        <td colspan="4"></td>
                        <td colspan="1">Delivery Fee</td>
                        <td>{{number_format($invoices->delivery_charge,2)}}</td>
                    </tr> --}}
                    <tr>
                        <td colspan="4"></td>
                        <td colspan="1">Coupon Amount</td>
                        @if($invoices->coupon_amount == null)
                        <td>0.00</td>
                        @else
                            <td>{{number_format($invoices->coupon_amount,2)}}</td>
                        @endif
                    </tr>
                    {{-- <tr>
                        <td colspan="4"></td>
                        <td>@lang('public.vat') @if(!empty($invoices->vat_percentage)) {{ $invoices->vat_percentage }}% @endif</td>
                        <td>
                            @if(empty($invoices->vat_amount))
                                0.00
                            @else
                                {{ number_format($invoices->vat_amount, 2) }}
                            @endif
                        </td>
                    </tr> --}}
                    <tr>
                        <td colspan="4"></td>
                        <td colspan="1">Total Amount</td>
                        <td>€ {{number_format($total_amount - $invoices->coupon_amount + $invoices->vat_amount + $invoices->delivery_charge,2)}}</td>
                    </tr>
                    </tfoot>
                </table>
                <div class="nk-notes ff-italic fs-12px text-soft"> This invoice was created on a computer and is valid without a signature or seal. </div>
            </div>
        </div><!-- .invoice-bills -->
    </div><!-- .invoice-wrap -->
    </div><!-- .invoice -->
</div><!-- .nk-block -->
<script>
    function printPromot() {
        window.print();
    }
</script>
</body>

</html>
