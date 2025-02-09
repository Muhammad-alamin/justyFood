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

    <div class="body-content">
        <div class="container-xxl">

            <!-- Warning Message -->
            @if ($paymentSettings && $paymentSettings->payment_approval === 'Unapproved')
                <div class="alert alert-warning">
                    <strong>Hinweis:</strong> Ihre Zahlungsmethode ist derzeit
                    <strong>nicht genehmigt</strong>.
                    Bitte konfigurieren Sie diese und lassen Sie sie genehmigen, bevor Sie Produkte hochladen. <a
                        href="{{ route('vendor.payment.create') }}" target="_blank">Hier klicken, um zu
                        konfigurieren.</a>
                </div>
            @endif
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="card mb-4">
                    <div class="card-header position-relative">
                        <h6 class="fs-17 fw-semi-bold mb-0">Grundinformationen</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="required fw-medium mb-2">Produktname</label>
                                    <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror"
                                        placeholder="Produktnamen eingeben" value="{{ old('product_name') }}" required>
                                    @error('product_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="required fw-medium mb-2">Kategorie</label>
                                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                        <option value="" selected disabled>Kategorie auswählen</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                        class="form-select @error('parent_sub_cat') is-invalid @enderror"
                                        {{ old('category_id') ? '' : 'disabled' }}>
                                        <option value="" selected disabled>Unterkategorie auswählen</option>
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
                                        class="form-select @error('child_sub_cat') is-invalid @enderror"
                                        {{ old('parent_sub_cat') ? '' : 'disabled' }}>
                                        <option value="" selected disabled>Kind-Unterkategorie auswählen</option>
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
                                    <label class="required fw-medium mb-2">Produktbeschreibung</label>
                                    <textarea name="product_description" class="form-control summernote-basic @error('product_description') is-invalid @enderror"
                                        rows="7" placeholder="Produktbeschreibung schreiben...">{{ old('product_description') }}</textarea>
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
                                        placeholder="Regulären Preis eingeben" value="{{ old('product_regular_price') }}">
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
                                        placeholder="Rabattpreis eingeben" value="{{ old('product_discount_price') }}">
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
                                        placeholder="Menge eingeben" value="{{ old('product_quantity') }}">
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
                                        <option value="Active" {{ old('product_status') == 'Active' ? 'selected' : '' }}>Aktiv
                                        </option>
                                        <option value="Inactive" {{ old('product_status') == 'Inactive' ? 'selected' : '' }}>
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
                                        placeholder="Abholstartzeit wählen" value="{{ old('pickup_start_time') }}" required>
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
                                        placeholder="Abholendzeit wählen" value="{{ old('pickup_end_time') }}" required>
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
                                        value="{{ old('product_expires') }}" placeholder="Ablaufdatum wählen">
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
                                    <input type="file" name="thumbnail_image" class="file-input single-image-upload @error('thumbnail_image') is-invalid @enderror" accept=".jpg, .png, image/jpeg, image/png">
                                    <div class="upload-placeholder">
                                        <i class="upload-icon fa fa-cloud-upload"></i>
                                        <p>Bild hochladen</p>
                                    </div>
                                </div>
                                <div class="preview-container mt-2"></div>
                                <div class="form-text">Empfohlen für 350 x 350 px (png, jpg, jpeg, webp).</div>
                                @error('thumbnail_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Multiple Image Upload -->
                            <div class="col-sm-6">
                                <label class="fw-medium mb-2">Mehrere Bilder (Max. 2)</label>
                                <div class="upload-container">
                                    <input type="file" name="gallery_images[]" class="file-input multiple-image-upload @error('gallery_images') is-invalid @enderror" multiple accept=".jpg, .png, image/jpeg, image/png">
                                    <div class="upload-placeholder">
                                        <i class="upload-icon fa fa-cloud-upload"></i>
                                        <p>Bis zu 2 Bilder hochladen</p>
                                    </div>
                                </div>
                                <div class="gallery-preview-container mt-2"></div>
                                <div class="form-text">Sie können bis zu 2 Bilder hochladen. Empfohlene Größe: 350 x 350 px (png, jpg, jpeg, webp).</div>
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
                                    <input type="text" name="zipcode" class="form-control" id="zipcode"
                                        placeholder="Postleitzahl eingeben" value="{{ old('zipcode') }}" required>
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
                                        value="{{ old('location_name') }}" readonly>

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
                            </div>

                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="fw-medium mb-2">Straße, Nr. (optional)</label>
                                    <input type="text" class="form-control" name="custom_address"
                                        id="custom_address" placeholder="Straße, Nr. eingeben"
                                        value="{{ old('custom_address') }}" disabled>
                                    @error('custom_address')
                                        <i class="text-danger">{{ $message }}</i>
                                    @enderror

                                    <div class="custom-control custom-checkbox mt-2">
                                        <input type="checkbox" class="custom-control-input"
                                            id="customCheckforadress" name="customCheckforadress"
                                            {{ old('customCheckforadress') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="customCheckforadress">Vollständige
                                            Adresse anzeigen</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2"
                        @if ($paymentSettings && $paymentSettings->payment_approval === 'Unapproved') disabled @endif>
                        <span>Produkt erstellen</span>
                        <span class="vr"></span>
                        <i class="fa-arrow-right fa-solid fs-14"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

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
