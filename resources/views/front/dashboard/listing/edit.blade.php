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
                                    <span class="fw-semibold text-dark">02/</span>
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
                                {{-- <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Produktcode</label>
                                    <input type="text" name="product_code" class="form-control" placeholder="Code eingeben"
                                        value="{{ old('product_code', $product->product_code) }}" required>
                                    @error('product_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div> --}}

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
                                <div class="col-sm-12">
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
                                    <span class="fw-semibold text-dark">03/</span>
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
                                    <input type="text" name="pickup_start_time" class="form-control timepicker"
                                    value="{{ old('pickup_start_time') ?? substr($product->pickup_start_time, 0, 5) }}" required>
                                    @error('pickup_start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Pickup End Time -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Abholendzeit</label>
                                    <input type="text" name="pickup_end_time" class="form-control timepicker"
                                    value="{{ old('pickup_end_time') ?? substr($product->pickup_end_time, 0, 5) }}" required>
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
                                    <span class="fw-semibold text-dark">04/</span>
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
                                    <div class="upload-container">
                                        <input type="file" name="thumbnail_image" class="file-input single-image-upload"
                                            accept=".jpg, .png, image/jpeg, image/png">
                                        <div class="upload-placeholder">
                                            <i class="upload-icon fa fa-cloud-upload"></i>
                                            <p>Bild hochladen</p>
                                        </div>
                                    </div>
                                    <div class="preview-container mt-2">
                                        @if ($product->product_thumbnail_image)
                                            <div class="image-preview-container">
                                                <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                                    alt="Thumbnail">
                                                <div class="image-info">
                                                    <div class="file-name">{{ $product->product_thumbnail_image }}</div>
                                                    <div class="file-size">{{-- You might need to calculate file size --}}</div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="form-text">Empfohlene Größe: 350 x 350 px (png, jpg, jpeg).</div>
                                    @error('thumbnail_image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Multiple Image Upload -->
                                <div class="col-sm-6">
                                    <label class="required fw-medium mb-2">Galeriebilder (Max. 2)</label>
                                    <div class="upload-container">
                                        <input type="file" name="gallery_images[]" class="file-input multiple-image-upload"
                                            multiple accept=".jpg, .png, image/jpeg, image/png">
                                        <div class="upload-placeholder">
                                            <i class="upload-icon fa fa-cloud-upload"></i>
                                            <p>Bis zu 2 Bilder hochladen</p>
                                        </div>
                                    </div>
                                    <div class="gallery-preview-container mt-2">
                                        @if ($product->product_image)
                                            @foreach (json_decode($product->product_image) as $image)
                                                <div class="image-preview-container">
                                                    <img src="{{ asset('images/products/' . $image) }}" alt="Gallery Image">
                                                    <div class="image-info">
                                                        <div class="file-name">{{ $image }}</div>
                                                        <div class="file-size">{{-- Calculate file size here --}}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>

                                    <div class="form-text">Sie können bis zu 2 Bilder hochladen. Empfohlene Größe: 350 x 350 px
                                        (png, jpg, jpeg).</div>
                                    @error('gallery_images')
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

    <style>
        /* General Styling */
        .upload-container {
            border: 2px dashed #dc3545;
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 10px;
            position: relative;
            text-align: center;
            min-height: 150px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .upload-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fa;
            border-radius: 5px;
            pointer-events: none;
        }

        .upload-icon {
            font-size: 2em;
            color: #dc3545;
            margin-bottom: 5px;
        }

        .file-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        /* Image Preview Styles */
        .image-preview-container {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
            padding: 5px;
        }

        .image-preview-container img {
            max-width: 50px;
            max-height: 50px;
            border-radius: 4px;
            margin-right: 10px;
            object-fit: cover; /* Ensure images fill the space without distortion */
        }

        .image-info {
            flex-grow: 1;
        }

        .file-name {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .file-size {
            font-size: 0.8em;
            color: #777;
        }

        .remove-btn {
            background-color: #f44336;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        /* Gallery Styling */
        .gallery-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .remove-btn i {
            margin-right: 0 !important;
        }

        .remove-btn i:hover {
            color: #000000;
        }
    </style>

    <!-- upload image js -->
    <script>
        $(document).ready(function() {
            function handleImageUpload(input, previewContainer) {
                var container = $(input).closest('.upload-container');
                var placeholder = container.find('.upload-placeholder');

                previewContainer.empty();
                placeholder.hide();

                if (input.files && input.files.length > 0) {
                    // Limit the number of files to 2 for multiple uploads
                    var filesToUpload = (input.multiple && input.files.length > 2) ? Array.from(input.files).slice(0, 2) :
                        input.files;

                    $.each(filesToUpload, function(index, file) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            var preview = $('<div>').addClass('image-preview-container');
                            var img = $('<img>').attr('src', e.target.result).css({
                                'max-width': '50px',
                                'max-height': '50px',
                                'border-radius': '4px',
                                'margin-right': '10px',
                                'object-fit': 'cover'
                            });
                            var imageInfo = $('<div>').addClass('image-info');
                            var fileName = $('<div class="file-name">').text(file.name);
                            var fileSize = $('<div class="file-size">').text((file.size / 1024).toFixed(2) + ' KB');
                            var removeBtn = $('<button>').addClass('btn btn-danger btn-sm remove-btn')
                                .html('<i class="fa fa-remove"></i>') // Font Awesome trash icon
                                .on('click', function() {
                                    removePreview(preview, input, index);
                                });

                            imageInfo.append(fileName).append(fileSize);
                            preview.append(img).append(imageInfo).append(removeBtn);
                            previewContainer.append(preview);
                        };
                        reader.readAsDataURL(file);
                    });
                } else {
                    placeholder.show();
                }
            }

            function removePreview(preview, input, index) {
                preview.remove();
                updateFileInput(input, index);
                var container = $(input).closest('.upload-container');
                var placeholder = container.find('.upload-placeholder');
                if (!input.files || input.files.length === 0) {
                    placeholder.show();
                }
            }

            function updateFileInput(input, removeIndex) {
                var files = Array.from(input.files);
                files.splice(removeIndex, 1);

                var dataTransfer = new DataTransfer();
                files.forEach(function(file) {
                    dataTransfer.items.add(file);
                });

                input.files = dataTransfer.files;
            }

            $('.single-image-upload').on('change', function(e) {
                var previewContainer = $(this).closest('.col-sm-6').find('.preview-container');
                handleImageUpload(this, previewContainer);
            });

            $('.multiple-image-upload').on('change', function(e) {
                var previewContainer = $(this).closest('.col-sm-6').find('.gallery-preview-container');
                handleImageUpload(this, previewContainer);
            });
        });
    </script>
@endsection
