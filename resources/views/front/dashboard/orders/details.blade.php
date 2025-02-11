@extends('front.dashboard.layouts.master')

@section('content')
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
                                <abbr title="Telefon">T:</abbr> {{ $user->phone }}<br>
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
                                <th>Menge</th>
                                <th>Einzelpreis</th>
                                <th>Gesamtpreis</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderDetails as $item)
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
                                    <td>€{{ number_format($item->product_price, 2, ',', '.') }}</td>
                                    <td>€{{ number_format($item->product_price * $item->product_qty, 2, ',', '.') }}</td>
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
                 <a href="{{route('customer.order.print', encrypt($order->id))}}" type="button" class="btn btn-info me-2"><span class="fa fa-print"></span> Drucken</a>
            </div>
        </div>
    </div>
</div>
@endsection
