@extends('vendor.layouts.master')

@section('content')

    <style>
        .body-content {
            margin-top: 20px;
        }

        .card-header {
            background-color: #f8f9fa;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .required::after {
            content: " *";
            color: red;
        }
    </style>

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="body-content">
                                    <div class="container-xxl">
                                        @if(Session::has('flash_message_error'))
                                            <div class="alert alert-sm alert-danger alert-block" role="alert">
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                </button>
                                                <strong>{!! session('flash_message_error') !!}</strong>
                                            </div>
                                        @endif

                                        @if(Session::has('flash_message_success'))
                                            <div class="alert alert-sm alert-success alert-block" role="alert">
                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                </button>
                                                <strong>{!! session('flash_message_success') !!}</strong>
                                            </div>
                                        @endif

                                        <form action="{{route('edit-coupons',encrypt($couponDetails->id))}}" method="post"
                                            enctype="multipart/form-data" name="edit_coupon" id="edit_coupon">
                                            @csrf

                                            <div class="card mb-4">
                                                <div class="card-header position-relative">
                                                    <h6 class="fs-17 fw-semi-bold mb-0">Coupon Bearbeiten</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row g-4">
                                                            <div class="form-group">
                                                                <label for="coupon_code" class="required fw-medium mb-2">Coupon Code</label>
                                                                <input type="text" class="form-control @error('coupon_code') is-invalid @enderror"
                                                                    placeholder="Coupon Code eingeben" name="coupon_code" id="coupon_code"
                                                                    value="{{ old('coupon_code', $couponDetails->coupon_code) }}" required>
                                                                @error('coupon_code')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="coupon_amount" class="required fw-medium mb-2">Betrag</label>
                                                                <input type="text" class="form-control @error('coupon_amount') is-invalid @enderror"
                                                                    placeholder="Betrag eingeben" name="coupon_amount" id="coupon_amount"
                                                                    value="{{ old('coupon_amount', $couponDetails->amount) }}" required>
                                                                @error('coupon_amount')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="amount_type" class="required fw-medium mb-2">Betragstyp</label>
                                                                <select name="amount_type" id="amount_type"
                                                                        class="form-control @error('amount_type') is-invalid @enderror">
                                                                    <option value="Percentage" {{ old('amount_type', $couponDetails->amount_type) == "Percentage" ? 'selected' : '' }}>
                                                                        Prozentsatz
                                                                    </option>
                                                                    <option value="Fixed" {{ old('amount_type', $couponDetails->amount_type) == "Fixed" ? 'selected' : '' }}>
                                                                        Fest
                                                                    </option>
                                                                </select>
                                                                @error('amount_type')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="datepicker" class="required fw-medium mb-2">Ablaufdatum</label>
                                                                <input type="text"
                                                                    class="form-control @error('expiry_date') is-invalid @enderror"
                                                                    name="expiry_date" id="datepicker"
                                                                    value="{{ old('expiry_date', $couponDetails->expiry_date) }}" required>
                                                                @error('expiry_date')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>
                                                            <div class="form-group">
                                                                <label for="product_id" class="required fw-medium mb-2">Produkt auswählen</label>
                                                                <select name="product_id" id="product_id"
                                                                        class="form-control @error('product_id') is-invalid @enderror" required>
                                                                    <option value="" disabled>Produkt auswählen</option>
                                                                    @foreach($products as $product)
                                                                        <option value="{{ $product->id }}" {{ old('product_id', $couponDetails->product_id) == $product->id ? 'selected' : '' }}>{{ $product->product_name }}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('product_id')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                                @enderror
                                                            </div>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-center mt-5">
                                                <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2">
                                                    <span>Coupon Bearbeiten</span>
                                                    <span class="vr"></span>
                                                    <i class="fa-arrow-right fa-solid fs-14"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
