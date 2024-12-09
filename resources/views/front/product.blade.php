@extends('front.layouts.master')

@section('content')
    <!-- start header search bar  -->
    <form action="{{ route('product.search') }}" method="get" id="search-form">
        @csrf
        <div class="border-bottom border-top p-3 p-xl-0 search-bar">
            <div class="row g-3 g-xl-0">
                <!-- search bar title -->
                <div class="col-12 d-xl-none">
                    <div class="collapse show" id="CollapseText">
                        <h2 class="fw-semibold text-center search-bar-title mb-0">Find what<br> you <span
                                class="font-caveat text-primary">want</span></h2>
                    </div>
                </div>
                <div class="col-md-8 col-lg-5 col-xl-5">
                    <!-- Product Search Bar -->
                    <div class="search-select-input has-icon has-icon-y position-relative">
                        <!-- Input -->
                        <input class="form-control" type="text" id="product-search-input" name="search_input"
                            placeholder="What are you looking for?" value="{{ request('search_input') }}"
                            autocomplete="off">

                        <!-- Icon -->
                        <svg class="form-icon-start position-absolute top-50 bi bi-pin-map-fill"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 1 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8l3-4z" />
                            <path fill-rule="evenodd"
                                d="M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                        </svg>
                        <!-- icon -->
                        <svg class="form-icon-end position-absolute top-50 bi bi-crosshair"
                            xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#9b9b9b"
                            viewBox="0 0 16 16">
                            <path
                                d="M8.5.5a.5.5 0 0 0-1 0v.518A7.001 7.001 0 0 0 1.018 7.5H.5a.5.5 0 0 0 0 1h.518A7.001 7.001 0 0 0 7.5 14.982v.518a.5.5 0 0 0 1 0v-.518A7.001 7.001 0 0 0 14.982 8.5h.518a.5.5 0 0 0 0-1h-.518A7.001 7.001 0 0 0 8.5 1.018V.5Zm-6.48 7A6.001 6.001 0 0 1 7.5 2.02v.48a.5.5 0 0 0 1 0v-.48a6.001 6.001 0 0 1 5.48 5.48h-.48a.5.5 0 0 0 0 1h.48a6.002 6.002 0 0 1-5.48 5.48v-.48a.5.5 0 0 0-1 0v.48A6.001 6.001 0 0 1 2.02 8.5h.48a.5.5 0 0 0 0-1h-.48ZM8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" />
                        </svg>
                        <!-- Select Dropdown for Distance -->
                        <select class="input-select position-absolute top-50" name="distance" id="distanceDropdown">
                            <option value="" {{ request('distance') == '' ? 'selected' : '' }}>Select Distance
                            </option>
                            <option value="1" {{ request('distance') == '1' ? 'selected' : '' }}>+1 km</option>
                            <option value="5" {{ request('distance') == '5' ? 'selected' : '' }}>+5 km</option>
                            <option value="10" {{ request('distance') == '10' ? 'selected' : '' }}>+10 km</option>
                            <option value="20" {{ request('distance') == '20' ? 'selected' : '' }}>+20 km</option>
                            <option value="50" {{ request('distance') == '50' ? 'selected' : '' }}>+50 km</option>
                            <option value="100" {{ request('distance') == '100' ? 'selected' : '' }}>+100 km</option>
                            <option value="200" {{ request('distance') == '200' ? 'selected' : '' }}>+200 km</option>
                        </select>


                        <script>
                            $(document).ready(function() {
                                const $distanceDropdown = $("#distanceDropdown");
                                const $searchForm = $("#searchForm");

                                // Update the data-selected attribute when the user changes the dropdown
                                $distanceDropdown.on("change", function() {
                                    const selectedValue = $(this).val();
                                    if (selectedValue) {
                                        $(this).attr("data-selected", selectedValue); // Store the selected value
                                    } else {
                                        $(this).removeAttr("data-selected"); // Clear attribute if no selection
                                    }
                                });

                                // Remove `distance` if no explicit selection is made before form submission
                                $searchForm.on("submit", function() {
                                    if (!$distanceDropdown.attr("data-selected")) {
                                        $distanceDropdown.removeAttr("name"); // Remove `name` attribute if no value is selected
                                    }
                                });
                            });
                        </script>
                        <!-- Suggestions Dropdown -->
                        <ul id="product-suggestions-list" class="dropdown-menu w-100"></ul>
                    </div>

                    <!-- Include CSS for Suggestions Dropdown -->
                    <style>
                        #product-suggestions-list {
                            max-height: 200px;
                            overflow-y: auto;
                            position: absolute;
                            top: 100%;
                            left: 0;
                            z-index: 1000;
                            background: #fff;
                            color: #000;
                            list-style: none;
                            padding: 0;
                            margin: 0;
                            display: none;
                            border: 1px solid #d3d3d3;
                        }

                        #product-suggestions-list li {
                            padding: 10px;
                            cursor: pointer;
                        }

                        #product-suggestions-list li:hover {
                            background-color: #f0f0f0;
                        }
                    </style>
                    <script>
                        $(document).ready(function() {
                            const $productSearchInput = $('#product-search-input');
                            const $productSuggestionsList = $('#product-suggestions-list');

                            // Fetch product suggestions based on user input
                            $productSearchInput.on('input', function() {
                                const searchTerm = $(this).val().trim();

                                if (searchTerm.length > 1) {
                                    $.ajax({
                                        url: `/search-products?term=${encodeURIComponent(searchTerm)}`,
                                        method: 'GET',
                                        success: function(data) {
                                            $productSuggestionsList.empty(); // Clear previous suggestions
                                            if (data.length > 0) {
                                                data.forEach(function(productName) {
                                                    const $listItem = $('<li>').text(productName);
                                                    $listItem.on('click', function() {
                                                        $productSearchInput.val(
                                                            productName
                                                        ); // Update the input field
                                                        $productSuggestionsList
                                                            .hide(); // Hide suggestions
                                                    });
                                                    $productSuggestionsList.append($listItem);
                                                });
                                                $productSuggestionsList.show(); // Show suggestions
                                            } else {
                                                $productSuggestionsList.hide(); // Hide if no suggestions
                                            }
                                        }
                                    });
                                } else {
                                    $productSuggestionsList.hide(); // Hide suggestions if input is empty
                                }
                            });

                            // Hide product suggestions when clicking outside
                            $(document).on('click', function(e) {
                                if (!$(e.target).closest('#product-search-input, #product-suggestions-list').length) {
                                    $productSuggestionsList.hide();
                                }
                            });
                        });
                    </script>
                </div>
                <div class="col-md-2 col-lg-2 col-xl-2 d-none d-lg-block">
                    <!-- Custom Styled Dropdown -->
                    <div class="dropdown align-items-center d-flex search-field w-100">
                        <button class="btn btn-light dropdown-toggle w-100" type="button" id="categoryDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            All Categories
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                            @foreach ($categories as $category)
                                <li class="dropdown-item dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                        data-category-id="{{ $category->id }}">
                                        {{ $category->category_name }}
                                    </a>
                                    @if ($category->parentSubcategories->count())
                                        <ul class="dropdown-menu">
                                            @foreach ($category->parentSubcategories as $subCategory)
                                                <li class="dropdown-item dropdown">
                                                    <a class="dropdown-toggle" href="#" role="button"
                                                        data-subcategory-id="{{ $subCategory->id }}">
                                                        {{ $subCategory->sub_cat_name }}
                                                    </a>
                                                    @if ($subCategory->childSubcategories->count())
                                                        <ul class="dropdown-menu">
                                                            @foreach ($subCategory->childSubcategories as $childSubCategory)
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        data-child-subcategory-id="{{ $childSubCategory->id }}">
                                                                        {{ $childSubCategory->child_sub_cat_name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Hidden Inputs -->
                    <input type="hidden" name="category_id" id="category_id" value="">
                    <input type="hidden" name="subcategory_id" id="subcategory_id" value="">
                    <input type="hidden" name="child_subcategory_id" id="child_subcategory_id" value="">


                    <!-- Custom Dropdown Styling -->
                    <style>
                        .btn-light {
                            background-color: transparent !important;
                            border: none;
                            font-size: 14px;
                            font-weight: normal;
                            text-transform: capitalize;
                            text-align: left;
                        }

                        .btn-light:hover,
                        .btn-light:focus {
                            background-color: #f8f9fa;
                        }

                        .dropdown-menu {
                            border: none;
                            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                            min-width: 250px;
                            padding: 0;
                        }

                        .dropdown-item {
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            padding: 10px 15px;
                            font-size: 14px;
                            cursor: pointer;
                        }

                        .dropdown-item:hover {
                            background-color: #f8f9fa;
                        }

                        .dropdown-item.dropdown:hover>.dropdown-menu {
                            display: block;
                            position: absolute;
                            top: 0;
                            left: 100%;
                            margin-top: -10px;
                            z-index: 1000;
                        }

                        .dropdown-item.dropdown>.dropdown-toggle::after {
                            float: right;
                        }

                        .dropdown-item.dropdown:hover>.dropdown-toggle::after {
                            transform: rotate(90deg);
                        }

                        @media (max-width: 768px) {
                            .dropdown-menu {
                                position: static;
                                width: 100%;
                            }

                            .dropdown-item.dropdown:hover>.dropdown-menu {
                                position: static;
                                margin-top: 0;
                            }

                            .dropdown-item {
                                font-size: 16px;
                                padding: 12px;
                            }
                        }
                    </style>

                    <!-- Custom Dropdown JavaScript -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const categoryBtn = document.getElementById('categoryDropdownBtn');
                            const categoryInput = document.getElementById('category_id');
                            const subcategoryInput = document.getElementById('subcategory_id');
                            const childSubcategoryInput = document.getElementById('child_subcategory_id');

                            // Handle category selection
                            document.querySelectorAll('[data-category-id]').forEach(function(element) {
                                element.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const categoryId = this.getAttribute('data-category-id');
                                    const categoryName = this.textContent;

                                    // Update button text
                                    categoryBtn.textContent = categoryName;

                                    // Update hidden input
                                    categoryInput.value = categoryId;

                                    // Reset other hidden inputs
                                    subcategoryInput.value = '';
                                    childSubcategoryInput.value = '';
                                });
                            });

                            // Handle subcategory selection
                            document.querySelectorAll('[data-subcategory-id]').forEach(function(element) {
                                element.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const subcategoryId = this.getAttribute('data-subcategory-id');
                                    const subcategoryName = this.textContent;

                                    // Update button text
                                    categoryBtn.textContent = subcategoryName;

                                    // Update hidden input
                                    subcategoryInput.value = subcategoryId;

                                    // Reset child subcategory input
                                    childSubcategoryInput.value = '';
                                });
                            });

                            // Handle child subcategory selection
                            document.querySelectorAll('[data-child-subcategory-id]').forEach(function(element) {
                                element.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const childSubcategoryId = this.getAttribute('data-child-subcategory-id');
                                    const childSubcategoryName = this.textContent;

                                    // Update button text
                                    categoryBtn.textContent = childSubcategoryName;

                                    // Update hidden input
                                    childSubcategoryInput.value = childSubcategoryId;
                                });
                            });
                        });
                    </script>
                </div>


                <div class="col-md-2 col-lg-2 col-xl-5 d-none d-lg-block">
                    <div class="search-select-input has-icon has-icon-y position-relative">
                        <!-- input -->
                        <input type="text" id="location-input-product" class="form-control search-input filter"
                            placeholder="Zip code or city" autocomplete="off"
                            value="{{ request('location_name') ? request('location_name') . ' (' . request('location_zipcode') . ')' : '' }}">
                        <!-- icon -->
                        <svg class="form-icon-start position-absolute top-50 search-icon z-1 bi bi-geo-alt"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            viewBox="0 0 16 16">
                            <path
                                d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z" />
                            <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                        </svg>
                        <ul id="location-suggestions-product" class="dropdown-menu w-100"></ul>

                    </div>
                </div>

                <!-- Hidden Inputs for Form Submission -->
                <input type="hidden" name="location_name" id="location_name_product"
                    value="{{ old('pro_location_name') }}">
                <input type="hidden" name="location_zipcode" id="location_zipcode_product"
                    value="{{ old('pro_zipcode') }}">

                <style>
                    #location-suggestions-product {
                        max-height: 200px;
                        overflow-y: auto;
                        position: absolute;
                        top: 100%;
                        left: 0;
                        z-index: 1000;
                        border: 1px solid #d3d3d3;
                        background: #fff;
                        list-style: none;
                        padding: 0;
                        margin: 0;
                        display: none;
                        width: 100%;
                    }

                    #location-suggestions-product li {
                        padding: 10px;
                        cursor: pointer;
                        display: flex;
                        justify-content: space-between;
                        font-size: 12px;
                        white-space: normal;
                        word-wrap: break-word;
                        overflow: hidden;
                        text-overflow: ellipsis;
                    }

                    #location-suggestions-product li:hover {
                        background-color: #f0f0f0;
                    }

                    #location-suggestions-product li span {
                        display: block;
                        overflow: hidden;
                        text-overflow: ellipsis;
                        white-space: nowrap;
                    }
                </style>
                <script>
                    $(document).ready(function() {
                        const $locationInput = $('#location-input-product');
                        const $suggestionsList = $('#location-suggestions-product');
                        const $locationNameInput = $('#location_name_product');
                        const $locationZipcodeInput = $('#location_zipcode_product');

                        // Handle input for location search
                        $locationInput.on('input', function() {
                            const searchTerm = $(this).val().trim();

                            if (searchTerm.length > 1) {
                                $.ajax({
                                    url: /search-locations?term=${encodeURIComponent(searchTerm)},
                                    method: 'GET',
                                    success: function(data) {
                                        $suggestionsList.empty();

                                        if (Array.isArray(data) && data.length > 0) {
                                            data.forEach(function(location) {
                                                const listItem = $('<li>')
                                                    .html( < span > $ {
                                                        location.zipcode
                                                    } < /span> <span>${location.name}</span > )
                                                    .on('click', function() {
                                                        // Update input field
                                                        $locationInput.val($ {
                                                            location.name
                                                        }($ {
                                                            location.zipcode
                                                        }));

                                                        // Update hidden fields
                                                        $locationNameInput.val(location.name);
                                                        $locationZipcodeInput.val(location
                                                            .zipcode);

                                                        // Hide suggestions
                                                        $suggestionsList.hide();
                                                    });

                                                $suggestionsList.append(listItem);
                                            });

                                            $suggestionsList.show();
                                        } else {
                                            $suggestionsList.hide();
                                        }
                                    },
                                    error: function(error) {
                                        console.error('Error fetching locations:', error);
                                    }
                                });
                            } else {
                                $suggestionsList.hide();
                            }
                        });

                        // Hide location suggestions when clicking outside
                        $(document).on('click', function(e) {
                            if (!$locationInput.is(e.target) && !$suggestionsList.is(e.target)) {
                                $suggestionsList.hide();
                            }
                        });
                    });
                </script>


                {{-- <div class="col-lg-3 col-md-4 col-mg-3 d-xl-none gap-3 gap-md-2 hstack justify-content-center">
                    <a href="#" class="sidebarCollapse align-items-center d-flex justify-content-center filters-text fw-semibold gap-2">
                        <i class="fa-solid fa-arrow-up-short-wide fs-18"></i>
                        <span>All filters</span>
                    </a>
                    <div class="h-75 mt-auto vr d-md-none"></div>
                    <a href="#" id="mapCollapse" class="align-items-center d-flex justify-content-center filters-text fw-semibold gap-2">
                        <i class="fa-solid fa-map-location-dot fs-18"></i>
                        <span>Map</span>
                    </a>
                </div> --}}
            </div>
        </div>
    </form>
    <!-- end /. header search bar  -->

    <script>
        $(document).ready(function() {
            const $categoryInput = $("#category_id");
            const $subCategoryInput = $("#subcategory_id");
            const $childSubCategoryInput = $("#child_subcategory_id");
            const $distanceInput = $("#distanceDropdown");
            const $locationNameInput = $("#location_name_product");
            const $locationZipcodeInput = $("#location_zipcode_product");
            const $resultsContainer = $("#results-container");
            const $searchInput = $("#product-search-input");
            const $locationSuggestionsList = $("#location-suggestions-product");
            const $productSuggestionsList = $("#product-suggestions-list");
            const $categoryDropdownBtn = $("#categoryDropdown");


            // Function to handle AJAX submission
            function submitFilters() {
                const formData = $("#search-form").serialize(); // Serialize form data
                const queryString = formData; // Use serialized data as query string

                $.ajax({
                    url: `/product/search?${queryString}`, // Append query string to URL
                    method: "GET",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    success: function(data) {
                        if (data.redirect) {
                            window.location.href = data.redirect; // Redirect to the URL
                        } else if (data.html) {
                            $("#results-container").html(data.html); // Update results dynamically
                        }
                    },
                    error: function(error) {
                        console.error("Error:", error);
                    }
                });
            }

            // Function to update the dropdown button text
            function updateDropdownButtonText(text) {
                $categoryDropdownBtn.text(text);
            }

            // Prepopulate dropdown based on query params
            function prepopulateSelection() {
                const urlParams = new URLSearchParams(window.location.search);

                const categoryId = urlParams.get("category_id");
                const subCategoryId = urlParams.get("subcategory_id");
                const childSubCategoryId = urlParams.get("child_subcategory_id");

                if (childSubCategoryId) {
                    $childSubCategoryInput.val(childSubCategoryId);
                    updateDropdownButtonText($(`[data-child-subcategory-id="${childSubCategoryId}"]`).text()
                        .trim());
                } else if (subCategoryId) {
                    $subCategoryInput.val(subCategoryId);
                    updateDropdownButtonText($(`[data-subcategory-id="${subCategoryId}"]`).text().trim());
                } else if (categoryId) {
                    $categoryInput.val(categoryId);
                    updateDropdownButtonText($(`[data-category-id="${categoryId}"]`).text().trim());
                } else {
                    updateDropdownButtonText("All Categories");
                }
            }

            // Submit the form with the selected values
            function submitForm() {
                const form = $("#search-form");
                form.submit();
            }

            // Handle category selection
            $("[data-category-id]").on("click", function(e) {
                e.preventDefault();
                const categoryId = $(this).data("category-id");

                $categoryInput.val(categoryId);
                $subCategoryInput.val("");
                $childSubCategoryInput.val("");

                updateDropdownButtonText($(this).text().trim());
                submitForm();
            });

            // Handle subcategory selection
            $("[data-subcategory-id]").on("click", function(e) {
                e.preventDefault();
                const subCategoryId = $(this).data("subcategory-id");

                $subCategoryInput.val(subCategoryId);
                $childSubCategoryInput.val("");

                updateDropdownButtonText($(this).text().trim());
                submitForm();
            });

            // Handle child subcategory selection
            $("[data-child-subcategory-id]").on("click", function(e) {
                e.preventDefault();
                const childSubCategoryId = $(this).data("child-subcategory-id");

                $childSubCategoryInput.val(childSubCategoryId);

                updateDropdownButtonText($(this).text().trim());
                submitForm();
            });

            // Initialize selections on page load
            prepopulateSelection();

            // Handle distance selection
            $("[data-distance]").on("click", function(e) {
                e.preventDefault();
                const value = $(this).data("distance");
                $distanceInput.val(value);
                $("#distanceDropdown").text(`+ ${value} km`);
                submitFilters();
            });

            // Handle search input with suggestions
            $searchInput.on("input", function() {
                const searchTerm = $(this).val().trim();
                if (searchTerm.length > 1) {
                    $.ajax({
                        url: `/search-products?term=${encodeURIComponent(searchTerm)}`,
                        method: "GET",
                        success: function(data) {
                            const $productSuggestions = $("#product-suggestions-list");
                            $productSuggestions.empty();
                            if (data.length > 0) {
                                data.forEach((productName) => {
                                    const listItem = $(
                                        `<li><span>${productName}</span></li>`);
                                    listItem.on("click", function() {
                                        $searchInput.val(productName);
                                        $productSuggestions.hide();
                                        submitFilters();
                                    });
                                    $productSuggestions.append(listItem);
                                });
                                $productSuggestions.show();
                            } else {
                                $productSuggestions.hide();
                            }
                        },
                    });
                }
            });

            // Handle location input with suggestions
            $("#location-input-product").on("input", function() {
                const searchTerm = $(this).val().trim();
                if (searchTerm.length > 1) {
                    $.ajax({
                        url: `/search-locations?term=${encodeURIComponent(searchTerm)}`,
                        method: "GET",
                        success: function(data) {
                            $locationSuggestionsList.empty();
                            if (data.length > 0) {
                                data.forEach((location) => {
                                    const listItem = $(
                                        `<li><span>${location.zipcode}</span> <span>${location.name}</span></li>`
                                    );
                                    listItem.on("click", function() {
                                        $("#location-input").val(
                                            `${location.name} (${location.zipcode})`
                                        );
                                        $locationNameInput.val(location.name);
                                        $locationZipcodeInput.val(location
                                            .zipcode);
                                        $locationSuggestionsList.hide();
                                        submitFilters();
                                    });
                                    $locationSuggestionsList.append(listItem);
                                });
                                $locationSuggestionsList.show();
                            } else {
                                $locationSuggestionsList.hide();
                            }
                        },
                    });
                } else {
                    $locationSuggestionsList.hide();
                }
            });

            // Hide suggestions on clicking outside
            $(document).on("click", function(e) {
                if (!$("#location-input-product").is(e.target) && !$locationSuggestionsList.is(e.target)) {
                    $locationSuggestionsList.hide();
                }
            });
        });
    </script>


    <div class="py-3 py-xl-5 bg-gradient">
        <div class="container">
            <div class="row">
                <aside class="col-xl-3 filters-col content pe-lg-4 pe-xl-5 shadow-end">
                    <!-- start sidebar filters -->
                    <div class="js-sidebar-filters-mobile">
                        <!-- filter header -->
                        <div
                            class="border-bottom d-flex justify-content-between align-items-center p-3 sidebar-filters-header d-xl-none">
                            <div
                                class="align-items-center btn-icon d-flex filter-close justify-content-center rounded-circle">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-x-lg" viewBox="0 0 16 16">
                                    <path
                                        d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z" />
                                </svg>
                            </div>
                            <span class="fs-3 fw-semibold">Filters</span>
                            <span class="text-primary fw-medium">Clear</span>
                        </div>
                        <!-- end /. filter header -->
                        <div class="sidebar-filters-body p-3 p-xl-0">
                            <div class="mb-4 border-bottom pb-4">
                                <div class="mb-3">
                                    <h4 class="fs-5 fw-semibold mb-1">Price Filter</h4>
                                    <p class="mb-0 small">Select min and max price range</p>
                                </div>
                                <!-- Start Range Slider -->
                                <div class="js-range-slider"></div>
                                <!-- End Range Slider -->
                            </div>
                            <div class="mb-4 border-bottom pb-4">
                                <div class="mb-3">
                                    <h4 class="fs-5 fw-semibold mb-2">Categories</h4>
                                    <p class="mb-0 small">Duis a leo sit amet odio volutpat auctor ut a lorem.</p>
                                </div>
                                <!-- Start Form Check -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsOne">
                                    <label class="form-check-label" for="skillsOne">Eat & Drink<span
                                            class="count fs-13 ms-1 text-muted">(62)</span></label>
                                </div>
                                <!-- End Form Check -->
                                <!-- Start Form Check -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsTwo"
                                        checked>
                                    <label class="form-check-label" for="skillsTwo">Coaching<span
                                            class="count fs-13 ms-1 text-muted">(31)</span></label>
                                </div>
                                <!-- End Form Check -->
                                <!-- Start Form Check -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsThree">
                                    <label class="form-check-label" for="skillsThree">Apartments<span
                                            class="count fs-13 ms-1 text-muted">(20)</span></label>
                                </div>
                                <!-- End Form Check -->
                                <!-- Start Form Check -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsFour">
                                    <label class="form-check-label" for="skillsFour">Services<span
                                            class="count fs-13 ms-1 text-muted">(43)</span></label>
                                </div>
                                <!-- End Form Check -->
                                <!-- Start Form Check -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsFive">
                                    <label class="form-check-label" for="skillsFive">Classifieds<span
                                            class="count fs-13 ms-1 text-muted">(16)</span></label>
                                </div>
                                <!-- End Form Check -->
                                <!-- Start Form Check -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsSix">
                                    <label class="form-check-label" for="skillsSix">Fitness<span
                                            class="count fs-13 ms-1 text-muted">(22)</span></label>
                                </div>
                                <!-- End Form Check -->
                                <!-- Start Form Check -->
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsSeven">
                                    <label class="form-check-label" for="skillsSeven">Events<span
                                            class="count fs-13 ms-1 text-muted">(21)</span></label>
                                </div>
                                <!-- End Form Check -->
                                <!-- Start Form Check -->
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" value="" id="skillsEight">
                                    <label class="form-check-label" for="skillsEight">Other<span
                                            class="count fs-13 ms-1 text-muted">(17)</span></label>
                                </div>
                                <!-- End Form Check -->
                            </div>
                            <div class="mb-4 border-bottom pb-4">
                                <div class="mb-3">
                                    <h4 class="fs-5 fw-semibold mb-1">Order by</h4>
                                    <p class="mb-0 small">Duis a leo sit amet odio volutpat auctor ut a lorem.</p>
                                </div>
                                <!-- Start Select2 -->
                                <select class="form-select">
                                    <option value="1">Latest</option>
                                    <option value="2">Nearby</option>
                                    <option value="3">Top rated</option>
                                    <option value="4">Random</option>
                                    <option value="5">A-Z</option>
                                </select>
                                <!-- /.End Select2 -->
                            </div>
                            <!-- start apply button -->
                            <button type="button" class="btn btn-primary w-100">Apply filters</button>
                            <!-- end /. apply button -->
                            <!-- start clear filters -->
                            <a href="#"
                                class="align-items-center d-flex fw-medium gap-2 justify-content-center mt-2 small text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2v1z" />
                                    <path
                                        d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466z" />
                                </svg>
                                Clear filters
                            </a>
                            <!-- end /. clear filters -->
                        </div>
                    </div>
                    <!-- end /. sidebar filters -->
                </aside>
                <div class="col-xl-9 ps-lg-4 ps-xl-5 sidebar">
                    <!-- start toolbox  -->
                    <div class="d-flex flex-wrap align-items-center mb-3 gap-2">
                        <div class="col fs-18 text-nowrap">All <span class="fw-bold text-dark">9,069</span> listing found
                        </div>
                    </div>
                    <!-- end /. toolbox  -->
                    <!-- start card list -->
                    <div class="card border-0 shadow-sm overflow-hidden rounded-4 mb-4 card-hover card-hover-bg">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 row">
                                <div class="col-lg-5 col-md-5 col-xl-4 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/01.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-xl-8 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            <a href=""
                                                class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle"
                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-bs-title="Bookmark">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                                                    <path
                                                        d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                        <div
                                            class="align-items-center d-flex flex-wrap gap-1 text-primary  card-start mb-2">
                                            <!-- start ratings -->
                                            <i class="fa-solid fa-star"></i>
                                            <!-- end /. ratings -->
                                            <!-- start rating counter text -->
                                            <span class="fw-medium text-primary"><span class="fs-6 fw-semibold me-1">(if
                                                    the customer search by distace then its showing the calculation km based
                                                    on customer search & product lon & lat)</span>zipcode & location
                                                name</span>
                                            <!-- end /. rating counter text -->
                                        </div>
                                        <!-- start card title -->
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            Product name
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                fill="currentColor" class="bi bi-patch-check-fill text-success"
                                                viewBox="0 0 16 16">
                                                <path
                                                    d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                                </path>
                                            </svg>
                                        </h4>
                                        <!-- end /. card title -->
                                        <!-- start card description -->
                                        <p class="mt-3 fs-15">product desctription </p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                            <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <span>if the product have discount price then its show discount price
                                                    otherwise show the regular price with euro sign also add the text
                                                    success</span>
                                            </a>
                                        </div>
                                        <!-- end contact content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end /. card list -->
                    <!-- start pagination -->
                    <nav class="justify-content-center mt-5 pagination align-items-center">
                        <a class="prev page-numbers" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-arrow-left-short" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M12 8a.5.5 0 0 1-.5.5H5.707l2.147 2.146a.5.5 0 0 1-.708.708l-3-3a.5.5 0 0 1 0-.708l3-3a.5.5 0 1 1 .708.708L5.707 7.5H11.5a.5.5 0 0 1 .5.5z" />
                            </svg>
                            previous
                        </a>
                        <span class="page-numbers current">1</span>
                        <a class="page-numbers" href="#">2</a>
                        <a class="next page-numbers" href="#">
                            next
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                class="bi bi-arrow-right-short" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M4 8a.5.5 0 0 1 .5-.5h5.793L8.146 5.354a.5.5 0 1 1 .708-.708l3 3a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708-.708L10.293 8.5H4.5A.5.5 0 0 1 4 8z" />
                            </svg>
                        </a>
                    </nav>
                    <!-- end /. pagination -->
                </div>
            </div>
        </div>
    </div>
@endsection
