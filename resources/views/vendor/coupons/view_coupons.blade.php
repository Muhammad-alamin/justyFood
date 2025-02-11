@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="body-content">
                                <div class="decoration blur-2"></div>
                                <div class="decoration blur-3"></div>
                                <div class="container-xxl">
                                    <!-- End /. statistics -->
                                    <div class="card">
                                        <div class="card-header position-relative">
                                            <h6 class="fs-17 fw-semi-bold my-1">Coupon-Liste</h6>
                                        </div>
                                        <div class="card-body">
                                            @if(Session::has('flash_message_error'))
                                                <div class="alert alert-sm alert-danger alert-block" role="alert">
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                    <strong>{{ session('flash_message_error') }}</strong>
                                                </div>
                                            @endif
                                            @if(Session::has('flash_message_success'))
                                                <div class="alert alert-sm alert-success alert-block" role="alert">
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                    <strong>{{ session('flash_message_success') }}</strong>
                                                </div>
                                            @endif
                                            @if(Session::has('error'))
                                                <div class="alert alert-sm alert-danger alert-block" role="alert">
                                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                        <span aria-hidden="true">×</span>
                                                    </button>
                                                    <strong>{{ session('error') }}</strong>
                                                </div>
                                            @endif

                                            <div id="message_success" style="display:none;" class="alert alert-sm alert-success">Status
                                                Enabled
                                            </div>
                                            <div id="message_error" style="display:none;" class="alert alert-sm alert-danger">Status
                                                Disabled
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-borderless text-nowrap category-list">
                                                    <thead>
                                                    <tr>
                                                        <th>Nr.</th>
                                                        <th>Coupon Code</th>
                                                        <th>Betrag</th>
                                                        <th>Betragstyp</th>
                                                        <th>Ablaufdatum</th>
                                                        <th>Status</th>
                                                        <th>Produkt</th>
                                                        <th class="text-end">Aktionen</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($coupons as $key => $coupon)
                                                        @php
                                                            $expired = \Carbon\Carbon::parse($coupon->expiry_date)->isPast();
                                                        @endphp
                                                        <tr @if($expired) style="background-color:#ffe6e6;" @endif>
                                                            <th>{{ $key + 1 }}</th>
                                                            <td>{{ $coupon->coupon_code }}</td>
                                                            <td>
                                                                @if($coupon->amount_type == "Percentage")
                                                                    {{$coupon->amount}} %
                                                                @else
                                                                    €{{ number_format($coupon->amount, 2, ',', '.') }}
                                                                @endif
                                                            </td>
                                                            <td>{{ $coupon->amount_type }}</td>
                                                            <td>{{ $coupon->expiry_date }}</td>
                                                            <td>
                                                                @php
                                                                    $statusColor = $coupon->status == 1 ? 'text-success' : 'text-danger';
                                                                    $statusText = $coupon->status == 1 ? 'Active' : 'Inactive';
                                                                    if ($expired) {
                                                                        $statusColor = 'text-warning';
                                                                        $statusText = 'Abgelaufen';
                                                                    }
                                                                @endphp
                                                                <div class="align-items-center d-flex fw-medium gap-1 {{ $statusColor }} fs-14">
                                                                    <i class="fa-circle fa-solid fs-10"></i>
                                                                    <span>{{ $statusText }}</span>
                                                                </div>
                                                            </td>
                                                            <td>{{ $coupon->product->product_name ?? 'Alle Produkte' }}</td>
                                                            <td class="text-end">
                                                                <div class="d-inline-flex gap-1">
                                                                    <a href="{{route('edit-coupons',encrypt($coupon->id))}}" class="btn btn-sm btn-primary d-inline-flex align-items-center justify-content-center gap-1">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil" viewBox="0 0 16 16">
                                                                            <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2c-.189.713-.376 1.022-.415 1.052-.039.03-.092.03-.128 0l-2-2a.5.5 0 0 1 0-.708l9.5-9.5a.5.5 0 0 1 .708 0zM1.022 7.247a.5.5 0 0 1 .708 0l-.5 1.5a.5.5 0 0 1-.708 0l.5-1.5zm0-3.247a.5.5 0 0 1 .708 0l1.5.5a.5.5 0 0 1-.708.708l-1.5-.5a.5.5 0 0 1 0-.708z"/>
                                                                        </svg>
                                                                    </a>
                                                                    <a href="{{route('delete-coupon',encrypt($coupon->id))}}" onclick="return confirm('Sind Sie sicher, dass Sie dies löschen möchten?')" class="btn btn-sm btn-danger d-inline-flex align-items-center justify-content-center gap-1">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H13a1 1 0 0 1 1 1v1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                                        </svg>
                                                                    </a>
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
                        </div> <!-- nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->
@endsection
