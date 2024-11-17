
<!DOCTYPE html>
<html lang="zxx" class="js">

<head>
    <base href="../../">
    <meta charset="utf-8">
    <meta name="author" content="Softnio">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{csrf_token()}}">
    <meta name="description" content="A powerful and conceptual apps base dashboard template that especially build for developers and programmers.">
    <!-- Fav Icon  -->
    <link rel="shortcut icon" href="{{asset('assets/favicon.png')}}">
    <!-- Page Title  -->
    <title>Amogusto E-Commerce-Marktplatz</title>
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{asset('assets/css/dashlite.css')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('assets/css/theme.css')}}">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.0/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="/resources/demos/style.css">
    <!-- StyleSheets  -->
    <link rel="stylesheet" href="{{asset('./assets/gc-css/dashlite.css?ver=2.2.0')}}">
    <link id="skin-default" rel="stylesheet" href="{{asset('./assets/gc-css/theme.css?ver=2.2.0')}}">
    <link rel="stylesheet" href="{{asset('assets/css/editors/tinymce.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/editors/summernote.css?ver=2.2.0')}}">
    <link rel="stylesheet" href="{{asset('assets/css/dark-mode.css')}}">
    {{--    summer note--}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
</head>

<!-- content @s -->
<div class="nk-content">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block">
                    <div class="invoice">
                        <div class="invoice-action">
                            <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" style="margin-right: 5px;" href="{{route('front.invoice-print',\Illuminate\Support\Facades\Crypt::encryptString($invoices->id))}}" target="_blank">
                                <em class="icon ni ni-printer-fill"></em>
                            </a>
                        </div><!-- .invoice-actions -->

                        <div class="invoice-wrap">
                        <div class="invoice-brand text-center">
                            @if (app()->getLocale() == 'gr')
                            <img src="{{ asset('front/assets/images/german.png') }}" srcset="{{ asset('front/assets/images/german.png') }} 1x" alt="">
                            @elseif (app()->getLocale() == 'it')
                            <img src="{{ asset('front/assets/images/italian.png') }}" srcset="{{ asset('front/assets/images/italian.png') }} 1x" alt="">
                            @elseif (app()->getLocale() == 'fr')
                            <img src="{{ asset('front/assets/images/franch.png') }}" srcset="{{ asset('front/assets/images/franch.png') }} 1x" alt="">
                            @elseif (app()->getLocale() == 'sp')
                            <img src="{{ asset('front/assets/images/spain.png') }}" srcset="{{ asset('front/assets/images/spain.png') }} 1x" alt="">
                            @else
                            <img src="{{ asset('front/assets/images/english.png') }}" srcset="{{ asset('front/assets/images/english.png') }} 1x" alt="">
                            @endif
                            <div class="invoice-company-info">
                                <p>Prokauf Handels GmbH</p>
                                <p>Gustav-Mahler-Promenade 5</p>
                                <p>AT- 5020 Salzburg</p>
                                <p>@lang('public.tel'): 0039 3333 263 488</p>
                                <p>@lang('public.geschäftsführer'): Aaron Rosenthal</p>
                            </div>
                        </div>
                        <style>

                        .invoice-company-info {
                            margin-top: 30px; /* Adjust spacing as needed */
                            font-size: 14px; /* Adjust font size as needed */
                            color: #333; /* Change text color if needed */
                        }
                        .invoice-company-info p{
                            margin-bottom: 0px; /* Adjust spacing as needed */
                        }
                        
                        </style>
                            <div class="invoice-head">
                                <div class="invoice-contact">
                                    <span class="overline-title">@lang('public.invoice_to')</span>
                                    <div class="invoice-contact-info">
                                        <h4 class="title">{{$invoices->full_name}}</h4>
                                        <ul class="list-plain">
                                            <li><em class="icon ni ni-map-pin-fill"></em><span>{{$invoices->address}}<br>{{$invoices->city.' '.$invoices->zip.' '.$invoices->country}}</span></li>
                                            <li><em class="icon ni ni-call-fill"></em><span>{{$invoices->phone}}</span></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="invoice-desc">
                                    <h3 class="title">@lang('public.invoice')</h3>
                                    <ul class="list-plain">
                                        <li class="invoice-id"><span>@lang('public.invoice_id')</span>:<span>{{$invoices->invoice_id}}</span></li>
                                        <li class="invoice-date"><span>@lang('public.date')</span>:<span>{{date('d-m-Y')}}</span></li>
                                    </ul>
                                </div>
                            </div><!-- .invoice-head -->
                            <div class="invoice-bills">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                        <tr>
                                            <th>@lang('public.product')</th>
                                            <th></th>
                                            <th></th>
                                            <th>@lang('public.price')</th>
                                            <th>@lang('public.quantity')</th>
                                            <th>@lang('public.amount')</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $total_amount = 0; ?>
                                        @foreach($invoices->order_details as $invoice)
                                            <tr>
                                                <td>
                                                    @if (app()->getLocale() == 'de')
                                                        {{$invoice->product->product_name_german}}
                                                    @elseif (app()->getLocale() == 'it')
                                                        {{$invoice->product->product_name_italian}}
                                                    @elseif (app()->getLocale() == 'fr')
                                                        {{$invoice->product->product_name_french}}
                                                    @elseif (app()->getLocale() == 'es')
                                                        {{$invoice->product->product_name_spanish}}
                                                    @else
                                                        {{$invoice->product->product_name}}
                                                    @endif
                                                </td>
                                                @if($invoice->product_color == null)
                                                    <td></td>
                                                @else
                                                    <td>{{$invoice->product_color}}</td>
                                                @endif
                                                <td></td>
                                                <td>€ {{number_format($invoice->product_price,2)}}</td>
                                                <td>{{$invoice->product_qty}}</td>
                                                <td>€ {{number_format($invoice->product_price*$invoice->product_qty,2)}}</td>
                                            </tr>
                                            <?php $total_amount = $total_amount + ($invoice->product_price*$invoice->product_qty); ?>
                                        @endforeach
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <td colspan="4"></td>
                                            <td colspan="1">@lang('public.subtotal')</td>
                                            <td>€ {{number_format($total_amount,2)}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4"></td>
                                            <td colspan="1">@lang('public.shipping_charge')</td>
                                            <td>€ {{number_format($invoices->delivery_charge,2)}}</td>
                                        </tr>
                                        <tr>
                                            <td colspan="4"></td>
                                            <td colspan="1">@lang('public.coupon_amount')</td>
                                            @if($invoices->coupon_amount == null)
                                                <td>0.00</td>
                                            @else
                                                <td>€ {{number_format($invoices->coupon_amount,2)}}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                                <td colspan="4"></td>
                                                <td>@lang('public.vat') @if(!empty($invoices->vat_percentage)) {{ $invoices->vat_percentage }}% @endif</td>
                                                <td>
                                                    @if(empty($invoices->vat_amount))
                                                        0.00
                                                    @else
                                                        {{ number_format($invoices->vat_amount, 2) }}
                                                    @endif
                                                </td>
                                            </tr>
                                        <tr>
                                            <td colspan="4"></td>
                                            <td colspan="1">@lang('public.grand_total')</td>
                                            <td>€ {{number_format($total_amount - $invoices->coupon_amount + $invoices->vat_amount + $invoices->delivery_charge,2)}}</td>
                                        </tr>
                                        </tfoot>
                                    </table>
                                    <div class="nk-notes ff-italic fs-12px text-soft">
                                        @lang('public.invoice_note')
                                    </div>
                                </div>
                            </div><!-- .invoice-bills -->
                        </div><!-- .invoice-wrap -->

                    </div><!-- .invoice -->
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
<!-- content @e -->


    
<script src="{{asset('assets/js/bundle.js')}}"></script>
<script src="{{asset('assets/js/scripts.js')}}"></script>
<script src="{{asset('assets/js/libs/editors/summernote.js?ver=2.2.0')}}"></script>
<script src="{{asset('assets/js/editors.js?ver=2.2.0')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{asset('assets/js/dark-mode-switch.js')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script type="text/javascript">

    $(document).ready(function() {
        $("#my_summernote").summernote({
            height: 200
        });
        $('.dropdown-toggle').dropdown();
    });

    $( function() {
        $( "#datepicker" ).datepicker({
            minDate:0,
            dateFormat:'dd-mm-yy'
        });

    } );

    $( function() {
        $( "#daily_report" ).datepicker({
            dateFormat:'dd/mm/yy'
        });

    } );

    $( function() {
        $( "#campaignStartDatepicker" ).datepicker({
            minDate:0,
            dateFormat:'mm-dd-yy'
        });

    } );
    $( function() {
        $( "#campaignEndDatepicker" ).datepicker({
            minDate:0,
            dateFormat:'mm-dd-yy'
        });

    } );


//     $('#user_id').on('change',function (e) {
//         console.log(e);
//
//         var user_id = e.target.value;
//
// //ajax
//         $.get('/ajax-userList?user_id' + user_id , function (data) {
// //success data
//             console.log(data);
//         });
//
//     });

    $(document).ready(function () {
        $('select[name="vendor_id"]').on('change',function () {
            var vendor_id = $(this).val();
            if(vendor_id){
                $.ajax({
                    url: "{{url('/get/user-list/')}}/" + vendor_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#brand_id").empty();
                        $.each(data,function (key,value) {
                            $("#brand_id").append('<option value="'+value.id+'">'+value.brand_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).ready(function () {
        $('select[name="category_id"]').on('change',function () {
            var category_id = $(this).val();
            if(category_id){
                $.ajax({
                    url: "{{url('/get/parent_sub_cat-list/')}}/" + category_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#parent_sub_cat").empty();
                        $.each(data,function (key,value) {
                            $("#parent_sub_cat").append('<option value="'+value.id+'">'+value.sub_cat_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).ready(function () {
        $('select[name="parent_sub_cat"]').on('change',function () {
            var parent_sub_cat_id = $(this).val();
            if(parent_sub_cat_id){
                $.ajax({
                    url: "{{url('/get/child_sub_cat-list/')}}/" + parent_sub_cat_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#child_sub_cat").empty();
                        $.each(data,function (key,value) {
                            $("#child_sub_cat").append('<option value="'+value.id+'">'+value.child_sub_cat_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

</script>