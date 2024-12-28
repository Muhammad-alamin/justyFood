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
                        <h6 class="fs-17 fw-semi-bold my-1">Orders</h6>
                        <p class="mb-0">Here all of the Orders!</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-borderless">
                        <thead>
                            <tr>
                                <th>SL.</th>
                                <th>Order ID</th>
                                <th>Full Name</th>
                                <th>Status</th>
                                <th>Grand Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $index => $order)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $order->order_id }}</td>
                                    <td>{{ $order->full_name }}</td>
                                    <td>{{ ucfirst($order->status) }}</td>
                                    <td>€ {{ number_format($order->grand_total, 2) }}</td>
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
