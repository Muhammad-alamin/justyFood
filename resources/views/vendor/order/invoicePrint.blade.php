<!DOCTYPE html>
<html lang="de" class="js">

<head>
    <base href="../">
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Eine leistungsstarke und konzeptionelle Dashboard-Vorlage, die speziell für Entwickler und Programmierer entwickelt wurde.">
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
            <div class="logo-container">
                <img  class="logo-dark" src="{{ asset('front/assets/images/logowhite.png') }}" data-logo="{{ asset('front/assets/images/logowhite.png') }}" alt="Light Logo">
                <img  class="logo-white d-none" src="{{ asset('front/assets/images/logodark.png') }}" data-logo="{{ asset('front/assets/images/logodark.png') }}" alt="Dark Logo">
            </div>
        </div>
        <div class="invoice-head">
            <div class="invoice-contact">
                <span class="overline-title">Rechnung an</span>
                <div class="invoice-contact-info">
                    <h4 class="title">{{$invoices->full_name}}</h4>
                    <ul class="list-plain">
                        <li><em class="icon ni ni-map-pin-fill"></em><span>{{$invoices->address}}<br>{{$invoices->city.' '.$invoices->zip.' '.$invoices->country}}</span></li>
                        <li><em class="icon ni ni-call-fill"></em><span>{{$invoices->phone}}</span></li>
                    </ul>
                </div>
            </div>
            <div class="invoice-desc">
                <h3 class="title">Rechnung</h3>
                <ul class="list-plain">
                    <li class="invoice-id"><span>Rechnungs-ID</span>:<span>{{$invoices->invoice_id}}</span></li>
                    <li class="invoice-date"><span>Datum</span>:<span>{{date('d-m-Y')}}</span></li>
                </ul>
            </div>
        </div><!-- .invoice-head -->
        <div class="invoice-bills">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>Produkt</th>
                        <th></th>
                        <th></th>
                        <th>Preis</th>
                        <th>Menge</th>
                        <th>Gesamt</th>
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
                        <td colspan="1">Zwischensumme</td>
                        <td>{{number_format($total_amount,2)}}</td>
                    </tr>
                    {{-- <tr>
                        <td colspan="4"></td>
                        <td colspan="1">Liefergebühr</td>
                        <td>{{number_format($invoices->delivery_charge,2)}}</td>
                    </tr> --}}
                    <tr>
                        <td colspan="4"></td>
                        <td colspan="1">Gutscheinbetrag</td>
                        @if($invoices->coupon_amount == null)
                        <td>0.00</td>
                        @else
                            <td>{{number_format($invoices->coupon_amount,2)}}</td>
                        @endif
                    </tr>
                    {{-- <tr>
                        <td colspan="4"></td>
                        <td>MwSt. @if(!empty($invoices->vat_percentage)) {{ $invoices->vat_percentage }}% @endif</td>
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
                        <td colspan="1">Gesamtbetrag</td>
                        <td>€ {{number_format($total_amount - $invoices->coupon_amount + $invoices->vat_amount + $invoices->delivery_charge,2)}}</td>
                    </tr>
                    </tfoot>
                </table>
                <div class="nk-notes ff-italic fs-12px text-soft"> Diese Rechnung wurde am Computer erstellt und ist ohne Unterschrift oder Siegel gültig. </div>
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
