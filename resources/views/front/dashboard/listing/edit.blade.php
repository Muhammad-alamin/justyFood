@extends('front.layouts.master')

@section('content')
    <!-- start page header -->
    <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
        <img class="bg-image" src="{{ asset('front/assets/images/testimonilabg.webp') }}" alt="Image">
        <div class="container overlay-content">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-8 col-xl-7">
                    <!-- start section header -->
                    <div class="section-header text-center mb-5" data-aos="fade-down">
                        <!-- start section header -->
                        <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Bearbeiten Sie Ihr <span
                                class="font-caveat text-primary">Produkt</span> Angebot</h2>
                        <!-- end /. section header title -->
                        <!-- start description -->
                        <div class="sub-title fs-18">Geben Sie alle notwendigen Details für Ihr Produkt an, damit es hervorsticht
                            und Käufer anzieht. Füllen Sie das untenstehende Formular aus, um zu beginnen.</div>
                        <!-- end /. section header sub title -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
        </div>
    </section>
    <!-- end /. page header -->
    <!-- start add listing section -->
    <div class="py-5 bg-light m-3 rounded-4">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-8">
                    <!-- start section header -->
                    <div class="section-header text-center mb-5" data-aos="fade-down">
                        <!-- start subtitle -->
                        <div
                            class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">
                            Angebot</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2 class="display-5 fw-semibold mb-3 section-header__title text-capitalize">Angebot bearbeiten</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Entdecken Sie spannende Kategorien. <span
                                class="text-primary fw-semibold">Finden Sie, was Sie suchen.</span></div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
            <div class="row justify-content-center g-4">
                <div class="col-xl-10 col-xxl-9">
                    <form action="{{ route('front.addlisting.update', encrypt($product->id)) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="border-0 card listing-form mb-4 p-4 rounded-4 shadow-sm">
                            <div class="align-items-sm-center bg-light d-sm-flex mb-4 p-4 rounded-3">
                                <div class="d-flex flex-shrink-0 gap-1">
                                    <span class="fw-semibold text-dark">01/</span>
                                    <div
                                        class="align-items-center bg-primary card-icon d-flex justify-content-center mb-2 rounded-circle text-white">
                                        <i class="fa-solid fa-user fs-5"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="fw-semibold font-caveat fs-2">Grundinformationen</h4>
                                    <p class="mb-0 fs-15">Bitte geben Sie unten die grundlegenden Informationen für Ihr Produktangebot an.</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <!-- Product Name -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Produktname</label>
                                    <input type="text" name="product_name" class="form-control"
                                        placeholder="Produktnamen eingeben"
                                        value="{{ old('product_name', $product->product_name) }}" required>
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Category -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Kategorie</label>
                                    <select name="category_id" class="form-select" id="categorySelect" required>
                                        <option value="" disabled>Kategorie auswählen</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $category->id == $product->category_id ? 'selected' : '' }}>
                                                {{ $category->category_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Subcategory -->
                                <div class="col-sm-6">
                                    <label class="fw-medium mb-2">Unterkategorie</label>
                                    <select name="parent_sub_cat" class="form-select" id="parentSubCategorySelect"
                                        {{ $product->sub_cat_id ? '' : 'disabled' }}>
                                        <option value="" selected disabled>Unterkategorie auswählen</option>
                                        @foreach ($subcategories as $subcategory)
                                            <option value="{{ $subcategory->id }}"
                                                {{ $subcategory->id == $product->sub_cat_id ? 'selected' : '' }}>
                                                {{ $subcategory->sub_cat_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('parent_sub_cat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Child Subcategory -->
                                <div class="col-sm-6">
                                    <label class="fw-medium mb-2">Kind-Unterkategorie</label>
                                    <select name="child_sub_cat" class="form-select" id="childSubCategorySelect"
                                        {{ $product->child_sub_cat_id ? '' : 'disabled' }}>
                                        <option value="" selected disabled>Kind-Unterkategorie auswählen</option>
                                        @foreach ($childSubcategories as $childSubcategory)
                                            <option value="{{ $childSubcategory->id }}"
                                                {{ $childSubcategory->id == $product->child_sub_cat_id ? 'selected' : '' }}>
                                                {{ $childSubcategory->child_sub_cat_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('child_sub_cat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="border-0 card listing-form mb-4 p-4 rounded-4 shadow-sm">
                            <div class="align-items-sm-center bg-light d-sm-flex mb-4 p-4 rounded-3">
                                <div class="d-flex flex-shrink-0 gap-1">
                                    <span class="fw-semibold text-dark">04/</span>
                                    <div
                                        class="align-items-center bg-primary card-icon d-flex justify-content-center mb-2 rounded-circle text-white">
                                        <i class="fa-solid fa-circle-info fs-5"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="fw-semibold font-caveat fs-2">Details</h4>
                                    <p class="mb-0 fs-15">Bitte geben Sie zusätzliche Details zum Produkt an, z. B. den Produktcode, die Menge und die Beschreibung.</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <!-- Product Code -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Produktcode</label>
                                    <input type="text" name="product_code" class="form-control" placeholder="Code eingeben"
                                        value="{{ old('product_code', $product->product_code) }}" required>
                                    @error('product_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- <!-- Quantity -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Menge</label>
                                    <input type="number" name="product_quantity" class="form-control"
                                        placeholder="Menge eingeben"
                                        value="{{ old('product_quantity', $product->product_quantity) }}" required>
                                    @error('product_quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div> --}}

                                <!-- Product Status -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Produktstatus</label>
                                    <select name="product_status" class="form-select" required>
                                        <option selected disabled>Status auswählen</option>
                                        <option value="Active"
                                            {{ $product->product_status == 'Active' ? 'selected' : '' }}>
                                            Aktiv</option>
                                        <option value="Inactive"
                                            {{ $product->product_status == 'Inactive' ? 'selected' : '' }}>Inaktiv
                                        </option>
                                    </select>
                                    @error('product_status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Product Description -->
                                <div class="col-sm-12">
                                    <label class="fw-medium mb-2">Produktbeschreibung</label>
                                    <textarea name="product_description" class="form-control" rows="5" placeholder="Produktbeschreibung schreiben...">{{ old('product_description', $product->product_description) }}</textarea>
                                    @error('product_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="border-0 card listing-form mb-4 p-4 rounded-4 shadow-sm">
                            <div class="align-items-sm-center bg-light d-sm-flex mb-4 p-4 rounded-3">
                                <div class="d-flex flex-shrink-0 gap-1">
                                    <span class="fw-semibold text-dark">05/</span>
                                    <div
                                        class="align-items-center bg-primary card-icon d-flex justify-content-center mb-2 rounded-circle text-white">
                                        <i class="fa-solid fa-clock fs-5"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="fw-semibold font-caveat fs-2">Abholzeit</h4>
                                    <p class="mb-0 fs-15">Bitte geben Sie die Abholzeit für das Produkt unten an.</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <!-- Pickup Start Time -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Abholstartzeit</label>
                                    <input type="time" name="pickup_start_time" class="form-control"
                                        value="{{ old('pickup_start_time', $product->pickup_start_time) }}" required>
                                    @error('pickup_start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Pickup End Time -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Abholendzeit</label>
                                    <input type="time" name="pickup_end_time" class="form-control"
                                        value="{{ old('pickup_end_time', $product->pickup_end_time) }}" required>
                                    @error('pickup_end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Expiry Date -->
                                <div class="col-sm-6">
                                    <label class="fw-medium mb-2">Ablaufdatum</label>
                                    <input type="date" name="product_expires" class="form-control"
                                        value="{{ old('product_expires', $product->product_expires) }}">
                                    @error('product_expires')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="border-0 card listing-form mb-4 p-4 rounded-4 shadow-sm">
                            <div class="align-items-sm-center bg-light d-sm-flex mb-4 p-4 rounded-3">
                                <div class="d-flex flex-shrink-0 gap-1">
                                    <span class="fw-semibold text-dark">03/</span>
                                    <div
                                        class="align-items-center bg-primary card-icon d-flex justify-content-center mb-2 rounded-circle text-white">
                                        <i class="fa-solid fa-image fs-5"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="fw-semibold font-caveat fs-2">Galerie</h4>
                                    <p class="mb-0 fs-15">Sie können Produktbilder für Ihr Angebot hochladen. Sie können bis zu 2 Bilder hochladen.</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <!-- Thumbnail Image -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Miniaturansicht</label>

                                    <!-- Display the existing thumbnail image if available -->
                                    @if (!empty($product->product_thumbnail_image))
                                        <div class="existing-thumbnail mt-2">
                                            <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                                alt="Aktuelle Miniaturansicht" style="max-width: 100px; margin-bottom: 10px;">
                                            <span class="text-muted d-block">Aktuelle Miniaturansicht</span>
                                        </div>
                                    @endif

                                    <!-- Upload new thumbnail image -->
                                    <input type="file" name="thumbnail_image" class="form-control single-image-upload"
                                        accept=".jpg, .png, image/jpeg, image/png" style="height: 38px;">
                                    @error('thumbnail_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="preview-container mt-2"></div>
                                    <div class="form-text">Empfohlene Größe: 350 x 350 px (png, jpg, jpeg).</div>
                                </div>

                                <!-- Multiple Image Upload -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Galeriebilder (Max. 2)</label>

                                    <!-- Display the existing gallery images if available -->
                                    @if (!empty($product->product_image))
                                        <div class="existing-gallery mt-2">
                                            @foreach (json_decode($product->product_image, true) as $galleryImage)
                                                <div class="image-preview"
                                                    style="display: inline-block; margin-right: 10px;">
                                                    <img src="{{ asset('images/products/' . $galleryImage) }}"
                                                        alt="Galeriebild" style="max-width: 80px; margin-bottom: 5px;">
                                                    <span class="text-muted d-block">Aktuell</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Upload new gallery images -->
                                    <input type="file" name="gallery_images[]"
                                        class="form-control multiple-image-upload" multiple
                                        accept=".jpg, .png, image/jpeg, image/png" style="height: 38px;">
                                    @error('gallery_images')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="gallery-preview-container mt-2"></div>
                                    <div class="form-text">Sie können bis zu 2 Bilder hochladen. Empfohlene Größe: 350 x 350 px
                                        (png, jpg, jpeg).</div>
                                </div>
                            </div>
                        </div>

                        <div class="border-0 card listing-form mb-4 p-4 rounded-4 shadow-sm">
                            <div class="align-items-sm-center bg-light d-sm-flex mb-4 p-4 rounded-3">
                                <div class="d-flex flex-shrink-0 gap-1">
                                    <span class="fw-semibold text-dark">02/</span>
                                    <div
                                        class="align-items-center bg-primary card-icon d-flex justify-content-center mb-2 rounded-circle text-white">
                                        <i class="fa-solid fa-location-dot fs-5"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h4 class="fw-semibold font-caveat fs-2">Standort</h4>
                                    <p class="mb-0 fs-15">Bitte geben Sie die Standortdetails für Ihr Produkt an.</p>
                                </div>
                            </div>
                            <div class="row g-4">
                                <!-- Zip Code -->
                                <div class="col-sm-4">
                                    <label class="fw-medium mb-2">Postleitzahl</label>
                                    <input type="text" name="zipcode" id="zipcode" class="form-control"
                                        placeholder="Postleitzahl eingeben"
                                        value="{{ old('zipcode', $product->pro_zipcode ?? '') }}" required>
                                    @error('zipcode')
                                        <i class="text-danger">{{ $message }}</i>
                                    @enderror
                                </div>

                                <!-- Location Name -->
                                <div class="col-sm-8">
                                    <label class="fw-medium mb-2">Standortname</label>

                                    <input type="text" class="form-control" name="location_name" id="location_name"
                                        placeholder="Standortname"
                                        value="{{ old('location_name', $product->pro_location_name ?? '') }}" readonly>
                                    <div class="form-control-wrap d-none" id="location_select_wrapper">
                                        <div class="form-control-select">
                                            <select class="form-select" id="location_select" name="location_name">
                                                <!-- Options will be dynamically added here -->
                                            </select>
                                        </div>
                                    </div>

                                    @error('location_name')
                                        <i class="text-danger">{{ $message }}</i>
                                    @enderror
                                </div>

                                <!-- Street Address -->
                                <div class="col-sm-12">
                                    <label class="fw-medium mb-2">Straße, Nr. (optional)</label>
                                    <input type="text" class="form-control" name="custom_address" id="custom_address"
                                    placeholder="Straße, Nr. eingeben"
                                    value="{{ old('custom_address', $product->custom_address ?? '') }}" disabled>
                                    @error('custom_address')
                                        <i class="text-danger">{{ $message }}</i>
                                    @enderror

                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input" id="customCheckforadress"
                                            name="customCheckforadress"
                                            {{ old('customCheckforadress') ? 'checked' : '' }}> <label
                                            class="custom-control-label" for="customCheckforadress">Vollständige
                                            Adresse eingeben</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-5">
                            <!-- Start Button -->
                            <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2">
                                <span>Produkt aktualisieren</span>
                                <span class="vr"></span>
                                <i class="fa-arrow-right fa-solid fs-14"></i>
                            </button>
                            <!-- /.End Button -->
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. add listing section -->

    <!-- upload image css -->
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

    <!-- upload image js -->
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

                        var removeBtn = $('<button>').text('Entfernen')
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
                        alert('Sie können maximal 2 Bilder hochladen.');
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

                            var removeBtn = $('<button>').text('Entfernen')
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
