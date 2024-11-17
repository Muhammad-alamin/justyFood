@extends('front.layouts.master')
@section('content')

<style>
    .button-right {
    display: flex;
    justify-content: flex-end;
}
</style>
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
                    <li><a href="{{ route('home') }}">@lang('public.home')</a></li>
                    <li>@lang('public.my_account')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content pt-1">
            <div class="container">
                <div class="tab tab-vertical">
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

                    <div class="tab-content mb-12">
                        <div class="row">
                            <div class="col-sm-6 mb-6">
                                <div class="ecommerce-address billing-address pr-lg-8">
                                    <h4 class="title title-underline ls-25 font-weight-bold">@lang('public.billing_address')</h4>
                                    @foreach($order->billingAdd as $billingAdd)
                                    <address class="mb-4">
                                        <table class="address-table">
                                            <tbody>
                                            <tr>
                                                <td>@lang('public.name'):</td>
                                                <td>{{ $billingAdd->name }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.email'):</td>
                                                <td>{{ $billingAdd->email }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.mobile'):</td>
                                                <td>{{ $billingAdd->mobile }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.address'):</td>
                                                <td>{{ $billingAdd->address }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.country'):</td>
                                                <td>{{ $billingAdd->country }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.city'):</td>
                                                <td>{{ $billingAdd->city }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.state'):</td>
                                                <td>{{ $billingAdd->state }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.zip_code'):</td>
                                                <td>{{ $billingAdd->zip }}</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </address>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-sm-6 mb-6">
                                <div class="ecommerce-address shipping-address pr-lg-8">
                                    <h4 class="title title-underline ls-25 font-weight-bold">@lang('public.shipping_address')</h4>
                                    @foreach($order->shippingAdd as $shippingAdd)
                                    <address class="mb-4">
                                        <table class="address-table">
                                            <tbody>
                                            <tr>
                                                <td>@lang('public.name'):</td>
                                                <td>{{ $shippingAdd->shipping_name }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.mobile'):</td>
                                                <td>{{ $shippingAdd->shipping_mobile }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.address'):</td>
                                                <td>{{ $shippingAdd->shipping_address }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.country'):</td>
                                                <td>{{ $shippingAdd->shipping_country }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.city'):</td>
                                                <td>{{ $shippingAdd->shipping_city }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.state'):</td>
                                                <td>{{ $shippingAdd->shipping_state }}</td>
                                            </tr>
                                            <tr>
                                                <td>@lang('public.zip_code'):</td>
                                                <td>{{ $shippingAdd->shipping_zip }}</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </address>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-sm-12 mb-6">
                                <div class="ecommerce-address shipping-address pr-lg-8">
                                    <h7 class="title title-underline ls-25 font-weight-bold">@lang('public.shipping_notes')</h7>
                                    @foreach($order->shippingAdd as $shippingAdd)
                                    @if($shippingAdd->shipping_notes == null)
                                        <p>@lang('public.no_notes_found')</p>
                                    @else
                                        <p>{{ $shippingAdd->shipping_notes }}</p>
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane active order">
                            <div class="order-details-wrapper mb-5">
                                <h4 class="title text-uppercase ls-25 mb-5">@lang('public.order_details')</h4>
                                <div class="button-right mb-3">
                                    <li class="nk-block-tools-opt">
                                        <a href="{{route('front.invoice',\Illuminate\Support\Facades\Crypt::encryptString($order->id))}}" class="btn btn-primary">
                                        <span>@lang('public.generate_invoice')</span>
                                        </a>
                                    </li>
                                </div>
                                <table class="order-table">
                                    <thead>
                                    <tr>
                                        <th class="text-dark">@lang('public.product')</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $total_amount = 0; ?>
                                    @foreach($order->order_details as $orderItem)
                                    <tr>
                                        <td>
                                            <a href="#">{{ $orderItem->product_name }}</a>&nbsp;<strong>x {{ $orderItem->product_qty }}</strong><br>
                                        </td>
                                        <td>{{ number_format($orderItem->product_qty * $orderItem->product_price, 2) }}</td>
                                    </tr>
                                    <?php $total_amount += $orderItem->product_qty * $orderItem->product_price; ?>
                                    @endforeach
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th>@lang('public.subtotal'):</th>
                                        <td>{{ number_format($total_amount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>@lang('public.shipping_charge'):</th>
                                        <td>{{ number_format($orders->delivery_charge, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>@lang('public.vat'):</th>
                                        @if($orders->vat_amount == null)
                                            <td>0.00</td>
                                        @else
                                            <td>{{ number_format($orders->vat_amount, 2) }}</td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <th>@lang('public.coupon_amount'):</th>
                                        @if($orders->coupon_amount == null)
                                            <td>0.00</td>
                                        @else
                                            <td>{{ number_format($orders->coupon_amount, 2) }}</td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <th>@lang('public.coupon_code'):</th>
                                        @if($orders->coupon_code == 'Not Used')
                                        <td>@lang('public.not_used')</td>
                                        @else
                                        <td>{{$orders->coupon_code}}</td>
                                        @endif
                                    </tr>
                                    <tr>
                                        <th>@lang('public.payment_method'):</th>
                                        @if($orders->payment_method == 'card')
                                        <td>@lang('public.card')</td>
                                        @endif
                                    </tr>
                                    <tr class="total">
                                        <th class="border-no">@lang('public.total'):</th>
                                        <td class="border-no">{{ number_format($total_amount - $orders->coupon_amount + $orders->delivery_charge + $orders->vat_amount, 2) }}</td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- End of Order Details -->

                            <a href="{{ route('customer.orders') }}" class="btn btn-dark btn-rounded btn-icon-left btn-back mt-6 mb-6">
                                <i class="w-icon-long-arrow-left"></i>@lang('public.back_to_list')
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->

@endsection
