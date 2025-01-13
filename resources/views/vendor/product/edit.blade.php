@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
        <div class="nk-content ">
            <div class="container-fluid">
                <div class="nk-content-inner">
                    <div class="nk-content-body">
                        <div class="components-preview wide-md mx-auto">
                            <div class="nk-block nk-block-lg">
                                <form action="{{ route('products.update', encrypt($product->id)) }}" method="post" class="gy-3"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('put')
                                    <div class="col-lg-12">
                                        <div class="card">
                                            @if (session('success'))
                                                <div class="alert alert-danger">
                                                    {{ session()->get('success') }}
                                                </div>
                                            @endif
                                            <div class="card-inner">
                                                <div class="row g-3 align-center">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Category Name</label>
                                                            <div class="form-control-wrap">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" name="category_id"
                                                                        id="category" data-search="on">
                                                                        <option selected="" disabled="">Select Category
                                                                        </option>
                                                                        @foreach ($categories as $key => $category)
                                                                            <option
                                                                                @if (old('category_id', isset($product) ? $product->category_id : null) == $category->id) selected @endif
                                                                                value="{{ $category->id }}">
                                                                                {{ $category->category_name }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('category_id')
                                                                        <i class="text-danger">{{ $message }}</i>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if (isset($product->ParentSubcategory->id))
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="default-06">Parent Sub category
                                                                    Name</label>
                                                                <div class="form-control-wrap ">
                                                                    <div class="form-control-select">
                                                                        <select class="form-control" name="parent_sub_cat"
                                                                            id="parent_sub_cat">
                                                                            @foreach ($parent_cat as $key => $parent_cat)
                                                                                <option
                                                                                    @if (old('parent_sub_cat_id', isset($product) ? $product->parent_sub_cat_id : null) == $parent_cat->id) selected @endif
                                                                                    value="{{ $parent_cat->id }}">
                                                                                    {{ $parent_cat->sub_cat_name }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('parent_sub_cat')
                                                                            <i class="text-danger">{{ $message }}</i>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    @if (isset($product->childSubcategory->id))
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label class="form-label" for="default-06">Child Sub category
                                                                    Name</label>
                                                                <div class="form-control-wrap ">
                                                                    <div class="form-control-select">
                                                                        <select class="form-control" name="child_sub_cat"
                                                                            id="child_sub_cat">
                                                                            @foreach ($child_cat as $key => $child_cat)
                                                                                <option
                                                                                    @if (old('parent_sub_cat_id', isset($product) ? $product->child_sub_cat_id : null) == $child_cat->id) selected @endif
                                                                                    value="{{ $child_cat->id }}">
                                                                                    {{ $child_cat->child_sub_cat_name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                        @error('child_sub_cat')
                                                                            <i class="text-danger">{{ $message }}</i>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_name" class="form-label">Food
                                                                    Name</label>
                                                                <input type="text" class="form-control" name="product_name"
                                                                    id="product_name"
                                                                    value="{{ old('product_name', isset($product) ? $product->product_name : null) }}"
                                                                    placeholder="Enter Food name">
                                                                @error('product_name')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_description" class="form-label">Food
                                                                    Description</label>
                                                                <textarea class="form-control no-resize summernote-basic" name="product_description" id="product_description"
                                                                    placeholder="Enter Food Description"> {{ old('product_description', isset($product) ? $product->product_description : null) }} </textarea>
                                                                @error('product_description')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_code" class="form-label">Food
                                                                    Code</label>
                                                                <input type="text" class="form-control" name="product_code"
                                                                    id="product_code"
                                                                    value="{{ old('product_code', isset($product) ? $product->product_code : null) }}"
                                                                    placeholder="Enter Food Code">
                                                                @error('product_code')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_regular_price" class="form-label">Food
                                                                    Regular Price</label>
                                                                <input type="text" class="form-control"
                                                                    name="product_regular_price" id="product_regular_price"
                                                                    value="{{ old('product_regular_price', isset($product) ? $product->product_regular_price : null) }}"
                                                                    placeholder="Enter Food Regular price">
                                                                @error('product_regular_price')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_discount_price" class="form-label">Food
                                                                    Discount Price</label>
                                                                <input type="text" class="form-control"
                                                                    name="product_discount_price" id="product_discount_price"
                                                                    value="{{ old('product_discount_price', isset($product) ? $product->product_discount_price : null) }}"
                                                                    placeholder="Enter Food Discount price">
                                                                @error('product_discount_price')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_quantity" class="form-label">Food
                                                                    Quantity</label>
                                                                <input type="text" class="form-control"
                                                                    name="product_quantity" id="product_quantity"
                                                                    value="{{ old('product_quantity', isset($product) ? $product->product_quantity : null) }}"
                                                                    placeholder="Enter Food quantity">
                                                                @error('product_quantity')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Expiration Date Field -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="product_expires" class="form-label">Product
                                                                    Expiration Date</label>
                                                                <input type="date" class="form-control"
                                                                    name="product_expires" id="product_expires"
                                                                    value="{{ old('product_expires', $product->product_expires) }}"
                                                                    placeholder="Enter expiration date">
                                                                @error('product_expires')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Pickup Start Time -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="pickup_start_time">Pickup Start Time</label>
                                                            <input type="time" name="pickup_start_time"
                                                                id="pickup_start_time"
                                                                class="form-control @error('pickup_start_time') is-invalid @enderror"
                                                                value="{{ old('pickup_start_time', $product->pickup_start_time) }}"
                                                                required>
                                                            @error('pickup_start_time')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <!-- Pickup End Time -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="pickup_end_time">Pickup End Time</label>
                                                            <input type="time" name="pickup_end_time" id="pickup_end_time"
                                                                class="form-control @error('pickup_end_time') is-invalid @enderror"
                                                                value="{{ old('pickup_end_time', $product->pickup_end_time) }}"
                                                                required>
                                                            @error('pickup_end_time')
                                                                <span class="invalid-feedback" role="alert">
                                                                    <strong>{{ $message }}</strong>
                                                                </span>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <div class="form-group">
                                                                <label for="product_status" class="form-label">Food
                                                                    Status</label>
                                                                <div class="form-check">
                                                                    <input type="radio" name="product_status"
                                                                        class="form-check-input"
                                                                        @if (old('product_status', isset($product) ? $product->product_status : null) == 'Active') checked @endif
                                                                        value="Active" id="Active">
                                                                    <label for="active">Active</label>
                                                                </div>

                                                                <div class="form-check">
                                                                    <input type="radio" name="product_status"
                                                                        class="form-check-input"
                                                                        @if (old('product_status', isset($product) ? $product->product_status : null) == 'Inactive') checked @endif
                                                                        value="Inactive" id="Inactive">
                                                                    <label for="inactive">Inactive</label>
                                                                </div>
                                                                @error('product_status')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label" for="default-06">Upload Thumbnail
                                                                (Recommended to 350 x 350 px (png, jpg, jpeg, webp).)
                                                                Image</label>
                                                            <div class="form-control-wrap">
                                                                <!-- Display the existing thumbnail image if available -->
                                                                @if (!empty($product->product_thumbnail_image))
                                                                    <div class="existing-thumbnail mt-2">
                                                                        <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                                                            alt="Current Thumbnail"
                                                                            style="max-width: 100px; margin-bottom: 10px;">
                                                                        <span class="text-muted d-block">Current
                                                                            Thumbnail</span>
                                                                    </div>
                                                                @endif
                                                                <input type="file" name="thumbnail_image"
                                                                    class="form-control single-image-upload"
                                                                    accept=".jpg, .png, image/jpeg, image/png"
                                                                    style="height: 38px;">
                                                                @error('thumbnail_image')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                                <div class="preview-container mt-2"></div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label" for="default-06">Upload Gallery
                                                                Images(Max 2) (Recommended to 350 x 350 px (png, jpg, jpeg,
                                                                webp).)</label>
                                                            <div class="form-control-wrap">
                                                                <!-- Display the existing gallery images if available -->
                                                                @if (!empty($product->product_image))
                                                                    <div class="existing-gallery mt-2">
                                                                        @foreach (json_decode($product->product_image, true) as $galleryImage)
                                                                            <div class="image-preview"
                                                                                style="display: inline-block; margin-right: 10px;">
                                                                                <img src="{{ asset('images/products/' . $galleryImage) }}"
                                                                                    alt="Gallery Image"
                                                                                    style="max-width: 80px; margin-bottom: 5px;">
                                                                                <span class="text-muted d-block">Current</span>
                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                                <input type="file" name="gallery_images[]"
                                                                    class="form-control multiple-image-upload" multiple
                                                                    accept=".jpg, .png, image/jpeg, image/png"
                                                                    style="height: 38px;">
                                                                @error('gallery_images')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                                <div class="gallery-preview-container mt-2"></div>

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                    <br>
                                                    <div class="col-lg-12">
                                                        <div class="nk-block-head nk-block-head-sm">
                                                            <div class="nk-block-between g-3">
                                                                <div class="nk-block-head-content">
                                                                    <h3 class="nk-block-title page-title">Location</h3>
                                                                </div>
                                                            </div>
                                                            <br>
                                                            @if (session('error'))
                                                                <div class="alert alert-danger">
                                                                    {{ session()->get('error') }}
                                                                </div>
                                                            @endif

                                                            @if (session('success'))
                                                                <div class="alert alert-success">
                                                                    {{ session()->get('success') }}
                                                                </div>
                                                            @endif
                                                        </div><!-- .nk-block-head -->
                                                        <div class="row g-4">
                                                            <!-- Zip Code Field -->
                                                            <div class="col-lg-3">
                                                                <div class="form-group">
                                                                    <div class="form-control-wrap">
                                                                        <label for="zipcode" class="form-label">Zip
                                                                            Code</label>
                                                                        <input type="text" class="form-control"
                                                                            name="zipcode" id="zipcode"
                                                                            value="{{ old('zipcode', $product->pro_zipcode ?? '') }}"
                                                                            placeholder="Enter Zipcode">
                                                                        @error('zipcode')
                                                                            <i class="text-danger">{{ $message }}</i>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- Location Name Field -->
                                                            <div class="col-lg-9">
                                                                <div class="form-group">
                                                                    <div class="form-control-wrap">
                                                                        <label for="location_name" class="form-label">Location
                                                                            Name</label>

                                                                        <input type="text" class="form-control"
                                                                            name="location_name" id="location_name"
                                                                            value="{{ old('location_name', $product->pro_location_name ?? '') }}"
                                                                            placeholder="Location name" readonly>

                                                                        <div class="form-control-wrap d-none"
                                                                            id="location_select_wrapper">
                                                                            <div class="form-control-select">
                                                                                <select class="form-control"
                                                                                    id="location_select" name="location_name">
                                                                                    <!-- Dynamically added options -->
                                                                                </select>
                                                                            </div>
                                                                        </div>

                                                                        @error('location_name')
                                                                            <i class="text-danger">{{ $message }}</i>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!-- Custom Address Field -->
                                                            <div class="col-lg-12">
                                                                <div class="form-group">
                                                                    <div class="form-control-wrap">
                                                                        <label for="custom_address" class="form-label">Street,
                                                                            No. (optional)</label>
                                                                        <input type="text" class="form-control"
                                                                            name="custom_address" id="custom_address"
                                                                            value="{{ old('custom_address', $product->custom_address ?? '') }}"
                                                                            placeholder="Enter Street, No.">
                                                                        @error('custom_address')
                                                                            <i class="text-danger">{{ $message }}</i>
                                                                        @enderror
                                                                    </div>
                                                                </div>
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input"
                                                                        name="customCheckforadress" id="customCheckforadress"
                                                                        {{ old('customCheckforadress') ? 'checked' : '' }}>
                                                                    <label class="custom-control-label"
                                                                        for="customCheckforadress">Show full address</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group mt-2">
                                                            <button type="submit"
                                                                class="btn btn-lg btn-primary">submit</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- card -->
                                    </div>
                                </form>
                            </div><!-- .nk-block -->
                        </div><!-- .components-preview -->
                    </div>
                </div>
            </div>
        </div>
        <!-- content @e -->

        <style>
            .image-preview {
                display: flex;
                align-items: center;
                margin-bottom: 10px;
            }

            .image-preview img {
                border: 1px solid #ddd;
                border-radius: 4px;
                padding: 5px;
                background-color: #f8f9fa;
            }
        </style>

        <script>
            $(document).ready(function() {
                // Single image upload
                $('.single-image-upload').on('change', function(e) {
                    var input = e.target;
                    var container = $(input).next(); // Preview container

                    // Clear previous preview
                    container.html('');

                    // Check if a file was selected
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            // Create preview and remove button
                            var preview = $('<div>').addClass('image-preview');

                            var img = $('<img>').attr('src', e.target.result)
                                .css('max-width', '100px')
                                .css('margin-right', '10px');

                            var removeBtn = $('<button>').text('Remove')
                                .addClass('btn btn-danger btn-sm')
                                .css('margin-left', '10px')
                                .on('click', function() {
                                    $(input).val(''); // Clear the file input
                                    container.html(''); // Clear the preview
                                });

                            preview.append(img).append(removeBtn);
                            container.append(preview);
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                });

                // Multiple image upload (limited to 2)
                $('.multiple-image-upload').on('change', function(e) {
                    var input = e.target;
                    var container = $(input).next(); // Preview container

                    // Clear previous previews
                    container.html('');

                    // Check if files were selected
                    if (input.files && input.files.length > 0) {
                        // Limit the number of files to 2
                        if (input.files.length > 2) {
                            alert('You can only upload a maximum of 2 images.');
                            $(input).val(''); // Clear the file input
                            return;
                        }

                        $.each(input.files, function(index, file) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                // Create preview and remove button
                                var preview = $('<div>').addClass('image-preview')
                                    .css('display', 'inline-block')
                                    .css('margin-right', '10px');

                                var img = $('<img>').attr('src', e.target.result)
                                    .css('max-width', '80px')
                                    .css('margin-bottom', '5px');

                                var removeBtn = $('<button>').text('Remove')
                                    .addClass('btn btn-danger btn-sm d-block mt-1')
                                    .on('click', function() {
                                        preview
                                            .remove(); // Remove this image from the container

                                        // Update file input (rebuild file list without this file)
                                        var dataTransfer = new DataTransfer();
                                        $.each(input.files, function(i, f) {
                                            if (i !== index) {
                                                dataTransfer.items.add(f);
                                            }
                                        });
                                        input.files = dataTransfer.files;
                                    });

                                preview.append(img).append(removeBtn);
                                container.append(preview);
                            };
                            reader.readAsDataURL(file);
                        });
                    }
                });
            });
        </script>

    @endsection
    <script src="https://code.jquery.com/jquery-3.6.0.js" integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
        crossorigin="anonymous"></script>

    <script type="text/javascript">
        $(document).ready(function() {

            $("#add-more").click(function() {
                var html = $(".copy").html();
                $(".after-add-more").after(html);
            });

            $("body").on("click", ".remove", function() {
                $(this).parents(".control-group").remove();
            });

        });
    </script>





    <!--<script type="text/javascript">
        $(function() {
            var category_id = $('[ name="category_id"]')

            category_id.change(function() {
                var id = $(this).val();

                if (id) {
                    $.ajax({
                        url: "{{ url('/vendor/sub_category/') }}/" + id,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $("#subcategory").empty();
                            $.each(data, function(key, value) {
                                $("#subcategory").append('<option value="' + value.id +
                                    '">' + value.subcat_name + '</option>').val(html
                                    .data.subcategory);
                            });
                        }
                    })
                } else {
                    alert('danger')
                }
            })
        })
    </script>-->
