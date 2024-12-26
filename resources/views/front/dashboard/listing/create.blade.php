@extends('front.dashboard.layouts.master')

@section('content')
<div class="body-content">
    <div class="decoration blur-2"></div>
    <div class="decoration blur-3"></div>
    <div class="container-xxl">

        <form action="{{ route('front.addlisting.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="card mb-4">
                <div class="card-header position-relative">
                    <h6 class="fs-17 fw-semi-bold mb-0">Create New Product</h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Product Name -->
                        <div class="col-sm-6">
                            <label class="required fw-medium mb-2">Product Name</label>
                            <input type="text" name="product_name" class="form-control" placeholder="Enter Product Name" required>
                        </div>

                        <!-- Category -->
                        <div class="col-sm-6">
                            <label class="required fw-medium mb-2">Category</label>
                            <select name="category_id" class="form-select" id="categorySelect" required>
                                <option value="" selected disabled>Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Subcategory -->
                        <div class="col-sm-6">
                            <label class="fw-medium mb-2">Subcategory</label>
                            <select name="parent_sub_cat" class="form-select" id="parentSubCategorySelect" disabled>
                                <option value="" selected disabled>Select Subcategory</option>
                            </select>
                        </div>

                        <!-- Child Subcategory -->
                        <div class="col-sm-6">
                            <label class="fw-medium mb-2">Child Subcategory</label>
                            <select name="child_sub_cat" class="form-select" id="childSubCategorySelect" disabled>
                                <option value="" selected disabled>Select Child Subcategory</option>
                            </select>
                        </div>

                        <!-- Quantity -->
                        <div class="col-sm-6">
                            <label class="required fw-medium mb-2">Product Code</label>
                            <input type="text" name="product_code" class="form-control" placeholder="Enter Code" required>
                        </div>

                        <!-- Quantity -->
                        <div class="col-sm-6">
                            <label class="required fw-medium mb-2">Quantity</label>
                            <input type="number" name="product_quantity" class="form-control" placeholder="Enter Quantity" required>
                        </div>

                        <!-- Product Status -->
                        <div class="col-sm-6">
                            <label class="required fw-medium mb-2">Product Status</label>
                            <select name="product_status" class="form-select" required>
                                <option selected disabled>Select Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <!-- Pickup Start Time -->
                        <div class="col-sm-6">
                            <label class="required fw-medium mb-2">Pickup Start Time</label>
                            <input type="time" name="pickup_start_time" class="form-control" required>
                        </div>

                        <!-- Pickup End Time -->
                        <div class="col-sm-6">
                            <label class="required fw-medium mb-2">Pickup End Time</label>
                            <input type="time" name="pickup_end_time" class="form-control" required>
                        </div>

                        <!-- Expiry Date -->
                        <div class="col-sm-6">
                            <label class="fw-medium mb-2">Expiry Date</label>
                            <input type="date" name="product_expires" class="form-control">
                        </div>

                        <!-- Product Description -->
                        <div class="col-sm-12">
                            <label class="fw-medium mb-2">Product Description</label>
                            <textarea name="product_description" class="form-control" rows="5" placeholder="Write product description..."></textarea>
                        </div>

                        <!-- Thumbnail Image -->
                        <div class="col-sm-12">
                            <label class="fw-medium mb-2">Thumbnail Image</label>
                            <input type="file" name="thumbnail_image" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header position-relative">
                    <h6 class="fs-17 fw-semi-bold mb-0">Location</h6>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Zip Code -->
                        <div class="col-sm-4">
                            <label class="fw-medium mb-2">Zip Code</label>
                            <input type="text" name="zipcode" class="form-control" id="zipcode" placeholder="Enter Zipcode" required>
                            @error('zipcode')<i class="text-danger">{{ $message }}</i>@enderror
                        </div>

                        <!-- Location Name -->
                        <div class="col-sm-8">
                            <label class="fw-medium mb-2">Location Name</label>

                            <!-- Input field (visible for single location or initial state) -->
                            <input type="text" class="form-control" name="location_name" id="location_name" placeholder="Location name" readonly>

                            <!-- Custom styled select box (hidden initially) -->
                            <div class="form-control-wrap d-none" id="location_select_wrapper">
                                <div class="form-control-select">
                                    <select class="form-select" id="location_select" name="location_name">
                                        <!-- Options will be dynamically added here -->
                                    </select>
                                </div>
                            </div>

                            @error('location_name')<i class="text-danger">{{ $message }}</i>@enderror
                        </div>

                        <!-- Street Address -->
                        <div class="col-sm-12">
                            <label class="fw-medium mb-2">Street, No. (optional)</label>
                            <input
                                type="text"
                                class="form-control"
                                name="custom_address"
                                id="custom_address"
                                placeholder="Enter Street, No."
                                disabled>
                            @error('custom_address')<i class="text-danger">{{ $message }}</i>@enderror

                            <!-- Checkbox for Full Address -->
                            <div class="custom-control custom-checkbox mt-2">
                                <input
                                    type="checkbox"
                                    class="custom-control-input"
                                    id="customCheckforadress"
                                    name="customCheckforadress">
                                <label class="custom-control-label" for="customCheckforadress">Show full address</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Submit Button -->
            <div class="col-sm-12 text-end">
                <button type="submit" class="btn btn-primary">Create Product</button>
            </div>
        </form>
    </div>
</div>
@endsection

