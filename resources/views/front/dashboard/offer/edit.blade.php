@extends('front.dashboard.layouts.master')

@section('content')
<div class="body-content">
    <div class="decoration blur-2"></div>
    <div class="decoration blur-3"></div>
    <form action="{{ route('front.offer.update', $offer->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="container-xxl">
            <div class="card mb-4">
                <div class="card-header position-relative">
                    <h6 class="fs-17 fw-semi-bold mb-0">Edit Offer</h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div>
                                <label class="required fw-medium mb-2">Customer</label>
                                <select name="customer_id" class="form-select" required>
                                    <option value="">Select a Customer</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ $offer->customer_id == $customer->id ? 'selected' : '' }}>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div>
                                <label class="required fw-medium mb-2">Product</label>
                                <select name="product_id" class="form-select" required>
                                    <option value="">Select a Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ $offer->product_id == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div>
                                <label class="required fw-medium mb-2">Quantity</label>
                                <input type="number" name="offer_quantity" class="form-control" value="{{ $offer->offer_quantity }}" required>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div>
                                <label class="required fw-medium mb-2">Note</label>
                                <textarea name="offer_note" class="form-control" rows="7" required>{{ $offer->offer_note }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2">
                <span>Update Offer</span>
                <span class="vr"></span>
                <i class="fa-arrow-right fa-solid fs-14"></i>
            </button>
        </div>
    </form>
</div>
@endsection
