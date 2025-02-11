@extends('front.layouts.master')

@section('content')
    <!-- start header search bar  -->
    <form action="{{ route('product.search') }}" method="get" id="search-form">
        @csrf
        <input type="hidden" name="order_by" id="order_by" value="{{ request()->order_by }}">

        <div class="border-bottom border-top p-3 p-xl-0 search-bar search-bar-container">
            <div class="row g-3 g-xl-0">
                <!-- search bar title -->
                <div class="col-12 d-xl-none">
                    <div class="collapse show" id="CollapseText">
                        <h2 class="fw-semibold text-center search-bar-title mb-0">Finde was du<br> <span
                                class="font-caveat text-primary">willst</span></h2>
                    </div>
                </div>
                <div class="col-md-8 col-lg-5 col-xl-5">
                    <!-- Product Search Bar -->
                    <div class="search-select-input has-icon has-icon-y position-relative search-bar-field">
                        <!-- Input -->
                        <input class="form-control" type="text" id="product-search-input" name="search_input"
                            placeholder="Suche.." value="{{ request('search_input') }}" autocomplete="off">

                        <!-- Icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="form-icon-start position-absolute top-50 bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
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
                            <option value="" {{ request('distance') == '' ? 'selected' : '' }}>Distanz Wählen
                            </option>
                            <option value="whole_town" {{ request('distance') == 'whole_town' ? 'selected' : '' }}>ganze
                                Stadt</option>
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
                            /* background: #fff; */
                            /* color: #000; */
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
                            background-color: #99c8ff;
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
                <div class="col-md-2 col-lg-2 col-xl-2">
                    <!-- Start Search Select -->
                    <div class="search-select has-icon position-relative">
                        <select class="form-select select2" id="categorySelect" name="category_id">
                            <option value="" >Alle Kategorien</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <!-- /.End Search Select -->
                </div>
                <style>

                    /* Dropdown Button Styling */
                    #categorySelect {
                        margin-top: 10px;
                        border: none;
                    }

                    /* Responsive Adjustments */
                    @media (max-width: 768px) {

                        #categorySelect {
                            padding: 12px 20px;
                            font-size: 16px;
                            border: var(--bs-border-width) solid var(--bs-border-color);
                            border-radius: 10 !important;
                        }
                    }
                </style>
                <script>
                    $(document).ready(function () {
                        const $categorySelect = $("#categorySelect");

                        if ($categorySelect.length) {
                            console.log("Category dropdown found");

                            $categorySelect.on("change", function () {
                                const selectedCategoryId = $(this).val();

                                const currentUrl = new URL(window.location.href);

                                if (selectedCategoryId === "") {
                                    currentUrl.searchParams.delete("category_id");
                                } else {
                                    currentUrl.searchParams.set("category_id", selectedCategoryId);
                                }

                                window.location.href = currentUrl.toString();
                            });

                            // Initialize dropdown with current category
                            const urlParams = new URLSearchParams(window.location.search);
                            const categoryId = urlParams.get("category_id") || "";
                            $categorySelect.val(categoryId);
                        } else {
                            console.error("Category dropdown not found");
                        }
                    });
                </script>
                {{-- <div class="col-md-2 col-lg-2 col-xl-2">
                    <!-- Custom Styled Dropdown -->
                    <div class="dropdown align-items-center d-flex search-field w-100 search-bar-field">
                        <button class="btn btn-light dropdown-toggle w-100" type="button" id="categoryDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                            <li class="dropdown-item">
                                <a href="#" data-category-id="0">All categories</a>
                            </li>
                            @foreach ($categories as $category)
                                <li class="dropdown-item {{ $category->parentSubcategories->count() ? 'dropdown' : '' }}">
                                    <a class="{{ $category->parentSubcategories->count() ? 'dropdown-toggle' : '' }}"
                                        href="#" role="button"
                                        data-bs-toggle="{{ $category->parentSubcategories->count() ? 'dropdown' : '' }}"
                                        data-category-id="{{ $category->id }}">
                                        {{ $category->category_name }}
                                    </a>
                                    @if ($category->parentSubcategories->count())
                                        <ul class="dropdown-menu">
                                            @foreach ($category->parentSubcategories as $subCategory)
                                                <li
                                                    class="dropdown-item {{ $subCategory->childSubcategories->count() ? 'dropdown' : '' }}">
                                                    <a class="{{ $subCategory->childSubcategories->count() ? 'dropdown-toggle' : '' }}"
                                                        href="#" role="button"
                                                        data-bs-toggle="{{ $subCategory->childSubcategories->count() ? 'dropdown' : '' }}"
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


                    <!-- Hidden Inputs to Store Selected IDs -->
                    <input type="hidden" name="category_id" id="category_id" value="">
                    <input type="hidden" name="subcategory_id" id="subcategory_id" value="">
                    <input type="hidden" name="child_subcategory_id" id="child_subcategory_id" value="">


                    <!-- Custom Dropdown Styling -->
                    <style>
                        .btn-light {
                            background-color: transparent !important;
                            /* Makes the background transparent */
                            border: none;
                            /* Removes any border */
                            box-shadow: none;
                            /* Removes box shadow */

                            font-weight: normal;
                            /* Keeps the font bold if needed */
                            text-transform: capitalize;
                        }

                        .btn-light:hover,
                        .btn-light:focus,
                        .btn-light:active {
                            background-color: transparent !important;
                            /* Ensures hover styles remain transparent */
                            border: none;
                            box-shadow: none;

                        }

                        /* Dropdown Button Styling */
                        #categoryDropdown {
                            margin-top: 10px;
                            background-color: transparent;
                            text-transform: capitalize;
                        }

                        /* Main Dropdown Menu */
                        .dropdown-menu {
                            position: absolute;
                            z-index: 1050;
                            /* Ensure it's above the slider */
                            background-color: #fff;
                            border: 1px solid #dee2e6;
                            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
                            min-width: 250px;
                            overflow: visible;
                            padding: 0;
                        }

                        /* Individual Dropdown Items */
                        .dropdown-item {
                            padding: 10px 15px;
                            font-size: 14px;
                            display: flex;
                            justify-content: space-between;
                            align-items: center;
                            color: #000;
                            cursor: pointer;
                            transition: all 0.3s;
                        }

                        .dropdown-item:hover {
                            background-color: #f8f9fa;
                        }

                        /* Submenu Styling */
                        .dropdown-item.dropdown:hover>.dropdown-menu {
                            display: block;
                            position: absolute;
                            top: 0;
                            left: 100%;
                            /* Align submenus to the right */
                            z-index: 1060;
                            margin-top: -10px;
                        }

                        /* Add an arrow for submenus */
                        .dropdown-item.dropdown>.dropdown-toggle::after {
                            content: '▸';
                            margin-left: 10px;
                            float: right;
                            font-size: 12px;
                            color: #888;
                            transition: transform 0.3s;
                        }

                        .dropdown-item.dropdown:hover>.dropdown-toggle::after {
                            transform: rotate(90deg);
                        }

                        /* Ensure no arrow appears for items without children */
                        .dropdown-item:not(.dropdown)>.dropdown-toggle::after {
                            display: none;
                        }

                        /* Fix Dropdown Display Issues with Parent Containers */
                        .hero-header-waves {
                            position: relative;
                            z-index: 1;
                            /* Ensures slider is beneath dropdown */
                            overflow: visible;
                            /* Prevents clipping */
                        }

                        .header-carousel {
                            position: relative;
                            z-index: 0;
                            /* Slider stays behind dropdown */
                        }

                        /* Responsive Adjustments */
                        @media (max-width: 768px) {
                            .dropdown-menu {
                                position: static;
                                width: 100%;
                                box-shadow: none;
                            }

                            .dropdown-item.dropdown:hover>.dropdown-menu {
                                position: static;
                                margin-top: 0;
                            }

                            .dropdown-item {
                                padding: 12px;
                                font-size: 16px;
                            }

                            #categoryDropdown {
                                padding: 12px 20px;
                                font-size: 16px;
                                border: 1px solid #dee2e6;
                                border-radius: 10;
                            }
                        }
                    </style>

                    <!-- Custom Dropdown JavaScript -->
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const categoryDropdown = document.getElementById('categoryDropdown');

                            // Handle category selection
                            document.querySelectorAll('[data-category-id]').forEach(item => {
                                item.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const categoryId = this.getAttribute('data-category-id');
                                    const categoryName = this.textContent;

                                    // Update dropdown button text
                                    categoryDropdown.textContent = categoryName;

                                    // If "All categories" is selected
                                    if (categoryId === "0") {
                                        document.getElementById('category_id').value = '';
                                        document.getElementById('subcategory_id').value = '';
                                        document.getElementById('child_subcategory_id').value = '';
                                    } else {
                                        // Update category ID and reset subcategories
                                        document.getElementById('category_id').value = categoryId;
                                        document.getElementById('subcategory_id').value = '';
                                        document.getElementById('child_subcategory_id').value = '';
                                    }
                                });
                            });

                            // Handle subcategory selection
                            document.querySelectorAll('[data-subcategory-id]').forEach(item => {
                                item.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const subcategoryId = this.getAttribute('data-subcategory-id');
                                    const subcategoryName = this.textContent;

                                    // Update dropdown button text
                                    categoryDropdown.textContent = subcategoryName;

                                    // Update subcategory ID and reset child subcategories
                                    document.getElementById('subcategory_id').value = subcategoryId;
                                    document.getElementById('child_subcategory_id').value = '';
                                });
                            });

                            // Handle child subcategory selection
                            document.querySelectorAll('[data-child-subcategory-id]').forEach(item => {
                                item.addEventListener('click', function(event) {
                                    event.preventDefault();
                                    const childSubcategoryId = this.getAttribute('data-child-subcategory-id');
                                    const childSubcategoryName = this.textContent;

                                    // Update dropdown button text
                                    categoryDropdown.textContent = childSubcategoryName;

                                    // Update child subcategory ID
                                    document.getElementById('child_subcategory_id').value = childSubcategoryId;
                                });
                            });
                        });
                    </script>
                </div> --}}


                <div class="col-md-2 col-lg-2 col-xl-5">
                    <div class="search-select-input has-icon has-icon-y position-relative search-bar-field">
                        <!-- input -->
                        <input type="text" id="location-input-product" class="form-control search-input filter"
                            placeholder="Postleitzahl oder Stadt" autocomplete="off"
                            value="{{ request('location_name') ? request('location_name') . ' (' . request('location_zipcode') . ')' : '' }}"
                            style="border-width: 1px 1px 1px 1px !important; border-radius: 10px;">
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

                <input type="hidden" name="location_name" id="location_name_product"
                    value="{{ request('location_name') }}">
                <input type="hidden" name="location_zipcode" id="location_zipcode_product"
                    value="{{ request('location_zipcode') }}">


                <style>
                    #location-suggestions-product {
                        max-height: 200px;
                        overflow-y: auto;
                        position: absolute;
                        top: 100%;
                        left: 0;
                        z-index: 1000;
                        border: 1px solid #d3d3d3;
                        /* background: #fff; */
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
                        background-color: #99c8ff;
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
                                    url: `/search-locations?term=${encodeURIComponent(searchTerm)}`,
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
            const $categoryInput = $("#categorySelect");
            const $subCategoryInput = $("#subcategory_id");
            const $childSubCategoryInput = $("#child_subcategory_id");
            const $distanceDropdown = $("#distanceDropdown");
            const $locationNameInput = $("#location_name_product");
            const $locationZipcodeInput = $("#location_zipcode_product");
            const $locationInput = $("#location-input-product");
            const $locationSuggestionsList = $("#location-suggestions-product");
            const $resultsContainer = $("#results-container");
            const $searchInput = $("#product-search-input");
            const $productSuggestionsList = $("#product-suggestions-list");
            const $categoryDropdownBtn = $("#categoryDropdown");
            const $searchForm = $("#search-form");
            const $orderBySelect = $("#order-by");
            const $categoryFilters = $("#category-filters");

            // Function to submit filters via AJAX
            function submitFilters() {
                const formData = $searchForm.serialize();
                const locationName = $locationNameInput.val();
                const locationZipcode = $locationZipcodeInput.val();

                const queryString =
                    `${formData}&location_name=${encodeURIComponent(locationName)}&location_zipcode=${encodeURIComponent(locationZipcode)}`;

                $.ajax({
                    url: `/product/search?${queryString}`,
                    method: "GET",
                    headers: {
                        "X-CSRF-TOKEN": $("meta[name='csrf-token']").attr("content"),
                    },
                    success: function(data) {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else if (data.html) {
                            $resultsContainer.html(data.html);
                        }
                    },
                    error: function(error) {
                        console.error("Error:", error);
                    }
                });
            }

            // Handle category checkbox selection
            $categoryFilters.on("change", ".category-checkbox", function() {
                const isAllCategories = $(this).attr("id") === "all-categories";

                if (isAllCategories) {
                    // Clear all category inputs
                    $(".category-checkbox").not(this).prop("checked", false);
                    $categoryInput.val("");
                    $subCategoryInput.val("");
                    $childSubCategoryInput.val("");
                } else {
                    // Uncheck "All Categories" if another category is selected
                    $("#all-categories").prop("checked", false);

                    // Update category inputs based on selected checkbox
                    $categoryInput.val($(this).val());
                    $subCategoryInput.val(""); // Reset subcategory
                    $childSubCategoryInput.val(""); // Reset child subcategory
                }

                // Submit the form to apply the filter
                $searchForm.submit();
            });

            // Initialize on page load
            const currentCategoryId = "{{ request()->category_id }}";
            const currentSubCategoryId = "{{ request()->subcategory_id }}";
            const currentChildSubCategoryId = "{{ request()->child_subcategory_id }}";

            if (currentCategoryId) {
                $(`#category_${currentCategoryId}`).prop("checked", true);
            } else if (currentSubCategoryId) {
                $subCategoryInput.val(currentSubCategoryId);
            } else if (currentChildSubCategoryId) {
                $childSubCategoryInput.val(currentChildSubCategoryId);
            } else {
                $("#all-categories").prop("checked", true);
            }

            // Handle form submission for other filters
            $searchForm.on("submit", function(e) {
                e.preventDefault(); // Prevent the default form submission
                submitFilters(); // Submit filters via AJAX
            });

            // Handle order by selection change
            $orderBySelect.on("change", function() {
                console.log("Selected Order By:", $(this).val()); // Check the selected value
                $("#order_by").val($(this).val()); // Ensure the hidden input is updated
                $searchForm.submit(); // Trigger form submission
            });


            // Handle order by selection change
            $orderBySelect.on("change", function() {
                $searchForm.submit(); // Trigger form submission when order-by changes
            });


            // Handle form submission for other filters (like search input, location, etc.)
            $searchForm.on('submit', function(e) {
                e.preventDefault(); // Prevent the default form submission
                submitFilters(); // Submit filters via AJAX
            });

            // Function to update dropdown button text
            function updateDropdownButtonText(text) {
                $categoryDropdownBtn.text(text);
            }

            // Prepopulate dropdown values based on query parameters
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

            // Retain selected distance value on page reload
            function retainSelectedDistance() {
                const urlParams = new URLSearchParams(window.location.search);
                const selectedDistance = urlParams.get("distance");

                if (selectedDistance) {
                    $distanceDropdown.val(selectedDistance);
                }
            }

            // Check if a location is selected and enable/disable distance dropdown
            function checkLocationSelected() {
                const locationName = $locationNameInput.val().trim();
                const locationZipcode = $locationZipcodeInput.val().trim();

                $distanceDropdown.prop('disabled', !(locationName && locationZipcode));
            }

            // Handle category selection
            $(`[data-category-id], [data-subcategory-id], [data-child-subcategory-id]`).on("click", function(e) {
                e.preventDefault();

                if ($(this).data("category-id")) {
                    $categoryInput.val($(this).data("category-id"));
                    $subCategoryInput.val("");
                    $childSubCategoryInput.val("");
                } else if ($(this).data("subcategory-id")) {
                    $subCategoryInput.val($(this).data("subcategory-id"));
                    $childSubCategoryInput.val("");
                } else if ($(this).data("child-subcategory-id")) {
                    $childSubCategoryInput.val($(this).data("child-subcategory-id"));
                }

                updateDropdownButtonText($(this).text().trim());
                $searchForm.submit();
            });

            // Handle distance dropdown selection
            $distanceDropdown.on("change", function() {
                if ($(this).val() !== "") {
                    $searchForm.submit();
                }
            });

            // Handle product search input with suggestions
            $searchInput.on("input", function() {
                const searchTerm = $(this).val().trim();

                if (searchTerm.length > 1) {
                    $.ajax({
                        url: `/search-products?term=${encodeURIComponent(searchTerm)}`,
                        method: "GET",
                        success: function(data) {
                            $productSuggestionsList.empty();
                            if (data.length > 0) {
                                data.forEach(productName => {
                                    const listItem = $(
                                        `<li><span>${productName}</span></li>`).on(
                                        "click",
                                        function() {
                                            $searchInput.val(productName);
                                            $productSuggestionsList.hide();
                                            submitFilters();
                                        });
                                    $productSuggestionsList.append(listItem);
                                });
                                $productSuggestionsList.show();
                            } else {
                                $productSuggestionsList.hide();
                            }
                        },
                    });
                } else if (searchTerm.length === 0) {
                    // If the input is cleared, submit the form
                    $productSuggestionsList.hide();
                    submitFilters();
                } else {
                    $productSuggestionsList.hide();
                }
            });


            // Handle location input with suggestions
            $locationInput.on("input", function() {
                const searchTerm = $(this).val().trim();

                if (searchTerm.length > 1) {
                    // AJAX call for location suggestions (existing code)
                    $.ajax({
                        url: `/search-locations?term=${encodeURIComponent(searchTerm)}`,
                        method: "GET",
                        success: function(data) {
                            $locationSuggestionsList.empty();

                            if (data.length > 0) {
                                data.forEach(location => {
                                    const listItem = $(
                                        `<li><span>${location.zipcode}</span> <span>${location.name}</span></li>`
                                    ).on("click", function() {
                                        $locationInput.val(
                                            `${location.name} (${location.zipcode})`
                                        );
                                        $locationNameInput.val(location.name);
                                        $locationZipcodeInput.val(location
                                            .zipcode);
                                        $locationSuggestionsList.hide();
                                        checkLocationSelected();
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
                } else if (searchTerm.length === 0) {
                    // If the location input is cleared, reset filters
                    $locationNameInput.val("");
                    $locationZipcodeInput.val("");
                    $distanceDropdown.val(""); // Reset distance dropdown
                    $distanceDropdown.prop('disabled', true); // Disable distance dropdown
                    submitFilters(); // Submit filters to remove location and distance
                } else {
                    $locationSuggestionsList.hide();
                }
            });


            // Hide suggestions when clicking outside
            $(document).on("click", function(e) {
                if (!$locationInput.is(e.target) && !$locationSuggestionsList.is(e.target)) {
                    $locationSuggestionsList.hide();
                }
            });

            // Initialize on page load
            prepopulateSelection();
            retainSelectedDistance();
            checkLocationSelected();
        });
    </script>


    <div class="py-3 py-xl-5 bg-gradient">
        <div class="container">
            <div class="row">
                <aside class="col-xl-3 filters-col content pe-lg-4 pe-xl-5 shadow-end">
                    <div class="js-sidebar-filters-mobile">
                        <div class="sidebar-filters-body p-3 p-xl-0">
                            <!-- Categories Filter -->
                            <div class="mb-4 border-bottom pb-4">
                                <div class="mb-3">
                                    <h4 class="fs-5 fw-semibold mb-2">Kategorien</h4>
                                    <p class="mb-0 small">Wählen Sie eine Kategorie zum Filtern aus.</p>
                                </div>
                                <div id="category-filters">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input category-checkbox" type="checkbox" value=""
                                            id="all-categories">
                                        <label class="form-check-label" for="all-categories">Alle Kategorien<span
                                                class="count fs-13 ms-1 text-muted">({{ $totalProductsCount }})</span></label>
                                    </div>
                                    @foreach ($categories as $category)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input category-checkbox" type="checkbox"
                                                value="{{ $category->id }}" id="category_{{ $category->id }}"
                                                @if (request()->category_id == $category->id) checked @endif>
                                            <label class="form-check-label" for="category_{{ $category->id }}">
                                                {{ $category->category_name }}
                                                <span class="count fs-13 ms-1 text-muted">({{ $category->products_count }})</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Order By Filter -->
                            <div class="mb-4 border-bottom pb-4">
                                <div class="mb-3">
                                    <h4 class="fs-5 fw-semibold mb-1">Sortieren nach</h4>
                                    <p class="mb-0 small">Sortieren Sie Produkte nach Ihren Vorlieben.</p>
                                </div>
                                <select class="form-select" id="order-by">
                                    <option value="" disabled selected>Sortierung auswählen</option>
                                    <option value="1" @if (request()->order_by == '1') selected @endif>Neueste
                                    </option>
                                    <option value="5" @if (request()->order_by == '5') selected @endif>A-Z</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Hidden Search Form -->
                <form id="search-form" method="GET" action="{{ route('product.search') }}" style="display: none;">
                    <!-- Hidden Fields for Filters -->
                    <input type="hidden" name="category_id" id="category_id" value="{{ request()->category_id }}">
                    <!-- Add any other hidden fields here for additional filters like location, search term, etc. -->
                </form>

                <div class="col-xl-9 ps-lg-4 ps-xl-5 sidebar">
                    <!-- Start toolbox -->
                    <div class="d-flex flex-wrap align-items-center mb-3 gap-2">
                        <div class="col fs-18 text-nowrap">
                            Alle <span class="fw-bold text-dark">{{ $products->total() }}</span> Einträge gefunden
                        </div>
                    </div>
                    <!-- End toolbox -->

                    <!-- Start card list -->
                    @forelse($products as $product)
                        <div class="card border-0 shadow-sm overflow-hidden rounded-4 mb-4 card-hover card-hover-bg">
                            <a href="{{ route('front.product.details', encrypt($product->id)) }}"
                                class="stretched-link"></a>
                            <div class="card-body p-0">
                                <div class="g-0 row">
                                    <!-- Product Image -->
                                    <div class="col-lg-5 col-md-5 col-xl-4 position-relative">
                                        <div
                                            class="card-image-hover dark-overlay overflow-hidden position-relative fixed-image-container">
                                            <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                                alt="{{ $product->product_name }}" class="fixed-image">
                                        </div>
                                    </div>
                                    <style>
                                        /* Container to enforce consistent size */
                                        .fixed-image-container {
                                            width: 100%;
                                            /* Ensures container adapts to the column */
                                            height: 250px;
                                            /* Fix the height */
                                            position: relative;
                                            overflow: hidden;
                                            /* Prevents images from overflowing */
                                        }

                                        /* Image to scale proportionally and crop as needed */
                                        .fixed-image {
                                            width: 100%;
                                            /* Make the image responsive */
                                            height: 100%;
                                            /* Match the container's height */
                                            object-fit: cover;
                                            /* Ensures the image fills the container without distortion */
                                            display: block;
                                            /* Ensures no extra spaces */
                                        }
                                    </style>

                                    <!-- Product Details -->
                                    <div class="col-lg-7 col-md-7 col-xl-8 p-3 p-lg-4 p-md-3 p-sm-4">
                                        <div class="d-flex flex-column h-100">
                                            <!-- Bookmark Icon -->
                                            <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                                @if (Auth::check())
                                                    @php
                                                        $countWishlist = \App\Models\Wishlist::where([
                                                            'user_id' => auth()->user()->id,
                                                            'w_product_id' => $product->id,
                                                        ])->count();
                                                    @endphp
                                                    <!-- Dynamic Wishlist Button -->
                                                    <a href="javascript:void(0)"
                                                        class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle updateWishlist"
                                                        data-pro_id="{{ $product->id }}" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-title="Lesezeichen">
                                                        <!-- Check if product is in wishlist and set correct icon class -->
                                                        <i
                                                            class="fa-heart @if ($countWishlist > 0) fa-solid @else fa-regular @endif"></i>
                                                    </a>
                                                @else
                                                    <!-- If the user is not logged in, show empty heart and redirect to login -->
                                                    <a href="javascript:void(0)"
                                                        class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle userLogin"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        data-bs-title="Anmelden, um ein Lesezeichen zu setzen">
                                                        <i class="fa-regular fa-heart me-1"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            <!-- Ratings and Location -->
                                            <div
                                                class="align-items-center d-flex flex-wrap gap-1 text-primary card-start mb-2">
                                                <i class="fa-solid fa-location-dot"></i>
                                                <span class="fw-medium text-primary">
                                                    {{ $product->pro_location_name }} ({{ $product->pro_zipcode }})
                                                    @if ($product->pro_lat && $product->pro_lon && isset($request) && $request->filled('distance'))
                                                        ({{ number_format($product->distance, 2) }} km)
                                                    @endif
                                                </span>
                                            </div>

                                            <!-- Product Name -->
                                            <h4 class="fs-18 fw-semibold mb-0">
                                                {{ $product->product_name }}
                                                @if ($product->product_status === 'Active')
                                                    <i class="bi bi-patch-check-fill text-success"></i>
                                                @endif
                                            </h4>

                                            <!-- Product Description -->
                                            <p class="mt-3 fs-15">
                                                {!! \Illuminate\Support\Str::limit(strip_tags($product->product_description), 250) !!}
                                            </p>

                                            <!-- Price -->
                                            <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                                @if (!empty($product->product_regular_price))
                                                    @if ($product->product_discount_price)
                                                        <span class="text-success fw-semibold">
                                                            €{{ number_format($product->product_discount_price, 2, ',', '.') }}
                                                        </span>
                                                        <del class="text-muted">
                                                            €{{ number_format($product->product_regular_price, 2, ',', '.') }}
                                                        </del>
                                                    @else
                                                        <span class="text-primary fw-semibold">
                                                            €{{ number_format($product->product_regular_price, 2, ',', '.') }}
                                                        </span>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center">Keine Produkte gefunden, die Ihren Suchkriterien entsprechen.</p>
                    @endforelse
                    <!-- End card list -->

                    <!-- Start Pagination -->
                    <nav class="justify-content-center mt-5 pagination align-items-center">
                        {{ $products->links('vendor.pagination.custom') }}
                    </nav>
                    <!-- End Pagination -->
                </div>

            </div>
        </div>
    </div>
@endsection
