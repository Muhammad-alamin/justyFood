@extends('front.layouts.master')
@section('content')
    <!-- start hero header (waves) -->
    <div class="hero-header-waves mx-3 overflow-hidden dark-overlay position-relative rounded-4">
        <!-- start background header carousel -->
        <div class="header-carousel owl-carousel owl-theme position-absolute top-0 start-0 end-0 h-100">
            <img class="h-100 object-fit-cover" src="assets/images/header/lg-05.jpg" alt="Image">
            <img class="h-100 object-fit-cover" src="assets/images/header/lg-06.jpg" alt="Image">
            <img class="h-100 object-fit-cover" src="assets/images/header/lg-07.jpg" alt="Image">
        </div>
        <!-- end /. background header carousel -->
        <div class="inner-header position-relative z-2">
            <div class="container">
                <h1 class="display-1 fw-bold hero-header_title text-capitalize text-white text-center mb-5">Spot Flavors
                    <span class="font-caveat text-span">Near</span> You.
                </h1>
                <div class="lead mb-4 mb-sm-5 text-center text-white">You'll get comprehensive results based on the provided
                    location.</div>
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!-- start search content -->
                        <form action="{{ route('product.search') }}" method="get" id="search-form">
                            @csrf
                            <div class="border-0 card d-flex flex-md-row position-relative search-wrapper">
                                <!-- Search Input -->
                                <div class="align-items-center d-flex search-field w-100 position-relative">
                                    <div class="svg-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                            <path
                                                d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="search-input" class="form-control search-input filter"
                                        placeholder="What are you looking for?" name="search_input" autocomplete="off">
                                    <ul id="suggestions-list" class="dropdown-menu w-100"></ul>
                                </div>

                                <!-- search bar style css & js -->
                                <style>
                                    :root {
                                        --dropdown-bg: #fff; /* Light mode background */
                                        --dropdown-text: #000; /* Light mode text */
                                    }

                                    [data-theme="dark"] {
                                        --dropdown-bg: rgba(0, 0, 0, 0.8); /* Dark mode background (transparent) */
                                        --dropdown-text: #fff; /* Dark mode text */
                                    }

                                    #suggestions-list {
                                        max-height: 200px;
                                        overflow-y: auto;
                                        position: absolute;
                                        top: 100%;
                                        left: 0;
                                        z-index: 1000;
                                        background: var(--dropdown-bg); /* Dynamic background */
                                        color: var(--dropdown-text); /* Dynamic text color */
                                        list-style: none;
                                        padding: 0;
                                        margin: 0;
                                        display: none;
                                        border: 1px solid #d3d3d3;
                                    }

                                    #suggestions-list li {
                                        padding: 10px;
                                        cursor: pointer;
                                    }

                                    #suggestions-list li:hover {
                                        background-color: rgba(255, 255, 255, 0.2); /* Slight hover effect */
                                    }

                                </style>

                                <script>
                                    let selectedProduct = null;  // To track the selected product name
                                    const searchInput = document.getElementById('search-input');
                                    const suggestionsList = document.getElementById('suggestions-list');

                                    // Handle input change for search (No automatic search)
                                    searchInput.addEventListener('input', function () {
                                        const searchTerm = this.value.trim();

                                        // Only show suggestions when user types, but do not trigger search
                                        if (searchTerm.length > 1) {
                                            fetch(`/search-products?term=${encodeURIComponent(searchTerm)}`)
                                                .then(response => response.json())
                                                .then(data => {
                                                    suggestionsList.innerHTML = '';
                                                    if (data.length > 0) {
                                                        data.forEach(productName => {
                                                            const listItem = document.createElement('li');
                                                            listItem.textContent = productName;
                                                            listItem.addEventListener('click', function () {
                                                                selectedProduct = productName;  // Track the selected product
                                                                searchInput.value = productName;  // Update the input with the selected product name
                                                                suggestionsList.style.display = 'none';  // Hide the suggestions list
                                                                triggerSearch(selectedProduct);  // Trigger search based on the selected product
                                                            });
                                                            suggestionsList.appendChild(listItem);
                                                        });
                                                        suggestionsList.style.display = 'block';  // Show suggestions list
                                                    } else {
                                                        suggestionsList.style.display = 'none';  // Hide if no suggestions
                                                    }
                                                });
                                        } else {
                                            suggestionsList.style.display = 'none';  // Hide suggestions if input is empty
                                        }
                                    });

                                    // Trigger the search based on the selected product
                                    function triggerSearch(searchTerm) {
                                        if (searchTerm) {
                                            fetch(`/search-products?term=${encodeURIComponent(searchTerm)}`)
                                                .then(response => response.json())
                                                .then(data => {
                                                    console.log('Search results:', data);
                                                    // Handle the search results here
                                                });
                                        }
                                    }

                                    // Hide suggestions when clicking outside the input field
                                    document.addEventListener('click', function (e) {
                                        if (!searchInput.contains(e.target) && !suggestionsList.contains(e.target)) {
                                            suggestionsList.style.display = 'none';
                                        }
                                    });
                                </script>


                                <div class="vertical-divider"></div>

                                <!-- Categories Dropdown -->
                                <div class="dropdown align-items-center d-flex search-field w-100">
                                    <button class="btn btn-light dropdown-toggle w-100" type="button" id="categoryDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        All Categories
                                    </button>
                                    <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                                        @foreach ($categories as $category)
                                            <li class="dropdown-item dropdown">
                                                <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" data-category-id="{{ $category->id }}">{{ $category->category_name }}</a>
                                                @if ($category->parentSubcategories->count())
                                                    <ul class="dropdown-menu">
                                                        @foreach ($category->parentSubcategories as $subCategory)
                                                            <li class="dropdown-item dropdown">
                                                                <a class="dropdown-toggle" href="#" role="button" data-subcategory-id="{{ $subCategory->id }}">{{ $subCategory->sub_cat_name }}</a>
                                                                @if ($subCategory->childSubcategories->count())
                                                                    <ul class="dropdown-menu">
                                                                        @foreach ($subCategory->childSubcategories as $childSubCategory)
                                                                            <li>
                                                                                <a class="dropdown-item" href="#" data-child-subcategory-id="{{ $childSubCategory->id }}">{{ $childSubCategory->child_sub_cat_name }}</a>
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
                                        border-bottom: 1px solid #dee2e6;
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
                                    document.addEventListener('DOMContentLoaded', function () {
                                    const categoryDropdown = document.getElementById('categoryDropdown');

                                    // Handle category selection
                                    document.querySelectorAll('[data-category-id]').forEach(item => {
                                        item.addEventListener('click', function (event) {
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
                                        item.addEventListener('click', function (event) {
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
                                        item.addEventListener('click', function (event) {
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

                                <div class="vertical-divider"></div>

                                <div class="align-items-center d-flex search-field w-100 position-relative">
                                    <div class="svg-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-geo-alt"
                                            viewBox="0 0 16 16">
                                            <path
                                                d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z" />
                                            <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="location-input" class="form-control search-input filter" placeholder="Zip code or city"
                                        autocomplete="off">
                                    <ul id="location-suggestions" class="dropdown-menu w-100"></ul>
                                </div>

                                <!-- Hidden Inputs for Form Submission -->
                                <input type="hidden" name="location_name" id="location_name">
                                <input type="hidden" name="location_zipcode" id="location_zipcode">

                                <!-- zip code bar style css & js -->

                                <style>
                                    #location-suggestions {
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

                                    #location-suggestions li {
                                        padding: 10px;
                                        cursor: pointer;
                                        display: flex;
                                        justify-content: space-between;
                                        /* Align zip and city in one row */
                                        font-size: 12px;
                                        /* Smaller font size for better fit */
                                        white-space: normal;
                                        /* Allow text to wrap */
                                        word-wrap: break-word;
                                        /* Break words if too long */
                                        overflow: hidden;
                                        /* Prevent overflow */
                                        text-overflow: ellipsis;
                                        /* Add ellipsis if the text is too long */
                                    }

                                    #location-suggestions li:hover {
                                        background-color: #f0f0f0;
                                    }

                                    #location-suggestions li span {
                                        display: block;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                        /* Adds ellipsis for extremely long text */
                                        white-space: nowrap;
                                        /* Ensure the text doesn't break into multiple lines */
                                    }
                                </style>

                                <script>
                                    document.getElementById('location-input').addEventListener('input', function () {
                                    const searchTerm = this.value.trim();

                                    if (searchTerm.length > 1) {
                                        fetch(`/search-locations?term=${encodeURIComponent(searchTerm)}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                const suggestionsList = document.getElementById('location-suggestions');
                                                suggestionsList.innerHTML = '';

                                                if (data.length > 0) {
                                                    data.forEach(location => {
                                                        const listItem = document.createElement('li');
                                                        listItem.innerHTML = `<span>${location.zipcode}</span> <span>${location.name}</span>`;
                                                        listItem.addEventListener('click', function () {
                                                            // Update input field
                                                            document.getElementById('location-input').value = `${location.name} (${location.zipcode})`;

                                                            // Update hidden fields
                                                            document.getElementById('location_name').value = location.name;
                                                            document.getElementById('location_zipcode').value = location.zipcode;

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
                                        document.getElementById('location-suggestions').style.display = 'none';
                                    }
                                });

                                // Hide suggestions when clicking outside
                                document.addEventListener('click', function (e) {
                                    const suggestionsList = document.getElementById('location-suggestions');
                                    if (!document.getElementById('location-input').contains(e.target)) {
                                        suggestionsList.style.display = 'none';
                                    }
                                });

                                </script>

                                <div class="vertical-divider"></div>

                                <div class="align-items-center d-flex search-field w-100">
                                    <div class="custom-dropdown">
                                        <button class="btn btn-light dropdown-toggle" type="button" id="distanceDropdown"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            + 200 km
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="distanceDropdown">
                                            <li class="dropdown-item" data-value="50">+ 5 km</li>
                                            <li class="dropdown-item" data-value="10">+ 10 km</li>
                                            <li class="dropdown-item" data-value="20">+ 20 km</li>
                                            <li class="dropdown-item" data-value="30">+ 30 km</li>
                                            <li class="dropdown-item" data-value="50">+ 50 km</li>
                                            <li class="dropdown-item" data-value="100">+ 100 km</li>
                                            <li class="dropdown-item" data-value="150">+ 150 km</li>
                                            <li class="dropdown-item" data-value="200">+ 200 km</li>
                                        </ul>
                                        <!-- Hidden input to store the selected value -->
                                        <input type="hidden" name="distance" value="">
                                    </div>
                                </div>

                                <!-- distance bar style css & js -->

                                <style>
                                    /* Custom Dropdown Wrapper */
                                    .custom-dropdown {
                                        position: relative;
                                        width: 100%;
                                        border-bottom: 1px solid #d3d3d3;
                                        /* Underline for the dropdown */
                                        padding-bottom: 5px;
                                        /* Adds space above the underline */
                                    }

                                    /* Dropdown Menu */
                                    .custom-dropdown .dropdown-menu {
                                        width: 100%;
                                        max-height: 200px;
                                        /* Optional: Limit height */
                                        overflow-y: auto;
                                        /* Scroll if content exceeds height */
                                        border: 1px solid #d3d3d3;
                                        border-radius: 5px;
                                        padding: 0;
                                        margin: 0;
                                        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
                                        z-index: 1050;
                                        /* Ensures dropdown is above other elements */
                                    }

                                    /* Dropdown Items */
                                    .custom-dropdown .dropdown-item {
                                        padding: 10px 15px;
                                        font-size: 14px;
                                        color: #212529;
                                        cursor: pointer;
                                        transition: background-color 0.2s ease-in-out, color 0.2s ease-in-out;
                                    }

                                    .custom-dropdown .dropdown-item:hover {
                                        background-color: #f8f9fa;
                                        color: #000;
                                    }

                                    /* Dropdown Toggle Button */
                                    .custom-dropdown .btn {
                                        width: 100%;
                                        text-align: left;
                                        padding-right: 30px;
                                        /* Space for dropdown arrow */
                                        font-size: 14px;
                                        color: #212529;
                                        background-color: transparent;
                                        border: none;
                                        box-shadow: none;
                                        outline: none;
                                    }

                                    /* Custom Dropdown Arrow */
                                    .custom-dropdown .btn::after {
                                        content: '▼';
                                        /* Arrow */
                                        float: right;
                                        font-size: 12px;
                                        color: #888;
                                        margin-top: 4px;
                                    }

                                    .custom-dropdown .btn:hover::after {
                                        color: #000;
                                    }

                                    /* Hover Effect for Underline */
                                    .custom-dropdown:hover {
                                        border-bottom-color: #d3d3d3;
                                        /* Change underline color on hover */
                                        transition: border-bottom-color 0.3s ease-in-out;
                                    }
                                    .custom-dropdown .btn:disabled {
                                        cursor: not-allowed;
                                        background-color: #f8f9fa;
                                        color: #888;
                                    }
                                </style>

                                <script>
                                    document.addEventListener("DOMContentLoaded", function () {
                                    const locationInput = document.getElementById("location-input");
                                    const locationZipcode = document.getElementById("location_zipcode");
                                    const distanceDropdown = document.querySelector(".custom-dropdown .btn");
                                    const distanceDropdownItems = document.querySelectorAll(".custom-dropdown .dropdown-item");
                                    const hiddenDistanceInput = document.querySelector(".custom-dropdown input[type='hidden']");

                                    // Disable distance dropdown initially
                                    function toggleDistanceDropdown(enable) {
                                        if (enable) {
                                            distanceDropdown.disabled = false;
                                            distanceDropdown.style.pointerEvents = "auto";
                                            distanceDropdown.style.opacity = "1";
                                        } else {
                                            distanceDropdown.disabled = true;
                                            distanceDropdown.style.pointerEvents = "none";
                                            distanceDropdown.style.opacity = "0.5";
                                        }
                                    }
                                    toggleDistanceDropdown(false);

                                    // Handle zip code selection logic
                                    const suggestionsList = document.getElementById("location-suggestions");
                                    suggestionsList.addEventListener("click", function (event) {
                                        const clickedElement = event.target.closest("li");
                                        if (clickedElement) {
                                            const zipCode = clickedElement.querySelector("span:first-child").textContent.trim();
                                            const locationName = clickedElement.querySelector("span:last-child").textContent.trim();

                                            // Update input and hidden fields
                                            locationInput.value = `${locationName} (${zipCode})`;
                                            locationZipcode.value = zipCode;

                                            // Enable the distance dropdown
                                            toggleDistanceDropdown(true);

                                            console.log("Selected Zip Code:", zipCode); // Debugging: Verify zip code on first click

                                            // Hide suggestions
                                            suggestionsList.style.display = "none";
                                        }
                                    });

                                    // Handle dropdown item selection
                                    distanceDropdownItems.forEach((item) => {
                                        item.addEventListener("click", function () {
                                            if (!distanceDropdown.disabled) {
                                                const selectedValue = item.dataset.value;
                                                const selectedText = item.textContent;

                                                // Update the button text
                                                distanceDropdown.textContent = selectedText;

                                                // Update the hidden input value
                                                hiddenDistanceInput.value = selectedValue;

                                                console.log("Selected Distance:", selectedValue); // Debugging: Verify selected distance
                                            }
                                        });
                                    });

                                    // Debugging: Log changes to hidden zip code field
                                    locationZipcode.addEventListener("change", function () {
                                        console.log("Hidden Zip Code Changed:", locationZipcode.value);
                                    });
                                });

                                </script>

                                <div class="vertical-divider"></div>

                                <!-- Search Button -->
                                <button type="submit" class="btn btn-primary btn-sm">Search</button>
                            </div>
                        </form>
                        <!-- end /. search content -->
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function () {
            const $categoryInput = $("#category_id");
            const $subCategoryInput = $("#subcategory_id");
            const $childSubCategoryInput = $("#child_subcategory_id");
            const $distanceInput = $("input[name='distance']");
            const $locationNameInput = $("#location_name");
            const $locationZipcodeInput = $("#location_zipcode");
            const $resultsContainer = $("#results-container");
            const $searchInput = $("#search-input");
            const $suggestionsList = $("#location-suggestions");

            // Function to handle AJAX submission
            function submitFilters() {
                const formData = $("#search-form").serialize(); // Serialize form data

                $.ajax({
                    url: "/product/search",  // Same as your route
                    method: "GET",  // Ensure POST is used
                    data: formData,
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    success: function (data) {
                        if (data.redirect) {
                            window.location.href = data.redirect; // Redirect to the URL
                        }
                        if (data.html) {
                            $("#results-container").html(data.html); // Update results dynamically
                        }
                    },
                    error: function (error) {
                        console.error("Error:", error);
                    }
                });
            }

            // Handle category selection
            $("[data-category-id]").on("click", function (e) {
                e.preventDefault();
                $categoryInput.val($(this).data("category-id"));
                $subCategoryInput.val(""); // Reset subcategory
                $childSubCategoryInput.val(""); // Reset child subcategory
                submitFilters();
            });

            // Handle subcategory selection
            $("[data-subcategory-id]").on("click", function (e) {
                e.preventDefault();
                $subCategoryInput.val($(this).data("subcategory-id"));
                $childSubCategoryInput.val(""); // Reset child subcategory
                submitFilters();
            });

            // Handle child subcategory selection
            $("[data-child-subcategory-id]").on("click", function (e) {
                e.preventDefault();
                $childSubCategoryInput.val($(this).data("child-subcategory-id"));
                submitFilters();
            });

            // Handle distance selection
            $("[data-value]").on("click", function (e) {
                e.preventDefault();
                $distanceInput.val($(this).data("value"));
                $("#distanceDropdown").text(`+ ${$(this).data("value")} km`);
                submitFilters();
            });

            // Handle search input with suggestions
            let selectedProduct = null;  // To track the selected product name
            $searchInput.on("input", function () {
                const searchTerm = $(this).val().trim();
                const $suggestionsList = $("#suggestions-list");

                // Show suggestions when typing
                if (searchTerm.length > 1) {
                    $.ajax({
                        url: `/search-products?term=${encodeURIComponent(searchTerm)}`,
                        method: "GET",
                        success: function (data) {
                            $suggestionsList.empty();
                            if (data.length > 0) {
                                data.forEach((productName) => {
                                    const listItem = $(`<li><span>${productName}</span></li>`);
                                    listItem.on("click", function () {
                                        selectedProduct = productName;  // Track the selected product
                                        $searchInput.val(productName);  // Set the input value to the selected product
                                        $suggestionsList.hide();  // Hide suggestions
                                        submitFilters();  // Trigger filter submission with the selected product
                                    });
                                    $suggestionsList.append(listItem);
                                });
                                $suggestionsList.show();  // Show suggestions list
                            } else {
                                $suggestionsList.hide();  // Hide if no suggestions
                            }
                        },
                    });
                } else {
                    $suggestionsList.hide();  // Hide suggestions if input is empty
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
                                    const listItem = $(
                                        `<li><span>${location.zipcode}</span> <span>${location.name}</span></li>`
                                    );
                                    listItem.on("click", function () {
                                        $("#location-input").val(`${location.name} (${location.zipcode})`);
                                        $locationNameInput.val(location.name);
                                        $locationZipcodeInput.val(location.zipcode);
                                        $suggestionsList.hide();
                                        submitFilters(); // Trigger filter submission on location select
                                    });
                                    $suggestionsList.append(listItem);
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

            // Hide suggestions when clicking outside
            $(document).on("click", function (e) {
                if (!$("#location-input").is(e.target) && !$.contains($suggestionsList[0], e.target)) {
                    $suggestionsList.hide();
                }
            });
        });

        </script>

        <!-- waves container -->
        <div class="position-relative z-2">
            <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
                <defs>
                    <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
                </defs>
                <g class="parallax">
                    <use xlink:href="#gentle-wave" x="48" y="0" />
                    <use xlink:href="#gentle-wave" x="48" y="3" />
                    <use xlink:href="#gentle-wave" x="48" y="5" />
                    <use xlink:href="#gentle-wave" x="48" y="7" />
                </g>
            </svg>
        </div>
        <!-- end /. waves container -->
    </div>
    <!-- end /. hero header (waves) -->

    <!-- start categories section -->
    <div class="py-5 position-relative overflow-hidden bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-8 col-xl-7">
                    <!-- start section header -->
                    <div class="section-header text-center mb-5" data-aos="fade-down">
                        <!-- start subtitle -->
                        <div
                            class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">
                            Brands</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2 class="display-6 fw-semibold mb-3 section-header__title text-capitalize">Popular Categories
                        </h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Discover exciting categories. <span
                                class="text-primary fw-semibold">Find what you’re looking for.</span></div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
            <div class="row align-items-center justify-content-center g-2 g-sm-3 g-md-4">
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-18 fw-semibold">Fast Food</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/fast-food.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-17 fw-semibold">Breakfast And Brunch</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/breakfast-cuisine.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-18 fw-semibold">Japanese Food</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/japanese-cuisine.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-18 fw-semibold">Thai Food</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/thai-cuisine.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-18 fw-semibold">Taiwanese Food</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/taiwanese-cuisine.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-18 fw-semibold">Indian Food</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/Indian-cuisine.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-18 fw-semibold">Healthy Food</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/healthy-cuisine.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
                <div class="col-sm-6 col-lg-4 col-xl-3">
                    <a href="listings-map.html"
                        class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                        <div class="fs-18 fw-semibold">Mexican Food</div>
                        <div class="small">Avg price $63</div>
                        <img src="assets/images/icon/mexican-cuisine.png" class="bottom-0 end-0 position-absolute"
                            alt="..." height="105">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. categories section -->
    <!-- start listing section -->
    <div class="py-5 bg-light rounded-4 mx-3 mt-3 bg-size-contain js-bg-image js-bg-image-lines"
        data-image-src="assets/images/lines.svg">
        <div class="container">
            <div class="align-items-end row g-4 mb-5" data-aos="fade-down">
                <div class="col">
                    <!-- start section header -->
                    <div class="section-header">
                        <!-- start subtitle -->
                        <div
                            class="font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-center text-primary text-xl-start">
                            Restaurants</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2
                            class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                            Restaurants Near You</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16 text-center text-xl-start">Discover exciting categories. <span
                                class="text-primary fw-semibold">Find what you’re looking for.</span></div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
                <div class="col-12 col-xl-auto">
                    <!-- start button -->
                    <a href="listings-map-grid-1.html"
                        class="align-items-center d-flex fs-14 fw-bold gap-2 justify-content-center justify-content-xl-end l-spacing-1 text-primary text-uppercase">
                        See All
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                            </path>
                        </svg>
                    </a>
                    <!-- end /. button -->
                </div>
            </div>
            <div class="items-carousel owl-carousel owl-theme owl-nav-center">
                <!-- start listing card -->
                <div class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                    <!-- start card image wrap -->
                    <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                        <!-- start card link -->
                        <a href="listing-details.html" class="stretched-link"></a>
                        <!-- end /. card link -->
                        <img src="assets/images/place/17.jpg" alt="" class="img-fluid w-100">
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-fire" viewBox="0 0 16 16">
                                <path
                                    d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16m0-1c-1.657 0-3-1-3-2.75 0-.75.25-2 1.25-3C6.125 10 7 10.5 7 10.5c-.375-1.25.5-3.25 2-3.5-.179 1-.25 2 1 3 .625.5 1 1.364 1 2.25C11 14 9.657 15 8 15">
                                </path>
                            </svg>
                            10% OFF
                        </div>
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            $100 off $399: eblwc</div>
                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                            <a href=""
                                class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Bookmark">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                                    <path
                                        d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- end /. card image wrap -->
                    <div class="row g-1 pt-2">
                        <div class="col-sm-auto">
                            <div class="badge border border-danger fw-semibold text-danger text-uppercase">Closed</div>
                        </div>
                        <div class="col-sm order-sm-first">
                            <!-- start card title -->
                            <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                <span>Vorta Vaji Restaurant</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    fill="currentColor" class="bi bi-patch-check-fill text-success" viewBox="0 0 16 16">
                                    <path
                                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                    </path>
                                </svg>
                            </h4>
                            <!-- end /. card title -->
                            <!-- start card description -->
                            <p class="mb-0 fs-13">CoWorking, Dedicated Desk, Serviced Offices POA</p>
                            <!-- end /. card description -->
                        </div>
                    </div>
                    <!-- start price -->
                    <div class="fs-6 fw-bold text-primary text-uppercase mt-3"> $120 off above $199</div>
                    <!-- end /. price -->
                </div>
                <!-- end /. listing card -->
                <!-- start listing card -->
                <div class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                    <!-- start card image wrap -->
                    <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                        <!-- start card link -->
                        <a href="listing-details.html" class="stretched-link"></a>
                        <!-- end /. card link -->
                        <img src="assets/images/place/20.jpg" alt="" class="img-fluid w-100">
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-fire" viewBox="0 0 16 16">
                                <path
                                    d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16m0-1c-1.657 0-3-1-3-2.75 0-.75.25-2 1.25-3C6.125 10 7 10.5 7 10.5c-.375-1.25.5-3.25 2-3.5-.179 1-.25 2 1 3 .625.5 1 1.364 1 2.25C11 14 9.657 15 8 15">
                                </path>
                            </svg>
                            10% OFF
                        </div>
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            $100 off $399: eblwc</div>
                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                            <a href=""
                                class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Bookmark">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                                    <path
                                        d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- end /. card image wrap -->
                    <div class="row g-1 pt-2">
                        <div class="col-sm-auto">
                            <div class="badge border border-success fw-semibold text-success text-uppercase">Now Open</div>
                        </div>
                        <div class="col-sm order-sm-first">
                            <!-- start card title -->
                            <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                <span>Star Kabab & Restaurant - Elephant Road</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    fill="currentColor" class="bi bi-patch-check-fill text-success" viewBox="0 0 16 16">
                                    <path
                                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                    </path>
                                </svg>
                            </h4>
                            <!-- end /. card title -->
                            <!-- start card description -->
                            <p class="mb-0 fs-13">CoWorking, Dedicated Desk, Serviced Offices POA</p>
                            <!-- end /. card description -->
                        </div>
                    </div>
                    <!-- start price -->
                    <div class="fs-6 fw-bold text-primary text-uppercase mt-3"> $120 off above $199</div>
                    <!-- end /. price -->
                </div>
                <!-- end /. listing card -->
                <!-- start listing card -->
                <div class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                    <!-- start card image wrap -->
                    <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                        <!-- start card link -->
                        <a href="listing-details.html" class="stretched-link"></a>
                        <!-- end /. card link -->
                        <img src="assets/images/place/23.jpg" alt="" class="img-fluid w-100">
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-fire" viewBox="0 0 16 16">
                                <path
                                    d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16m0-1c-1.657 0-3-1-3-2.75 0-.75.25-2 1.25-3C6.125 10 7 10.5 7 10.5c-.375-1.25.5-3.25 2-3.5-.179 1-.25 2 1 3 .625.5 1 1.364 1 2.25C11 14 9.657 15 8 15">
                                </path>
                            </svg>
                            10% OFF
                        </div>
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            $100 off $399: eblwc</div>
                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                            <a href=""
                                class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Bookmark">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                                    <path
                                        d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- end /. card image wrap -->
                    <div class="row g-1 pt-2">
                        <div class="col-sm-auto">
                            <div class="badge border border-danger fw-semibold text-danger text-uppercase">Closed</div>
                        </div>
                        <div class="col-sm order-sm-first">
                            <!-- start card title -->
                            <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                <span>Oyster Restaurant</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    fill="currentColor" class="bi bi-patch-check-fill text-success" viewBox="0 0 16 16">
                                    <path
                                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                    </path>
                                </svg>
                            </h4>
                            <!-- end /. card title -->
                            <!-- start card description -->
                            <p class="mb-0 fs-13">CoWorking, Dedicated Desk, Serviced Offices POA</p>
                            <!-- end /. card description -->
                        </div>
                    </div>
                    <!-- start price -->
                    <div class="fs-6 fw-bold text-primary text-uppercase mt-3"> $120 off above $199</div>
                    <!-- end /. price -->
                </div>
                <!-- end /. listing card -->
                <!-- start listing card -->
                <div class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                    <!-- start card image wrap -->
                    <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                        <!-- start card link -->
                        <a href="listing-details.html" class="stretched-link"></a>
                        <!-- end /. card link -->
                        <img src="assets/images/place/20.jpg" alt="" class="img-fluid w-100">
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-fire" viewBox="0 0 16 16">
                                <path
                                    d="M8 16c3.314 0 6-2 6-5.5 0-1.5-.5-4-2.5-6 .25 1.5-1.25 2-1.25 2C11 4 9 .5 6 0c.357 2 .5 4-2 6-1.25 1-2 2.729-2 4.5C2 14 4.686 16 8 16m0-1c-1.657 0-3-1-3-2.75 0-.75.25-2 1.25-3C6.125 10 7 10.5 7 10.5c-.375-1.25.5-3.25 2-3.5-.179 1-.25 2 1 3 .625.5 1 1.364 1 2.25C11 14 9.657 15 8 15">
                                </path>
                            </svg>
                            10% OFF
                        </div>
                        <div
                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                            $100 off $399: eblwc</div>
                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                            <a href=""
                                class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Bookmark">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-heart" viewBox="0 0 16 16">
                                    <path
                                        d="m8 2.748-.717-.737C5.6.281 2.514.878 1.4 3.053c-.523 1.023-.641 2.5.314 4.385.92 1.815 2.834 3.989 6.286 6.357 3.452-2.368 5.365-4.542 6.286-6.357.955-1.886.838-3.362.314-4.385C13.486.878 10.4.28 8.717 2.01L8 2.748zM8 15C-7.333 4.868 3.279-3.04 7.824 1.143c.06.055.119.112.176.171a3.12 3.12 0 0 1 .176-.17C12.72-3.042 23.333 4.867 8 15z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <!-- end /. card image wrap -->
                    <div class="row g-1 pt-2">
                        <div class="col-sm-auto">
                            <div class="badge border border-danger fw-semibold text-danger text-uppercase">Closed</div>
                        </div>
                        <div class="col-sm order-sm-first">
                            <!-- start card title -->
                            <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                <span>Kafi's Kitchen</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                    fill="currentColor" class="bi bi-patch-check-fill text-success" viewBox="0 0 16 16">
                                    <path
                                        d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01-.622-.636zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708z">
                                    </path>
                                </svg>
                            </h4>
                            <!-- end /. card title -->
                            <!-- start card description -->
                            <p class="mb-0 fs-13">CoWorking, Dedicated Desk, Serviced Offices POA</p>
                            <!-- end /. card description -->
                        </div>
                    </div>
                    <!-- start price -->
                    <div class="fs-6 fw-bold text-primary text-uppercase mt-3"> $120 off above $199</div>
                    <!-- end /. price -->
                </div>
                <!-- end /. listing card -->
            </div>
            <!-- start banner -->
            <div class="banner banne-restaurant dark-overlay mt-5 overflow-hidden position-relative rounded-4">
                <img src="assets/images/banner-bg-02.jpg" class="bg-image js-image-parallax" alt="">
                <div
                    class="align-items-center g-4 h-100 justify-content-between p-3 p-sm-5 position-relative row text-white wrapper z-1">
                    <div class="col-md-7 col-lg-6 text-center text-md-start">
                        <div class="fs-14 l-spacing-1">SPECIAL OFFER</div>
                        <h2 class="display-5 fw-semibold lh-1">Fast Food Dishes<br> at Just $19</h2>
                        <p>Hamburger, Chips, Sausages, Beer, Chicken Fries</p>
                        <a href="grid-listing-filterscol.html" class="btn btn-primary mt-3">Reserve now !</a>
                    </div>
                    <div class="col-md-5 col-lg-4">
                        <img src="assets/images/png-img/happy-hour.png" alt="" class="img-fluid">
                    </div>
                </div>
                <!-- /wrapper -->
            </div>
            <!-- end /. banner -->
        </div>
    </div>
    <!-- end /. listing section -->
    <!-- start popular restaurants -->
    <div class="py-5 bg-light rounded-4 mx-3 my-3 bg-size-contain js-bg-image js-bg-image-lines"
        data-image-src="assets/images/lines.svg">
        <div class="container">
            <div class="align-items-end row g-4 mb-5" data-aos="fade-down">
                <div class="col">
                    <!-- start section header -->
                    <div class="section-header">
                        <!-- start subtitle -->
                        <div
                            class="font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-center text-primary text-xl-start">
                            Popular</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2
                            class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                            Popular Restaurants</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16 text-center text-xl-start">Discover exciting categories. <span
                                class="text-primary fw-semibold">Find what you’re looking for.</span></div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
                <div class="col-12 col-xl-auto">
                    <!-- start button -->
                    <a href="listings-map-grid-1.html"
                        class="align-items-center d-flex fs-14 fw-bold gap-2 justify-content-center justify-content-xl-end l-spacing-1 text-primary text-uppercase">
                        See All
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                            </path>
                        </svg>
                    </a>
                    <!-- end /. button -->
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6 d-flex">
                    <!-- start card list -->
                    <div class="border-0 card card-hover flex-fill overflow-hidden rounded-4 w-100">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 h-100 row">
                                <div class="bg-white col-lg-5 col-md-5 col-xxl-5 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/17.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            <i class="fa-solid fa-percent me-1"></i>CRAZY+20% OFF
                                        </div>
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            $100 off $399: eblwc</div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-xxl-7 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            <a href=""
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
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
                                        <h4 class="fs-19 fw-semibold mb-0">
                                            <span>Vorta Vaji Restaurant</span>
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
                                        <p class="mt-1 fs-14 text-muted">904, Sobha Ivory II, AL ASAYEL ST, Business Bay,
                                            Dubai, UAE.</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>+1 754-399-1127</span>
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
                </div>
                <div class="col-lg-6 d-flex">
                    <!-- start card list -->
                    <div class="border-0 card card-hover flex-fill overflow-hidden rounded-4 w-100">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 h-100 row">
                                <div class="bg-white col-lg-5 col-md-5 col-xxl-5 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/18.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured
                                        </div>
                                        <div
                                            class="align-items-centercol-lg-6 bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            $100 off $399: eblwc</div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-xxl-7 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            <a href=""
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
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
                                        <h4 class="fs-19 fw-semibold mb-0">
                                            Chuijhal Hotel And Restaurant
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
                                        <p class="mt-1 fs-14 text-muted">1115 Broadway, 16 Madison Square West 12th Floor,
                                            New York, NY 100101115 Broadway, USA.</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>+1 754-399-1127</span>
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
                </div>
                <div class="col-lg-6 d-flex">
                    <!-- start card list -->
                    <div class="border-0 card card-hover flex-fill overflow-hidden rounded-4 w-100">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 h-100 row">
                                <div class="bg-white col-lg-5 col-md-5 col-xxl-5 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/19.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured
                                        </div>
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            $100 off $399: eblwc</div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-xxl-7 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            <a href=""
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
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
                                        <h4 class="fs-19 fw-semibold mb-0">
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
                                        <p class="mt-1 fs-14 text-muted">13/P Mymensingh Ln, Dhaka 1000,Bangladesh</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>+1 754-399-1127</span>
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
                </div>
                <div class="col-lg-6 d-flex">
                    <!-- start card list -->
                    <div class="border-0 card card-hover flex-fill overflow-hidden rounded-4 w-100">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 h-100 row">
                                <div class="bg-white col-lg-5 col-md-5 col-xxl-5 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/20.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured
                                        </div>
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            $100 off $399: eblwc</div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-xxl-7 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            <a href=""
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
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
                                        <h4 class="fs-19 fw-semibold mb-0">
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
                                        <p class="mt-1 fs-14 text-muted">13/P Mymensingh Ln, Dhaka 1000,Bangladesh</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>+1 754-399-1127</span>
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
                </div>
                <div class="col-lg-6 d-flex">
                    <!-- start card list -->
                    <div class="border-0 card card-hover flex-fill overflow-hidden rounded-4 w-100">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 h-100 row">
                                <div class="bg-white col-lg-5 col-md-5 col-xxl-5 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/21.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured
                                        </div>
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            $100 off $399: eblwc</div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-xxl-7 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            <a href=""
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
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
                                        <h4 class="fs-19 fw-semibold mb-0">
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
                                        <p class="mt-1 fs-14 text-muted">13/P Mymensingh Ln, Dhaka 1000,Bangladesh</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>+1 754-399-1127</span>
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
                </div>
                <div class="col-lg-6 d-flex">
                    <!-- start card list -->
                    <div class="border-0 card card-hover flex-fill overflow-hidden rounded-4 w-100">
                        <a href="listing-details.html" class="stretched-link"></a>
                        <div class="card-body p-0">
                            <div class="g-0 h-100 row">
                                <div class="bg-white col-lg-5 col-md-5 col-xxl-5 position-relative">
                                    <div class="card-image-hover dark-overlay h-100 overflow-hidden position-relative">
                                        <!-- start image -->
                                        <img src="assets/images/place/22.jpg" alt=""
                                            class="h-100 w-100 object-fit-cover">
                                        <!-- end /. image -->
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            <i class="fa-solid fa-star me-1"></i>Featured
                                        </div>
                                        <div
                                            class="align-items-center bg-blur border-0 card-badge d-flex d-inline-block fw-semibold gap-1 position-absolute start-0 text-uppercase text-white z-2">
                                            $100 off $399: eblwc</div>
                                    </div>
                                </div>
                                <div class="col-lg-7 col-md-7 col-xxl-7 p-3 p-lg-4 p-md-3 p-sm-4">
                                    <div class="d-flex flex-column h-100">
                                        <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                            <a href=""
                                                class="align-items-center bg-light btn-icon d-flex justify-content-center rounded-circle text-primary"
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
                                        <h4 class="fs-19 fw-semibold mb-0">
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
                                        <p class="mt-1 fs-14 text-muted">13/P Mymensingh Ln, Dhaka 1000,Bangladesh</p>
                                        <!-- end /. card description -->
                                        <!-- start contact content -->
                                        <div class="d-flex flex-wrap gap-3 gap-lg-2 gap-xl-3 mt-auto z-1">
                                            <a href="tel:+4733378901"
                                                class="d-flex gap-2 align-items-center fs-13 fw-semibold">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    fill="#9b9b9b" class="bi bi-telephone" viewBox="0 0 16 16">
                                                    <path
                                                        d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
                                                </svg>
                                                <span>+1 754-399-1127</span>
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
                </div>
            </div>
            <!-- start banner -->
            <div class="banner banne-restaurant dark-overlay mt-5 overflow-hidden position-relative rounded-4">
                <img src="assets/images/banner-bg-03.jpg" class="bg-image js-image-parallax" alt="">
                <div
                    class="align-items-center g-4 h-100 justify-content-between p-3 p-sm-5 position-relative row text-white wrapper z-1">
                    <div class="col-md-7 col-lg-6 text-center text-md-start">
                        <div class="fs-14 l-spacing-1">SPECIAL OFFER</div>
                        <h2 class="display-5 fw-semibold lh-1">Fast Food Dishes<br class="d-none d-lg-block"> at Just $19
                        </h2>
                        <p>Hamburger, Chips, Sausages, Beer, Chicken Fries</p>
                        <a href="grid-listing-filterscol.html" class="btn btn-primary mt-3">Reserve now !</a>
                    </div>
                    <div class="col-md-5 col-lg-4">
                        <img src="assets/images/png-img/happy-hour-02.png" alt="" class="img-fluid">
                    </div>
                </div>
                <!-- /wrapper -->
            </div>
            <!-- end /. banner -->
        </div>
    </div>
    <!-- end /. popular restaurants -->
    <!-- start news section -->
    <div class="py-5 bg-light overflow-hidden position-relative">
        <div class="decoration blur-2 z-1"></div>
        <div class="decoration blur-3 z-1"></div>
        <div class="container">
            <div class="row">
                <div class="col-xl-4 sidebar">
                    <!-- start section header -->
                    <div class="section-header mb-5" data-aos="fade-down">
                        <!-- start subtitle -->
                        <div
                            class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">
                            Our Latest Articles</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2 class="display-6 fw-semibold mb-3 section-header__title text-capitalize">Discover Our Latest
                            News And Articles</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Read our informative blog articles to stay updated with the latest
                            trends, technological applications, products, and news. Our articles will provide you with tips
                            and insights that can be very helpful while traveling.</div>
                        <!-- end /. description -->
                        <div>
                            <a href="blog.html" class="btn btn-primary mt-4">View All Posts</a>
                        </div>
                        <svg class="text-primary mt-4 d-none d-xl-block" width="200" height="211"
                            viewBox="0 0 200 211" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M198.804 194.488C189.279 189.596 179.529 185.52 169.407 182.07L169.384 182.049C169.227 181.994 169.07 181.939 168.912 181.884C166.669 181.139 165.906 184.546 167.669 185.615C174.053 189.473 182.761 191.837 189.146 195.695C156.603 195.912 119.781 196.591 91.266 179.049C62.5221 161.368 48.1094 130.695 56.934 98.891C84.5539 98.7247 112.556 84.0176 129.508 62.667C136.396 53.9724 146.193 35.1448 129.773 30.2717C114.292 25.6624 93.7109 41.8875 83.1971 51.3147C70.1109 63.039 59.63 78.433 54.2039 95.0087C52.1221 94.9842 50.0776 94.8683 48.0703 94.6608C30.1803 92.8027 11.2197 83.6338 5.44902 65.1074C-1.88449 41.5699 14.4994 19.0183 27.9202 1.56641C28.6411 0.625793 27.2862 -0.561638 26.5419 0.358501C13.4588 16.4098 -0.221091 34.5242 0.896608 56.5659C1.8218 74.6941 14.221 87.9401 30.4121 94.2058C37.7076 97.0203 45.3454 98.5003 53.0334 98.8449C47.8679 117.532 49.2961 137.487 60.7729 155.283C87.7615 197.081 139.616 201.147 184.786 201.155L174.332 206.827C172.119 208.033 174.345 211.287 176.537 210.105C182.06 207.125 187.582 204.122 193.084 201.144C193.346 201.147 195.161 199.887 195.423 199.868C197.08 198.548 193.084 201.144 195.528 199.81C196.688 199.192 197.846 198.552 199.006 197.935C200.397 197.167 200.007 195.087 198.804 194.488ZM60.8213 88.0427C67.6894 72.648 78.8538 59.1566 92.1207 49.0388C98.8475 43.9065 106.334 39.2953 114.188 36.1439C117.295 34.8947 120.798 33.6609 124.168 33.635C134.365 33.5511 136.354 42.9911 132.638 51.031C120.47 77.4222 86.8639 93.9837 58.0983 94.9666C58.8971 92.6666 59.783 90.3603 60.8213 88.0427Z"
                                fill="currentColor"></path>
                        </svg>
                    </div>
                    <!-- end /. section header -->
                </div>
                <div class="col-xl-8 content ps-xxl-5">
                    <!-- start blog list card -->
                    <div class="blog-list-card border-0 card d-md-flex flex-md-row mb-3 p-4 rounded-4 z-2">
                        <div class="flex-grow-1 p-post me-md-5">
                            <!-- start meta info -->
                            <div class="hstack gap-3 mb-3">
                                <span class="fs-sm small text-muted">9 hours ago</span>
                                <span class="opacity-25">|</span>
                                <a class="badge border fw-semibold text-primary bg-white" href="#">Events</a>
                            </div>
                            <!-- end /. meta info -->
                            <!-- start title -->
                            <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a
                                    href="blog-details.html">Etiam dapibus metus aliquam orci venenatis, suscipit efficitur
                                    cursus.</a></h2>
                            <!-- end /. title -->
                            <p class="mb-0">There are many variations of passages of Lorem Ipsum available, but the
                                majority have suffered alteration in some form, by injected humour, or randomised words
                                which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum,
                                you need to be sure.</p>
                        </div>
                        <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                            <!-- start image thumb -->
                            <a href="blog-details.html"
                                class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img
                                    src="assets/images/blog/01.jpg" alt="" height="300" width="300"
                                    class="image-zoom-hover object-fit-cover w-100"></a>
                            <!-- end /. image thumb -->
                        </div>
                    </div>
                    <!-- end /. blog list card -->
                    <!-- start blog list card -->
                    <div class="blog-list-card border-0 card d-md-flex flex-md-row mb-3 p-4 rounded-4 z-2">
                        <div class="flex-grow-1 p-post me-md-5">
                            <!-- start meta info -->
                            <div class="hstack gap-3 mb-3">
                                <span class="fs-sm small text-muted">9 hours ago</span>
                                <span class="opacity-25">|</span>
                                <a class="badge border fw-semibold text-primary bg-white" href="#">Events</a>
                            </div>
                            <!-- end /. meta info -->
                            <!-- start title -->
                            <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a
                                    href="blog-details.html">Nunc sagittis est eu sapien condimentum, sit amet ultrices
                                    tellus.</a></h2>
                            <!-- end /. title -->
                            <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                suffered alteration in some form, by injected humour, or randomised words which don't look
                                even slightly believable. If you are going to use.</p>
                        </div>
                        <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                            <!-- start image thumb -->
                            <a href="blog-details.html"
                                class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img
                                    src="assets/images/blog/02.jpg" alt="" height="300" width="300"
                                    class="image-zoom-hover object-fit-cover w-100"></a>
                            <!-- end /. image thumb -->
                        </div>
                    </div>
                    <!-- end /. blog list card -->
                    <!-- start blog list card -->
                    <div class="blog-list-card border-0 card d-md-flex flex-md-row mb-3 p-4 rounded-4 z-2">
                        <div class="flex-grow-1 p-post me-md-5">
                            <!-- start meta info -->
                            <div class="hstack gap-3 mb-3">
                                <span class="fs-sm small text-muted">9 hours ago</span>
                                <span class="opacity-25">|</span>
                                <a class="badge border fw-semibold text-primary bg-white" href="#">Events</a>
                            </div>
                            <!-- end /. meta info -->
                            <!-- start title -->
                            <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a
                                    href="blog-details.html">Donec tincidunt nunc ac diam mattis, nec luctus eros
                                    sodales.</a></h2>
                            <!-- end /. title -->
                            <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                suffered alteration in some form, by injected humour, or randomised words which don't look
                                even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be
                                sure there isn't anything embarrassing hidden in the middle of text.</p>
                        </div>
                        <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                            <!-- start image thumb -->
                            <a href="blog-details.html"
                                class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img
                                    src="assets/images/blog/03.jpg" alt="" height="300" width="300"
                                    class="image-zoom-hover object-fit-cover w-100"></a>
                            <!-- end /. image thumb -->
                        </div>
                    </div>
                    <!-- end /. blog list card -->
                    <!-- start blog list card -->
                    <div class="blog-list-card border-0 card d-md-flex flex-md-row mb-3 p-4 rounded-4 z-2">
                        <div class="flex-grow-1 p-post me-md-5">
                            <!-- start meta info -->
                            <div class="hstack gap-3 mb-3">
                                <span class="fs-sm small text-muted">9 hours ago</span>
                                <span class="opacity-25">|</span>
                                <a class="badge border fw-semibold text-primary bg-white" href="#">Events</a>
                            </div>
                            <!-- end /. meta info -->
                            <!-- start title -->
                            <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a
                                    href="blog-details.html">Nam sit amet orci tristique, cursus tortor a, viverra
                                    lacus.</a></h2>
                            <!-- end /. title -->
                            <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                                suffered alteration in some form, by injected humour, or randomised words which don't look
                                even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be
                                sure there isn't anything embarrassing hidden in the middle of text.</p>
                        </div>
                        <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                            <!-- start image thumb -->
                            <a href="blog-details.html"
                                class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img
                                    src="assets/images/blog/04.jpg" alt="" height="300" width="300"
                                    class="image-zoom-hover object-fit-cover w-100"></a>
                            <!-- end /. image thumb -->
                        </div>
                    </div>
                    <!-- end /. blog list card -->
                </div>
            </div>
        </div>
    </div>
    <!-- end /. news section -->
    <!-- start testimonial -->
    <div class="py-5 dark-overlay position-relative overflow-hidden mx-3 mb-3 rounded-4 text-white">
        <img src="assets/images/testimonial-bg-4.jpg" class="bg-image js-image-parallax" alt="">
        <div class="container py-4 overlay-content">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-8 col-xl-7">
                    <!-- start section header -->
                    <div class="section-header text-center mb-5" data-aos="fade-down">
                        <!-- start subtitle -->
                        <div
                            class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">
                            Testimonial</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2 class="display-6 fw-semibold mb-3 section-header__title text-capitalize">See What Our Clients
                            Say About Us</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Discover exciting categories. <span
                                class="text-primary fw-semibold">Find what you’re looking for.</span></div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-10">
                    <div class="testimonial-carousel owl-carousel owl-theme">
                        <div class="testimonial-item">
                            <div class="text-center mb-3">
                                <img src="assets/images/quote-white.svg" alt="" class="m-auto w-auto">
                            </div>
                            <div class="fs-3 text-center">It is a long established fact that a reader will be distracted by
                                the readable content of a page when looking at its layout. The point of using Lorem Ipsum is
                                that it has a more-or-less normal distribution of letters, as opposed to using 'Content
                                here, content here', making it look like readable English. </div>
                            <div class="text-center mt-4 fw-semibold">MARK, SOUTH EVERETT</div>
                        </div>
                        <div class="testimonial-item">
                            <div class="text-center mb-3">
                                <img src="assets/images/quote-white.svg" alt="" class="m-auto w-auto">
                            </div>
                            <div class="fs-3 text-center">It is a long established fact that a reader will be distracted by
                                the readable content of a page when looking at its layout. The point of using Lorem Ipsum is
                                that it has a more-or-less normal distribution of letters, as opposed to using 'Content
                                here, content here', making it look like readable English. </div>
                            <div class="text-center mt-4 fw-semibold">MARK, SOUTH EVERETT</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. testimonial -->
@endsection

