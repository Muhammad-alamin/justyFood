@extends('front.dashboard.layouts.master')

@section('content')
<div class="body-content">
    <div class="decoration blur-2"></div>
    <div class="decoration blur-3"></div>
    <div class="container-xxl">
        <div class="card">
            <div class="card-header position-relative">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h6 class="fs-17 fw-semi-bold my-1">Bestellungen</h6>
                        <p class="mb-0">Hier sind alle Bestellungen!</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-borderless">
                        <thead>
                            <tr>
                                <th>Nr.</th>
                                <th>Bestell-ID</th>
                                <th>Vollständiger Name</th>
                                <th>Status</th>
                                <th>Gesamtsumme</th>
                                <th>Aktion</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $index => $order)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $order->order_id }}</td>
                                    <td>{{ $order->full_name }}</td>
                                    <td>{{ ucfirst($order->status) }}</td>
                                    <td>€ {{ number_format($order->grand_total, 2, ',', '.') }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('customer.order.details', encrypt($order->id)) }}" class="btn btn-primary btn-sm">Details</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
