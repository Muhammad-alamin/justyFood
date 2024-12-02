@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
{{--                    <div class="nk-block-head">--}}
{{--                        <div class="nk-block-between g-3">--}}
{{--                            <div class="nk-block-head-content">--}}
{{--                                <a href="{{route('admin.order.show',encrypt($invoices->order_id))}}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Back</span></a>--}}
{{--                                <a href="{{route('admin.order.show',encrypt($invoices->order_id))}}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div><!-- .nk-block-head -->--}}
                    <div class="nk-block">
                        <div class="invoice">
                            <div class="invoice-action">
                                <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" style="margin-right: 5px;" href="{{route('vendor.invoice-print',\Illuminate\Support\Facades\Crypt::encryptString($invoices->id))}}" target="_blank"><em class="icon ni ni-printer-fill"></em></a>
                                <!-- <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" href="javascript:void(0)" target="_blank"><em class="icon ni ni-download"></em></a> -->
{{--                                <a class="btn btn-icon btn-lg btn-white btn-dim btn-outline-primary" href="{{route('invoice-pdf',\Illuminate\Support\Facades\Crypt::encryptString($invoices->id))}}" target="_blank"><em class="icon ni ni-download"></em></a>--}}
                            </div><!-- .invoice-actions -->

                            <div class="invoice-wrap">
                                <div class="invoice-brand text-center">
                                    <img src="{{ asset('assets/admin_logo1.png') }}" srcset="{{ asset('assets/admin_logo1.png') }} 1x" alt="">
                                    {{-- <div class="invoice-company-info">
                                        <p>Prokauf Handels GmbH</p>
                                        <p>Gustav-Mahler-Promenade 5</p>
                                        <p>AT- 5020 Salzburg</p>
                                        <p>@lang('public.tel'): 0039 3333 263 488</p>
                                        <p>@lang('public.director'): Aaron Rosenthal</p>
                                    </div> --}}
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
                                                <td colspan="1">Coupon Discount</td>
                                                @if($invoices->coupon_amount == null)
                                                <td>0.00</td>
                                                @else
                                                    <td>{{number_format($invoices->coupon_amount,2)}}</td>
                                                @endif
                                            </tr>
                                            {{-- <tr>
                                                <td colspan="4"></td>
                                                <td>VAT @if(!empty($invoices->vat_percentage)) {{ $invoices->vat_percentage }}% @endif</td>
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
                                                <td colspan="1">Total</td>
                                                <td>€ {{number_format($total_amount - $invoices->coupon_amount + $invoices->vat_amount + $invoices->delivery_charge,2)}}</td>
                                            </tr>
                                            </tfoot>
                                        </table>
                                        <div class="nk-notes ff-italic fs-12px text-soft"> The invoice was generated electronically and is valid without a signature or seal. </div>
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

@endsection
