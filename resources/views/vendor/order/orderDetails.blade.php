@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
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
                                                <strong>{{ $order->full_name }}</strong><br>
                                                <a href="mailto:{{ $order->user_email }}">{{ $order->user_email }}</a><br>
                                                @if($order->address)
                                                    {{ $order->address }}<br>
                                                @endif
                                                @if($order->city)
                                                    {{ $order->city }}<br>
                                                @endif
                                                @if($order->country)
                                                    {{ $order->country }}<br>
                                                @endif
                                                @if($order->phone)
                                                    <span title="Telefon">T:</span> {{ $order->phone }}<br>
                                                @endif
                                            </address>
                                        </div>

                                        <!-- Order Information -->
                                        <div class="col-sm-6 text-end">
                                            <h1 class="h3">Rechnung #{{ $order->invoice_id }}</h1>
                                            <div>Ausgestellt: {{ \Carbon\Carbon::parse($order->order_date)->format('d. F Y') }}</div>
                                            <address>
                                                <strong>Bestellstatus: </strong>{{ ucfirst($order->status) }}<br>
                                                <strong>Zahlungsmethode: </strong>{{ ucfirst($order->payment_method) }}<br>
                                            </address>
                                        </div>
                                    </div>

                                    <!-- Order Items Table -->
                                    <div class="table-responsive">
                                        <table class="table table-striped table-nowrap">
                                            <thead>
                                            <tr>
                                                <th>Artikelliste</th>
                                                <th>Preis</th>
                                                <th>Menge</th>
                                                <th>Zwischensumme</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($order->order_details as $order_deatail)
                                                <?php $totalProPrice = $order_deatail->product_price * $order_deatail->product_qty ?>
                                                <tr>
                                                    <td>
                                                        <div><strong>{{ $order_deatail->product_name }}</strong></div>
                                                        @if($order_deatail->product_code)
                                                            <small>Produktcode: {{ $order_deatail->product_code }}</small><br>
                                                        @endif
                                                        @if($order_deatail->product_color)
                                                            <small>Farbe: {{ $order_deatail->product_color }}</small><br>
                                                        @endif
                                                        @if($order_deatail->product_size)
                                                            <small>Größe: {{ $order_deatail->product_size }}</small><br>
                                                        @endif
                                                    </td>
                                                    <td>€{{ number_format($order_deatail->product_price, 2, ',', '.') }}
                                                    </td>
                                                    <td>{{ $order_deatail->product_qty }}</td>
                                                    <td>€{{ number_format($order_deatail->product_price * $order_deatail->product_qty, 2, ',', '.') }}
                                                    </td>

                                                </tr>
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
                                                    <strong>Zwischensumme:</strong> €{{ number_format($order->product_price, 2, ',', '.') }}
                                                </li>
                                                <li>
                                                    <strong>Coupon-Rabatt:</strong> €{{ number_format($order->coupon_amount, 2, ',', '.') }}
                                                </li>
                                                <li>
                                                    <strong>Gesamtsumme:</strong> €{{ number_format($order->grand_total, 2, ',', '.') }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <a href="{{route('vendor.invoice',\Illuminate\Support\Facades\Crypt::encryptString($order->id))}}" type="button" class="btn btn-info me-2"><span class="fa fa-print"></span> Drucken</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
