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
                            <option value="1" {{ request('distance', old('distance')) == '1' ? 'selected' : '' }}>+1 km</option>
                            <option value="5" {{ request('distance', old('distance')) == '5' ? 'selected' : '' }}>+5 km</option>
                            <option value="10" {{ request('distance', old('distance')) == '10' ? 'selected' : '' }}>+10 km</option>
                            <option value="20" {{ request('distance', old('distance')) == '20' ? 'selected' : '' }}>+20 km</option>
                            <option value="50" {{ request('distance', old('distance')) == '50' ? 'selected' : '' }}>+50 km</option>
                            <option value="100" {{ request('distance', old('distance')) == '100' ? 'selected' : '' }}>+100 km</option>
                            <option value="200" {{ request('distance', old('distance')) == '200' ? 'selected' : '' }}>+200 km</option>
                        </select>

                        <script>
                           document.addEventListener("DOMContentLoaded", function () {
                            const distanceDropdown = document.getElementById("distanceDropdown");
                            const searchForm = document.getElementById("searchForm");

                            // Save distance value on change (just for the current session)
                            distanceDropdown.addEventListener("change", function () {
                                const selectedValue = distanceDropdown.value;
                                if (selectedValue) {
                                    distanceDropdown.setAttribute("data-selected", selectedValue); // Save selected value in attribute
                                } else {
                                    distanceDropdown.removeAttribute("data-selected"); // Remove attribute if no selection
                                }
                            });

                            // Remove `distance` from the URL if not explicitly selected before form submission
                            searchForm.addEventListener("submit", function (event) {
                                const distanceValue = distanceDropdown.value;
                                if (!distanceValue) {
                                    distanceDropdown.removeAttribute("name"); // Temporarily remove the name attribute if not selected
                                } else {
                                    distanceDropdown.setAttribute("name", "distance"); // Ensure name is set if a value is selected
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
                        const productSearchInput = document.getElementById('product-search-input');
                        const productSuggestionsList = document.getElementById('product-suggestions-list');

                        // Fetch suggestions based on user input
                        productSearchInput.addEventListener('input', function() {
                            const searchTerm = this.value.trim();

                            if (searchTerm.length > 1) {
                                fetch(`/search-products?term=${encodeURIComponent(searchTerm)}`)
                                    .then(response => response.json())
                                    .then(data => {
                                        productSuggestionsList.innerHTML = '';
                                        if (data.length > 0) {
                                            data.forEach(productName => {
                                                const listItem = document.createElement('li');
                                                listItem.textContent = productName;
                                                listItem.addEventListener('click', function() {
                                                    productSearchInput.value = productName; // Update the input
                                                    productSuggestionsList.style.display =
                                                    'none'; // Hide suggestions
                                                });
                                                productSuggestionsList.appendChild(listItem);
                                            });
                                            productSuggestionsList.style.display = 'block'; // Show suggestions
                                        } else {
                                            productSuggestionsList.style.display = 'none'; // Hide if no suggestions
                                        }
                                    });
                            } else {
                                productSuggestionsList.style.display = 'none'; // Hide suggestions if input is empty
                            }
                        });

                        // Hide suggestions when clicking outside
                        document.addEventListener('click', function(e) {
                            if (!productSearchInput.contains(e.target) && !productSuggestionsList.contains(e.target)) {
                                productSuggestionsList.style.display = 'none';
                            }
                        });
                    </script>
                </div>
                <div class="col-md-2 col-lg-2 col-xl-2 d-none d-lg-block">
                    <!-- Categories Dropdown -->
                    <div class="dropdown align-items-center d-flex search-field w-100">
                        <button class="btn btn-light dropdown-toggle w-100" type="button" id="categoryDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            All Categories
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                            @foreach ($categories as $category)
                                <li class="dropdown-item dropdown">
                                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                                        data-category-id="{{ $category->id }}">{{ $category->category_name }}</a>
                                    @if ($category->parentSubcategories->count())
                                        <ul class="dropdown-menu">
                                            @foreach ($category->parentSubcategories as $subCategory)
                                                <li class="dropdown-item dropdown">
                                                    <a class="dropdown-toggle" href="#" role="button"
                                                        data-subcategory-id="{{ $subCategory->id }}">{{ $subCategory->sub_cat_name }}</a>
                                                    @if ($subCategory->childSubcategories->count())
                                                        <ul class="dropdown-menu">
                                                            @foreach ($subCategory->childSubcategories as $childSubCategory)
                                                                <li>
                                                                    <a class="dropdown-item" href="#"
                                                                        data-child-subcategory-id="{{ $childSubCategory->id }}">{{ $childSubCategory->child_sub_cat_name }}</a>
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
                    <!-- category bar style css & js -->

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

                        /* Dropdown Menu Styling */
                        .dropdown-menu {
                            border: none;
                            /* Remove the background and border */
                            box-shadow: none;
                            /* Remove the shadow */
                            padding: 0;
                            /* Remove extra padding */
                            min-width: 250px;
                        }

                        /* Individual Dropdown Items */
                        .dropdown-item {
                            display: flex;
                            justify-content: space-between;
                            /* Align the arrow to the right */
                            align-items: center;
                            padding: 10px 15px;
                            font-size: 14px;

                        }

                        .dropdown-item:last-child {
                            border-bottom: none;
                            /* Remove the last item's border */
                        }

                        /* Submenu Styling */
                        .dropdown-item.dropdown:hover>.dropdown-menu {
                            display: block;
                            position: absolute;
                            top: 0;
                            left: 100%;
                            /* Position submenus to the right */
                            margin-top: -10px;
                        }

                        .dropdown-item.dropdown>.dropdown-toggle::after {
                            float: right;
                            /* Aligns the arrow to the right */
                        }

                        .dropdown-item.dropdown:hover>.dropdown-toggle::after {
                            transform: rotate(90deg);
                            /* Optional: Rotates the arrow for a hover effect */
                        }


                        #categoryDropdown {
                            /* border-bottom: 1px solid #dee2e6; */
                            /* Light gray underline */
                            border-radius: 0;
                            /* Ensure no rounding at the bottom */
                        }

                        /* Responsive adjustments */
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
                                justify-content: space-between;
                                padding: 12px;
                                font-size: 16px;
                            }

                            #categoryDropdown {
                                padding: 12px 20px;
                                font-size: 16px;
                            }
                        }
                    </style>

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

                                    // Update hidden input value
                                    document.getElementById('category_id').value = categoryId;

                                    // Reset subcategory and child subcategory
                                    document.getElementById('subcategory_id').value = '';
                                    document.getElementById('child_subcategory_id').value = '';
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

                                    // Update hidden input value
                                    document.getElementById('subcategory_id').value = subcategoryId;

                                    // Reset child subcategory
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

                                    // Update hidden input value
                                    document.getElementById('child_subcategory_id').value = childSubcategoryId;
                                });
                            });
                        });
                    </script>
                </div>
                <div class="col-md-2 col-lg-2 col-xl-5 d-none d-lg-block">
                    <div class="search-select-input has-icon has-icon-y position-relative">
                        <!-- input -->
                        <input type="text" id="location-input-product" class="form-control search-input filter"
                            placeholder="Zip code or city" autocomplete="off">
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
                <input type="hidden" name="location_name" id="location_name_product">
                <input type="hidden" name="location_zipcode" id="location_zipcode_product">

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
                    document.getElementById('location-input-product').addEventListener('input', function() {
                        const searchTerm = this.value.trim();

                        if (searchTerm.length > 1) {
                            fetch(`/search-locations?term=${encodeURIComponent(searchTerm)}`)
                                .then(response => response.json())
                                .then(data => {
                                    const suggestionsList = document.getElementById('location-suggestions-product');
                                    suggestionsList.innerHTML = '';

                                    if (data.length > 0) {
                                        data.forEach(location => {
                                            const listItem = document.createElement('li');
                                            listItem.innerHTML =
                                                `<span>${location.zipcode}</span> <span>${location.name}</span>`;
                                            listItem.addEventListener('click', function() {
                                                // Update input field
                                                document.getElementById('location-input-product').value =
                                                    `${location.name} (${location.zipcode})`;

                                                // Update hidden fields
                                                document.getElementById('location_name_product').value =
                                                    location.name;
                                                document.getElementById('location_zipcode_product').value =
                                                    location.zipcode;

                                                // Hide suggestions
                                                suggestionsList.style.display = 'none';
                                            });
                                            suggestionsList.appendChild(listItem);
                                        });
                                        suggestionsList.style.display = 'block';
                                    } else {
                                        suggestionsList.style.display = 'none';
                                    }
                                });
                        } else {
                            document.getElementById('location-suggestions-product').style.display = 'none';
                        }
                    });

                    // Hide suggestions when clicking outside
                    document.addEventListener('click', function(e) {
                        const suggestionsList = document.getElementById('location-suggestions-product');
                        if (!document.getElementById('location-input-product').contains(e.target)) {
                            suggestionsList.style.display = 'none';
                        }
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
        $(document).ready(function () {
        const $categoryInput = $("#category_id");
        const $subCategoryInput = $("#subcategory_id");
        const $childSubCategoryInput = $("#child_subcategory_id");
        const $distanceDropdown = $("#distanceDropdown");
        const $locationNameInput = $("#location_name");
        const $locationZipcodeInput = $("#location_zipcode");
        const $resultsContainer = $("#results-container");
        const $searchInput = $("#product-search-input");
        const $suggestionsList = $("#product-suggestions-list");

        // Function to handle AJAX submission
        function submitFilters() {
        const formData = $("#search-form").serializeArray();

        // Remove 'distance' field if it is the default value (1 km)
        const defaultDistance = "1"; // Define the default value for distance
        const distanceFieldIndex = formData.findIndex(
            (item) => item.name === "distance" && item.value === defaultDistance
        );

        if (distanceFieldIndex !== -1) {
            formData.splice(distanceFieldIndex, 1); // Remove the default distance field
        }

        const queryString = $.param(formData); // Convert filtered data back to a query string

        $.ajax({
            url: "/product/search",
            method: "GET",
            data: queryString,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (data) {
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
                if (data.html) {
                    $("#results-container").html(data.html);
                }
            },
            error: function (error) {
                console.error("Error:", error);
            },
        });
    }


        // Handle category selection
        $("[data-category-id]").click(function (e) {
            e.preventDefault();
            $categoryInput.val($(this).data("category-id"));
            $subCategoryInput.val("");
            $childSubCategoryInput.val("");
            submitFilters();
        });

        // Handle subcategory selection
        $("[data-subcategory-id]").click(function (e) {
            e.preventDefault();
            $subCategoryInput.val($(this).data("subcategory-id"));
            $childSubCategoryInput.val("");
            submitFilters();
        });

        // Handle child subcategory selection
        $("[data-child-subcategory-id]").click(function (e) {
            e.preventDefault();
            $childSubCategoryInput.val($(this).data("child-subcategory-id"));
            submitFilters();
        });

        // Handle distance selection
        $("[data-distance-value]").click(function (e) {
            e.preventDefault();
            const value = $(this).data("distance-value");
            $distanceDropdown.val(value).trigger("change");
        });

        // Trigger submitFilters on distance dropdown change
        $distanceDropdown.change(function () {
            submitFilters();
        });

        // Handle search input with suggestions
        $searchInput.on("input", function () {
            const searchTerm = $(this).val().trim();
            if (searchTerm.length > 1) {
                $.ajax({
                    url: `/search-products?term=${encodeURIComponent(searchTerm)}`,
                    method: "GET",
                    success: function (data) {
                        $suggestionsList.empty();
                        if (data.length > 0) {
                            data.forEach((productName) => {
                                $("<li>")
                                    .append($("<span>").text(productName))
                                    .click(function () {
                                        $searchInput.val(productName);
                                        $suggestionsList.hide();
                                        submitFilters();
                                    })
                                    .appendTo($suggestionsList);
                            });
                            $suggestionsList.show();
                        } else {
                            $suggestionsList.hide();
                        }
                    },
                });
            } else {
                $suggestionsList.hide();
            }
        });

        // Hide suggestions on clicking outside
        $(document).click(function (e) {
            if (!$searchInput.is(e.target) && !$suggestionsList.is(e.target)) {
                $suggestionsList.hide();
            }
        });

        // Handle location input with suggestions
        $("#location-input").on("input", function () {
            const searchTerm = $(this).val().trim();
            if (searchTerm.length > 1) {
                $.ajax({
                    url: `/search-locations?term=${encodeURIComponent(searchTerm)}`,
                    method: "GET",
                    success: function (data) {
                        $suggestionsList.empty();
                        if (data.length > 0) {
                            data.forEach((location) => {
                                $("<li>")
                                    .append($("<span>").text(location.zipcode))
                                    .append($("<span>").text(location.name))
                                    .click(function () {
                                        $("#location-input").val(
                                            `${location.name} (${location.zipcode})`
                                        );
                                        $locationNameInput.val(location.name);
                                        $locationZipcodeInput.val(location.zipcode);
                                        $suggestionsList.hide();
                                        submitFilters();
                                    })
                                    .appendTo($suggestionsList);
                            });
                            $suggestionsList.show();
                        } else {
                            $suggestionsList.hide();
                        }
                    },
                });
            } else {
                $suggestionsList.hide();
            }
        });

        // Hide location suggestions on clicking outside
        $(document).click(function (e) {
            if (
                !$("#location-input").is(e.target) &&
                !$suggestionsList.is(e.target)
            ) {
                $suggestionsList.hide();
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
                        <!-- start button group -->
                        <div class="border-0 card d-inline-flex flex-row flex-wrap gap-1 p-1 rounded-3 shadow-sm">
                            <a href="listings-map-grid-1.html" class="btn btn-light btn-sm px-2 py-1"><i
                                    class="fa-solid fa-border-all"></i></a>
                            <a href="listings-map.html" class="btn btn-light btn-sm px-2 py-1"><i
                                    class="fa-solid fa-list"></i></a>
                        </div>
                        <!-- end /. button group -->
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
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured</div>
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            $100 off $399: eblwc</div>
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
                                            <span class="fw-medium text-primary"><span
                                                    class="fs-6 fw-semibold me-1">(4.5)</span>2,391 reviews</span>
                                            <!-- end /. rating counter text -->
                                        </div>
                                        <!-- start card title -->
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            Green Mart Apartment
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
                                        <p class="mt-3 fs-15">It is a long established fact that a reader will be
                                            distracted by the readable content of a page when looking at its layout. </p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>(123) 456-7890</span>
                                            </a>
                                            <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="#9b9b9b" class="bi bi-compass" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 16.016a7.5 7.5 0 0 0 1.962-14.74A1 1 0 0 0 9 0H7a1 1 0 0 0-.962 1.276A7.5 7.5 0 0 0 8 16.016zm6.5-7.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                                                    <path d="m6.94 7.44 4.95-2.83-2.83 4.95-4.949 2.83 2.828-4.95z" />
                                                </svg>
                                                <span>Directions</span>
                                            </a>
                                        </div>
                                        <!-- end contact content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end /. card list -->
                    <!-- start card list -->
                    <div class="card border-0 shadow-sm overflow-hidden rounded-4 mb-4 card-hover card-hover-bg">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 row">
                                <div class="col-lg-5 col-md-5 col-xl-4 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/02.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured</div>
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            $100 off $399: eblwc</div>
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
                                            <span class="fw-medium text-primary"><span
                                                    class="fs-6 fw-semibold me-1">(4.5)</span>2,391 reviews</span>
                                            <!-- end /. rating counter text -->
                                        </div>
                                        <!-- start card title -->
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            Green Mart Apartment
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
                                        <p class="mt-3 fs-15">There are many variations of passages of Lorem Ipsum
                                            available, but the majority have suffered alteration in some form, by injected
                                            humour</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>(123) 456-7890</span>
                                            </a>
                                            <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="#9b9b9b" class="bi bi-compass" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 16.016a7.5 7.5 0 0 0 1.962-14.74A1 1 0 0 0 9 0H7a1 1 0 0 0-.962 1.276A7.5 7.5 0 0 0 8 16.016zm6.5-7.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                                                    <path d="m6.94 7.44 4.95-2.83-2.83 4.95-4.949 2.83 2.828-4.95z" />
                                                </svg>
                                                <span>Directions</span>
                                            </a>
                                        </div>
                                        <!-- end contact content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end /. card list -->
                    <!-- start card list -->
                    <div class="card border-0 shadow-sm overflow-hidden rounded-4 mb-4 card-hover card-hover-bg">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 row">
                                <div class="col-lg-5 col-md-5 col-xl-4 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/03.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured</div>
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            $100 off $399: eblwc</div>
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
                                            <span class="fw-medium text-primary"><span
                                                    class="fs-6 fw-semibold me-1">(4.5)</span>2,391 reviews</span>
                                            <!-- end /. rating counter text -->
                                        </div>
                                        <!-- start card title -->
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            The Barber's Lounge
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
                                        <p class="mt-3 fs-15">All the Lorem Ipsum generators on the Internet tend to repeat
                                            predefined chunks as necessary, making this the first true generator on the
                                            Internet.</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>(123) 456-7890</span>
                                            </a>
                                            <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="#9b9b9b" class="bi bi-compass" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 16.016a7.5 7.5 0 0 0 1.962-14.74A1 1 0 0 0 9 0H7a1 1 0 0 0-.962 1.276A7.5 7.5 0 0 0 8 16.016zm6.5-7.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                                                    <path d="m6.94 7.44 4.95-2.83-2.83 4.95-4.949 2.83 2.828-4.95z" />
                                                </svg>
                                                <span>Directions</span>
                                            </a>
                                        </div>
                                        <!-- end contact content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end /. card list -->
                    <!-- start card list -->
                    <div class="card border-0 shadow-sm overflow-hidden rounded-4 mb-4 card-hover card-hover-bg">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 row">
                                <div class="col-lg-5 col-md-5 col-xl-4 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/04.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured</div>
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            $100 off $399: eblwc</div>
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
                                            <span class="fw-medium text-primary"><span
                                                    class="fs-6 fw-semibold me-1">(4.5)</span>2,391 reviews</span>
                                            <!-- end /. rating counter text -->
                                        </div>
                                        <!-- start card title -->
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            Gaming Expo Spectacle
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
                                        <p class="mt-3 fs-15">It was popularised in the 1960s with the release of Letraset
                                            sheets containing Lorem Ipsum passages.</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>(123) 456-7890</span>
                                            </a>
                                            <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="#9b9b9b" class="bi bi-compass" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 16.016a7.5 7.5 0 0 0 1.962-14.74A1 1 0 0 0 9 0H7a1 1 0 0 0-.962 1.276A7.5 7.5 0 0 0 8 16.016zm6.5-7.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                                                    <path d="m6.94 7.44 4.95-2.83-2.83 4.95-4.949 2.83 2.828-4.95z" />
                                                </svg>
                                                <span>Directions</span>
                                            </a>
                                        </div>
                                        <!-- end contact content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end /. card list -->
                    <!-- start card list -->
                    <div class="card border-0 shadow-sm overflow-hidden rounded-4 mb-4 card-hover card-hover-bg">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 row">
                                <div class="col-lg-5 col-md-5 col-xl-4 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/05.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured</div>
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            $100 off $399: eblwc</div>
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
                                            <span class="fw-medium text-primary"><span
                                                    class="fs-6 fw-semibold me-1">(4.5)</span>2,391 reviews</span>
                                            <!-- end /. rating counter text -->
                                        </div>
                                        <!-- start card title -->
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            Burnowl Tours & Travels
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
                                        <p class="mt-3 fs-15">All the Lorem Ipsum generators on the Internet tend to repeat
                                            predefined chunks as necessary, making this the first true generator on the
                                            Internet.</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>(123) 456-7890</span>
                                            </a>
                                            <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="#9b9b9b" class="bi bi-compass" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 16.016a7.5 7.5 0 0 0 1.962-14.74A1 1 0 0 0 9 0H7a1 1 0 0 0-.962 1.276A7.5 7.5 0 0 0 8 16.016zm6.5-7.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                                                    <path d="m6.94 7.44 4.95-2.83-2.83 4.95-4.949 2.83 2.828-4.95z" />
                                                </svg>
                                                <span>Directions</span>
                                            </a>
                                        </div>
                                        <!-- end contact content -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end /. card list -->
                    <!-- start card list -->
                    <div class="card border-0 shadow-sm overflow-hidden rounded-4 mb-4 card-hover card-hover-bg">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 row">
                                <div class="col-lg-5 col-md-5 col-xl-4 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/06.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured</div>
                                        <div
                                            class="bg-blur card-badge d-inline-block position-absolute start-0 text-white z-2">
                                            $100 off $399: eblwc</div>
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
                                            <span class="fw-medium text-primary"><span
                                                    class="fs-6 fw-semibold me-1">(4.5)</span>2,391 reviews</span>
                                            <!-- end /. rating counter text -->
                                        </div>
                                        <!-- start card title -->
                                        <h4 class="fs-18 fw-semibold mb-0">
                                            Exclusive Education Aid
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
                                        <p class="mt-3">The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..",
                                            comes from a line in section 1.10.32.</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>(123) 456-7890</span>
                                            </a>
                                            <a href="#" class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="#9b9b9b" class="bi bi-compass" viewBox="0 0 16 16">
                                                    <path
                                                        d="M8 16.016a7.5 7.5 0 0 0 1.962-14.74A1 1 0 0 0 9 0H7a1 1 0 0 0-.962 1.276A7.5 7.5 0 0 0 8 16.016zm6.5-7.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                                                    <path d="m6.94 7.44 4.95-2.83-2.83 4.95-4.949 2.83 2.828-4.95z" />
                                                </svg>
                                                <span>Directions</span>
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
