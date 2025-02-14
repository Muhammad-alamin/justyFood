@extends('vendor.layouts.master')

@section('content')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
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
    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="body-content">
                                <div class="container-xxl">

                                    <!-- Warning Message -->
                                    @if (session('success'))
                                        <div class="alert alert-danger">
                                            {{ session()->get('success') }}
                                        </div>
                                    @endif
                                    <form action="{{ route('products.update', encrypt($product->id)) }}" method="post"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <div class="card mb-4">
                                            <div class="card-header position-relative">
                                                <h6 class="fs-17 fw-semi-bold mb-0">Grundinformationen</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-4">
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="required fw-medium mb-2">Produktname</label>
                                                            <input type="text" name="product_name"
                                                                class="form-control @error('product_name') is-invalid @enderror"
                                                                placeholder="Produktnamen eingeben"
                                                                value="{{ old('product_name', isset($product) ? $product->product_name : null) }}"
                                                                required>
                                                            @error('product_name')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="required fw-medium mb-2">Kategorie</label>
                                                            <select name="category_id" id="category_id"
                                                                class="form-select @error('category_id') is-invalid @enderror"
                                                                required>
                                                                <option value="" selected disabled>Kategorie auswählen
                                                                </option>
                                                                @foreach ($categories as $category)
                                                                    <option value="{{ $category->id }}"
                                                                        {{ old('category_id', isset($product) ? $product->category_id : null) == $category->id ? 'selected' : '' }}>
                                                                        {{ $category->category_name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @error('category_id')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Unterkategorie</label>
                                                            <select name="parent_sub_cat" id="parentSubCategorySelect"
                                                                class="form-select @error('parent_sub_cat') is-invalid @enderror">
                                                                <option value="" selected disabled>Unterkategorie
                                                                    auswählen</option>
                                                                @if (isset($parent_cat))
                                                                    @foreach ($parent_cat as $parentCat)
                                                                        <option value="{{ $parentCat->id }}"
                                                                            {{ old('parent_sub_cat', isset($product) ? $product->sub_cat_id : null) == $parentCat->id ? 'selected' : '' }}>
                                                                            {{ $parentCat->sub_cat_name }}</option>
                                                                    @endforeach
                                                                @endif
                                                                <!-- The options for parent subcategory will be populated dynamically using JavaScript -->
                                                            </select>
                                                            @error('parent_sub_cat')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Kind-Unterkategorie</label>
                                                            <select name="child_sub_cat" id="childSubCategorySelect"
                                                                class="form-select @error('child_sub_cat') is-invalid @enderror">
                                                                <option value="" selected disabled>Kind-Unterkategorie
                                                                    auswählen</option>
                                                                @if (isset($child_cat))
                                                                    @foreach ($child_cat as $childCat)
                                                                        <option value="{{ $childCat->id }}"
                                                                            {{ old('child_sub_cat', isset($product) ? $product->child_sub_cat_id : null) == $childCat->id ? 'selected' : '' }}>
                                                                            {{ $childCat->child_sub_cat_name }}</option>
                                                                    @endforeach
                                                                @endif
                                                                <!-- The options for child subcategory will be populated dynamically using JavaScript -->
                                                            </select>
                                                            @error('child_sub_cat')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="card mb-4">
                                            <div class="card-header position-relative">
                                                <h6 class="fs-17 fw-semi-bold mb-0">Details</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-4">
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label
                                                                class="required fw-medium mb-2">Produktbeschreibung</label>
                                                            <textarea name="product_description"
                                                                class="form-control summernote-basic @error('product_description') is-invalid @enderror"
                                                                rows="7"
                                                                placeholder="Produktbeschreibung schreiben...">{!! strip_tags(old('product_description', isset($product) ? $product->product_description : '')) !!}</textarea>
                                                            @error('product_description')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Regulärer Preis</label>
                                                            <input type="text" name="product_regular_price"
                                                                class="form-control @error('product_regular_price') is-invalid @enderror"
                                                                placeholder="Regulären Preis eingeben"
                                                                value="{{ old('product_regular_price', isset($product) ? $product->product_regular_price : null) }}">
                                                            @error('product_regular_price')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Rabattpreis</label>
                                                            <input type="text" name="product_discount_price"
                                                                class="form-control @error('product_discount_price') is-invalid @enderror"
                                                                placeholder="Rabattpreis eingeben"
                                                                value="{{ old('product_discount_price', isset($product) ? $product->product_discount_price : null) }}">
                                                            @error('product_discount_price')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Menge</label>
                                                            <input type="number" name="product_quantity"
                                                                class="form-control @error('product_quantity') is-invalid @enderror"
                                                                placeholder="Menge eingeben"
                                                                value="{{ old('product_quantity', isset($product) ? $product->product_quantity : null) }}">
                                                            @error('product_quantity')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Produktstatus</label>
                                                            <select name="product_status"
                                                                class="form-select @error('product_status') is-invalid @enderror">
                                                                <option selected disabled>Status auswählen</option>
                                                                <option value="Active"
                                                                    {{ old('product_status', isset($product) ? $product->product_status : null) == 'Active' ? 'selected' : '' }}>
                                                                    Aktiv
                                                                </option>
                                                                <option value="Inactive"
                                                                    {{ old('product_status', isset($product) ? $product->product_status : null) == 'Inactive' ? 'selected' : '' }}>
                                                                    Inaktiv</option>
                                                            </select>
                                                            @error('product_status')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Abholstartzeit</label>
                                                            <input type="text" name="pickup_start_time"
                                                                class="form-control timepicker @error('pickup_start_time') is-invalid @enderror"
                                                                placeholder="Abholstartzeit wählen"
                                                                value="{{ old('pickup_start_time') ?? substr($product->pickup_start_time, 0, 5) }}"
                                                                required>
                                                            @error('pickup_start_time')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Abholendzeit</label>
                                                            <input type="text" name="pickup_end_time"
                                                                class="form-control timepicker @error('pickup_end_time') is-invalid @enderror"
                                                                placeholder="Abholendzeit wählen"
                                                                value="{{ old('pickup_end_time') ?? substr($product->pickup_end_time, 0, 5) }}"
                                                                required>
                                                            @error('pickup_end_time')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Ablaufdatum</label>
                                                            <input type="date" name="product_expires"
                                                                class="form-control date-picker @error('product_expires') is-invalid @enderror"
                                                                value="{{ old('product_expires', $product->product_expires ? \Carbon\Carbon::parse($product->product_expires)->format('Y-m-d') : null) }}"
                                                                placeholder="Ablaufdatum wählen">
                                                            @error('product_expires')
                                                                <div class="invalid-feedback">{{ $message }}</div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        <div class="card mb-4">
                                            <div class="card-header position-relative">
                                                <h6 class="fs-17 fw-semi-bold mb-0">Galerie</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-4">
                                                    <div class="col-sm-6">
                                                        <label class="fw-medium mb-2">Miniaturansicht</label>
                                                        <div class="upload-container">
                                                            <input type="file" name="thumbnail_image"
                                                                class="file-input single-image-upload @error('thumbnail_image') is-invalid @enderror"
                                                                accept=".jpg, .png, image/jpeg, image/png">
                                                            <div class="upload-placeholder">
                                                                <i class="upload-icon fa fa-cloud-upload"></i>
                                                                <p>Bild hochladen</p>
                                                            </div>
                                                        </div>
                                                        <!-- Display the existing thumbnail image if available -->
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
                                                        <div class="preview-container mt-2"></div>
                                                        <div class="form-text">Empfohlen für 350 x 350 px (png, jpg, jpeg,
                                                            webp).</div>
                                                        @error('thumbnail_image')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>

                                                    <!-- Multiple Image Upload -->
                                                    <div class="col-sm-6">
                                                        <label class="fw-medium mb-2">Mehrere Bilder (Max. 2)</label>
                                                        <div class="upload-container">
                                                            <input type="file" name="gallery_images[]"
                                                                class="file-input multiple-image-upload @error('gallery_images') is-invalid @enderror"
                                                                multiple accept=".jpg, .png, image/jpeg, image/png">
                                                            <div class="upload-placeholder">
                                                                <i class="upload-icon fa fa-cloud-upload"></i>
                                                                <p>Bis zu 2 Bilder hochladen</p>
                                                            </div>
                                                        </div>
                                                        <!-- Display the existing gallery images if available -->
                                                        @if (!empty($product->product_image))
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
                                                        @endif
                                                        <div class="gallery-preview-container mt-2"></div>
                                                        <div class="form-text">Sie können bis zu 2 Bilder hochladen.
                                                            Empfohlene Größe: 350 x 350 px (png, jpg, jpeg, webp).</div>
                                                        @error('gallery_images')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card mb-4">
                                            <div class="card-header position-relative">
                                                <h6 class="fs-17 fw-semi-bold mb-0">Standort</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-4">
                                                    <div class="col-sm-4">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Postleitzahl</label>
                                                            <input type="text" name="zipcode" class="form-control"
                                                                id="zipcode" placeholder="Postleitzahl eingeben"
                                                                value="{{ old('zipcode', $product->pro_zipcode ?? '') }}"
                                                                required>
                                                            @error('zipcode')
                                                                <i class="text-danger">{{ $message }}</i>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-8">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Standortname</label>
                                                            <input type="text" class="form-control" name="location_name"
                                                                id="location_name" placeholder="Standortname"
                                                                value="{{ old('location_name', $product->pro_location_name ?? '') }}"
                                                                readonly>

                                                            <div class="form-control-wrap d-none"
                                                                id="location_select_wrapper">
                                                                <div class="form-control-select">
                                                                    <select class="form-select" id="location_select"
                                                                        name="location_name">
                                                                        <!-- Options will be dynamically added here -->
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            @error('location_name')
                                                                <i class="text-danger">{{ $message }}</i>
                                                            @enderror
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label class="fw-medium mb-2">Straße, Nr. (optional)</label>
                                                            <input type="text" class="form-control" name="custom_address"
                                                                id="custom_address" placeholder="Straße, Nr. eingeben"
                                                                value="{{ old('custom_address', $product->custom_address ?? '') }}"
                                                                disabled>
                                                            @error('custom_address')
                                                                <i class="text-danger">{{ $message }}</i>
                                                            @enderror

                                                            <div class="custom-control custom-checkbox mt-2">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customCheckforadress" name="customCheckforadress"
                                                                    {{ old('customCheckforadress') ? 'checked' : '' }}>
                                                                <label class="custom-control-label"
                                                                    for="customCheckforadress">Vollständige
                                                                    Adresse anzeigen</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card mb-4">
                                            <div class="card-header position-relative">
                                                <h6 class="fs-17 fw-semi-bold mb-0">Öffnungszeiten</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="accordion listing-accordion" id="accordionExample">
                                                    <div class="accordion-item bg-transparent mb-3 rounded-4">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button bg-transparent bg-white collapsed text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" fill="currentColor" class="bi bi-alarm text-primary me-3" viewBox="0 0 16 16">
                                                                    <path d="M8.5 5.5a.5.5 0 0 0-1 0v3.362l-1.429 2.38a.5.5 0 1 0 .858.515l1.5-2.5A.5.5 0 0 0 8.5 9V5.5z" />
                                                                    <path d="M6.5 0a.5.5 0 0 0 0 1H7v1.07a7.001 7.001 0 0 0-3.273 12.474l-.602.602a.5.5 0 0 0 .707.708l.746-.746A6.97 6.97 0 0 0 8 16a6.97 6.97 0 0 0 3.422-.892l.746.746a.5.5 0 0 0 .707-.708l-.601-.602A7.001 7.001 0 0 0 9 2.07V1h.5a.5.5 0 0 0 0-1h-3zm1.038 3.018a6.093 6.093 0 0 1 .924 0 6 6 0 1 1-.924 0zM0 3.5c0 .753.333 1.429.86 1.887A8.035 8.035 0 0 1 4.387 1.86 2.5 2.5 0 0 0 0 3.5zM13.5 1c-.753 0-1.429.333-1.887.86a8.035 8.035 0 0 1 3.527 3.527A2.5 2.5 0 0 0 13.5 1z" />
                                                                </svg>
                                                                <span class="fs-18 fw-medium">Öffnungszeiten hinzufügen</span><span class="count fs-13 ms-1 text-muted">(optional)</span>
                                                            </button>
                                                        </h2>
                                                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                                            <div class="accordion-body p-4">
                                                                <div class="mb-3 row">
                                                                    <label class="col-sm-2 col-form-label fw-medium">Montag</label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="monday_open" placeholder="Öffnen" value="{{ old('monday_open', isset($product) ? substr($product->monday_open, 0, 5) : null) }}">
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="monday_close" placeholder="Schließen" value="{{ old('monday_close', isset($product) ? substr($product->monday_close, 0, 5) : null) }}">
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 row">
                                                                    <label class="col-sm-2 col-form-label fw-medium">Dienstag</label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker"  name="tuesday_open" placeholder="Öffnen" value="{{ old('tuesday_open', isset($product) ? substr($product->tuesday_open, 0, 5) : null) }}">
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="tuesday_close" placeholder="Schließen" value="{{ old('tuesday_close', isset($product) ? substr($product->tuesday_close, 0, 5) : null) }}">
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 row">
                                                                    <label class="col-sm-2 col-form-label fw-medium">Mittwoch</label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="wednesday_open" placeholder="Öffnen" value="{{ old('wednesday_open', isset($product) ? substr($product->wednesday_open, 0, 5) : null) }}">
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="wednesday_close" placeholder="Schließen" value="{{ old('wednesday_close', isset($product) ? substr($product->wednesday_close, 0, 5) : null) }}">
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 row">
                                                                    <label class="col-sm-2 col-form-label fw-medium">Donnerstag</label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="thursday_open" placeholder="Öffnen" value="{{ old('thursday_open', isset($product) ? substr($product->thursday_open, 0, 5) : null) }}">
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="thursday_close" placeholder="Schließen" value="{{ old('thursday_close', isset($product) ? substr($product->thursday_close, 0, 5) : null) }}">
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 row">
                                                                    <label class="col-sm-2 col-form-label fw-medium">Freitag</label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker"  name="friday_open" placeholder="Öffnen"  value="{{ old('friday_open', isset($product) ? substr($product->friday_open, 0, 5) : null) }}">
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="friday_close" placeholder="Schließen" value="{{ old('friday_close', isset($product) ? substr($product->friday_close, 0, 5) : null) }}">
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3 row">
                                                                    <label class="col-sm-2 col-form-label fw-medium">Samstag</label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="saturday_open" placeholder="Öffnen" value="{{ old('saturday_open', isset($product) ? substr($product->saturday_open, 0, 5) : null) }}">
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker"  name="saturday_close" placeholder="Schließen" value="{{ old('saturday_close', isset($product) ? substr($product->saturday_close, 0, 5) : null) }}">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <label class="col-sm-2 col-form-label fw-medium">Sonntag</label>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="sunday_open" placeholder="Öffnen" value="{{ old('sunday_open', isset($product) ? substr($product->sunday_open, 0, 5) : null) }}">
                                                                    </div>
                                                                    <div class="col-sm-5">
                                                                        <input type="text" class="form-control timepicker" name="sunday_close" placeholder="Schließen" value="{{ old('sunday_close', isset($product) ? substr($product->sunday_close, 0, 5) : null) }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center mt-5">
                                            <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2">
                                                <span>Produkt Aktualisieren</span>
                                                <span class="vr"></span>
                                                <i class="fa-arrow-right fa-solid fs-14"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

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
                    var filesToUpload = (input.multiple && input.files.length > 2) ? Array.from(input.files).slice(0, 2) : input.files;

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
        <script>
            $(document).ready(function() {
                 $('#customCheckforadress').change(function() {
                if ($(this).is(':checked')) {
                    $('#custom_address').removeAttr('disabled');
                } else {
                    $('#custom_address').attr('disabled', 'disabled');
                }
            });
        });
    </script>
@endsection
