@extends('front.dashboard.layouts.master')
@section('content')
<div class="body-content">
    <div class="decoration blur-2"></div>
    <div class="decoration blur-3"></div>
    <form action="{{ route('front.offer.store') }}" method="POST" enctype="multipart/form-data">
        @csrf <!-- Include CSRF token for security -->
        <div class="container-xxl">
            <div class="card mb-4">
                <div class="card-header position-relative">
                    <h6 class="fs-17 fw-semi-bold mb-0">Create an Offer</h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- User List Dropdown -->
                        <div class="col-sm-6">
                            <div class="">
                                <label class="required fw-medium mb-2">User List</label>
                                <select class="form-select" name="customer_id" required>
                                    <option value="" disabled selected>Select a user</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Product List Dropdown -->
                        <div class="col-sm-6">
                            <div class="">
                                <label class="required fw-medium mb-2">Product List</label>
                                <select class="form-select" name="product_id" required>
                                    <option value="" disabled selected>Select a product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Quantity Input -->
                        <div class="col-sm-6">
                            <div class="">
                                <label class="required fw-medium mb-2">Quantity</label>
                                <input type="number" name="offer_quantity" class="form-control" placeholder="Enter quantity" required>
                            </div>
                        </div>
                        <!-- Note Textarea -->
                        <div class="col-sm-12">
                            <div class="">
                                <label class="required fw-medium mb-2">Note</label>
                                <textarea name="offer_note" class="form-control" rows="7" placeholder="Please enter up to 4000 characters." required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2">
                <span>Create Offer</span>
                <span class="vr"></span>
                <i class="fa-arrow-right fa-solid fs-14"></i>
            </button>
        </div>
    </form>
</div>
<!--/.body content-->
@endsection
