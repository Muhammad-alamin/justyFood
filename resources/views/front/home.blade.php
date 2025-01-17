@extends('front.layouts.master')
@section('content')
    <!-- start hero header (waves) -->
    <div class="hero-header-waves mx-3 overflow-hidden dark-overlay position-relative rounded-4">
        <!-- start background header carousel -->
        <div class="header-carousel owl-carousel owl-theme position-absolute top-0 start-0 end-0 h-100">
            @foreach ($sliders as $slider)
                <img class="h-100 object-fit-cover" src="{{ asset($slider->slider_image) }}" alt="{{ $slider->slider_title }}">
            @endforeach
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
                                        --dropdown-bg: #fff;
                                        /* Light mode background */
                                        --dropdown-text: #000;
                                        /* Light mode text */
                                    }

                                    [data-theme="dark"] {
                                        --dropdown-bg: rgba(0, 0, 0, 0.8);
                                        /* Dark mode background (transparent) */
                                        --dropdown-text: #fff;
                                        /* Dark mode text */
                                    }

                                    #suggestions-list {
                                        max-height: 200px;
                                        overflow-y: auto;
                                        position: absolute;
                                        top: 100%;
                                        left: 0;
                                        z-index: 1000;
                                        background: var(--dropdown-bg);
                                        /* Dynamic background */
                                        color: var(--dropdown-text);
                                        /* Dynamic text color */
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
                                        background-color: rgba(255, 255, 255, 0.2);
                                        /* Slight hover effect */
                                    }
                                </style>

                                <script>
                                    let selectedProduct = null; // To track the selected product name
                                    const searchInput = document.getElementById('search-input');
                                    const suggestionsList = document.getElementById('suggestions-list');

                                    // Handle input change for search (No automatic search)
                                    searchInput.addEventListener('input', function() {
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
                                                            listItem.addEventListener('click', function() {
                                                                selectedProduct = productName; // Track the selected product
                                                                searchInput.value =
                                                                    productName; // Update the input with the selected product name
                                                                suggestionsList.style.display =
                                                                    'none'; // Hide the suggestions list
                                                                triggerSearch(
                                                                    selectedProduct
                                                                ); // Trigger search based on the selected product
                                                            });
                                                            suggestionsList.appendChild(listItem);
                                                        });
                                                        suggestionsList.style.display = 'block'; // Show suggestions list
                                                    } else {
                                                        suggestionsList.style.display = 'none'; // Hide if no suggestions
                                                    }
                                                });
                                        } else {
                                            suggestionsList.style.display = 'none'; // Hide suggestions if input is empty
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
                                    document.addEventListener('click', function(e) {
                                        if (!searchInput.contains(e.target) && !suggestionsList.contains(e.target)) {
                                            suggestionsList.style.display = 'none';
                                        }
                                    });
                                </script>


                                <div class="vertical-divider"></div>
                                <!-- Categories Dropdown -->
                                <div class="dropdown align-items-center d-flex search-field w-100">
                                    <div class="svg-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
                                            <path
                                                d="M4.5 1a1 1 0 0 0-.894.553L0 8l3.606 6.447a1 1 0 0 0 .894.553h7a1 1 0 0 0 .894-.553L16 8l-3.606-6.447A1 1 0 0 0 11.5 1h-7zM2.06 8l2.72-4.853L8 3.894l3.22-1.747L13.94 8l-2.72 4.853L8 12.106l-3.22 1.747L2.06 8z" />
                                        </svg>
                                    </div>
                                    <button class="btn btn-light dropdown-toggle w-100" type="button" id="categoryDropdown"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Categories
                                    </button>
                                    <ul class="dropdown-menu w-100" aria-labelledby="categoryDropdown">
                                        <li class="dropdown-item">
                                            <a href="#" data-category-id="0">All categories</a>
                                        </li>
                                        @foreach ($categories as $category)
                                            <li
                                                class="dropdown-item
                                            {{ $category->parentSubcategories->count() ? 'dropdown' : '' }}">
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

                                    /* Dropdown Button Styling */
                                    #categoryDropdown {
                                        background-color: transparent;
                                        border-bottom: 1px solid #dee2e6;
                                        border-radius: 0;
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
                                            width: 200px !important;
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

                                <div class="vertical-divider"></div>

                                <div class="align-items-center d-flex search-field w-100 position-relative">
                                    <div class="svg-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" class="bi bi-geo-alt" viewBox="0 0 16 16">
                                            <path
                                                d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z" />
                                            <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
                                        </svg>
                                    </div>
                                    <input type="text" id="location-input" class="form-control search-input filter"
                                        placeholder="Zip code or city" autocomplete="off">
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
                                    document.getElementById('location-input').addEventListener('input', function() {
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
                                                            listItem.innerHTML =
                                                                `<span>${location.zipcode}</span> <span>${location.name}</span>`;
                                                            listItem.addEventListener('click', function() {
                                                                // Update input field
                                                                document.getElementById('location-input').value =
                                                                    `${location.name} (${location.zipcode})`;

                                                                // Update hidden fields
                                                                document.getElementById('location_name').value = location
                                                                    .name;
                                                                document.getElementById('location_zipcode').value = location
                                                                    .zipcode;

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
                                    document.addEventListener('click', function(e) {
                                        const suggestionsList = document.getElementById('location-suggestions');
                                        if (!document.getElementById('location-input').contains(e.target)) {
                                            suggestionsList.style.display = 'none';
                                        }
                                    });
                                </script>

                                <div class="vertical-divider"></div>

                                <div class="align-items-center d-flex search-field w-100 d-none d-lg-block">
                                    <div class="custom-dropdown">
                                        <button class="btn btn-light dropdown-toggle" type="button"
                                            id="distanceDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            + 200 km
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="distanceDropdown">
                                            <li class="dropdown-item" data-value="whole_town">whole town</li>
                                            <li class="dropdown-item" data-value="5">+ 5 km</li>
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
                                    document.addEventListener("DOMContentLoaded", function() {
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
                                        suggestionsList.addEventListener("click", function(event) {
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
                                            item.addEventListener("click", function() {
                                                if (!distanceDropdown.disabled) {
                                                    const selectedValue = item.dataset.value;
                                                    const selectedText = item.textContent;

                                                    // Update the button text
                                                    distanceDropdown.textContent = selectedText;

                                                    // Update the hidden input value
                                                    hiddenDistanceInput.value = selectedValue;

                                                    console.log("Selected Distance:",
                                                        selectedValue); // Debugging: Verify selected distance
                                                }
                                            });
                                        });

                                        // Debugging: Log changes to hidden zip code field
                                        locationZipcode.addEventListener("change", function() {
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
        {{--
        <script>
            $(document).ready(function() {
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
                        url: "/product/search", // Same as your route
                        method: "GET", // Ensure POST is used
                        data: formData,
                        headers: {
                            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                        },
                        success: function(data) {
                            if (data.redirect) {
                                window.location.href = data.redirect; // Redirect to the URL
                            }
                            if (data.html) {
                                $("#results-container").html(data.html); // Update results dynamically
                            }
                        },
                        error: function(error) {
                            console.error("Error:", error);
                        }
                    });
                }

                // Handle category selection
                $("[data-category-id]").on("click", function(e) {
                    e.preventDefault();
                    $categoryInput.val($(this).data("category-id"));
                    $subCategoryInput.val(""); // Reset subcategory
                    $childSubCategoryInput.val(""); // Reset child subcategory
                    submitFilters();
                });

                // Handle subcategory selection
                $("[data-subcategory-id]").on("click", function(e) {
                    e.preventDefault();
                    $subCategoryInput.val($(this).data("subcategory-id"));
                    $childSubCategoryInput.val(""); // Reset child subcategory
                    submitFilters();
                });

                // Handle child subcategory selection
                $("[data-child-subcategory-id]").on("click", function(e) {
                    e.preventDefault();
                    $childSubCategoryInput.val($(this).data("child-subcategory-id"));
                    submitFilters();
                });

                // Handle distance selection
                $("[data-value]").on("click", function(e) {
                    e.preventDefault();
                    $distanceInput.val($(this).data("value"));
                    $("#distanceDropdown").text(`+ ${$(this).data("value")} km`);
                    submitFilters();
                });

                // Handle search input with suggestions
                let selectedProduct = null; // To track the selected product name
                $searchInput.on("input", function() {
                    const searchTerm = $(this).val().trim();
                    const $suggestionsList = $("#suggestions-list");

                    // Show suggestions when typing
                    if (searchTerm.length > 1) {
                        $.ajax({
                            url: `/search-products?term=${encodeURIComponent(searchTerm)}`,
                            method: "GET",
                            success: function(data) {
                                $suggestionsList.empty();
                                if (data.length > 0) {
                                    data.forEach((productName) => {
                                        const listItem = $(
                                            `<li><span>${productName}</span></li>`);
                                        listItem.on("click", function() {
                                            selectedProduct =
                                                productName; // Track the selected product
                                            $searchInput.val(
                                                productName
                                            ); // Set the input value to the selected product
                                            $suggestionsList
                                                .hide(); // Hide suggestions
                                            submitFilters
                                                (); // Trigger filter submission with the selected product
                                        });
                                        $suggestionsList.append(listItem);
                                    });
                                    $suggestionsList.show(); // Show suggestions list
                                } else {
                                    $suggestionsList.hide(); // Hide if no suggestions
                                }
                            },
                        });
                    } else {
                        $suggestionsList.hide(); // Hide suggestions if input is empty
                    }
                });

                // Handle location input with suggestions
                $("#location-input").on("input", function() {
                    const searchTerm = $(this).val().trim();

                    if (searchTerm.length > 1) {
                        $.ajax({
                            url: `/search-locations?term=${encodeURIComponent(searchTerm)}`,
                            method: "GET",
                            success: function(data) {
                                $suggestionsList.empty();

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
                                            $suggestionsList.hide();
                                            submitFilters
                                                (); // Trigger filter submission on location select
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
                $(document).on("click", function(e) {
                    if (!$("#location-input").is(e.target) && !$.contains($suggestionsList[0], e.target)) {
                        $suggestionsList.hide();
                    }
                });
            });
        </script> --}}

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
                @foreach ($homepageCategories as $category)
                    <div class="col-sm-6 col-lg-4 col-xl-3">
                        <a href="{{ route('product.search', ['category_id' => $category->id]) }}"
                            class="border-0 card card-hover d-block overflow-hidden px-3 py-4 rounded-4">
                            <div class="fs-18 fw-semibold">{{ $category->category_name }}</div>
                            <img src="{{ asset($category->category_icon) }}" class="bottom-0 end-0 position-absolute"
                                alt="{{ $category->category_name }}" height="105">
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- start see all categories button -->
            <div class="text-center mt-5">
                <a href="{{ route('front.allcategories') }}"
                    class="align-items-center fw-bold gap-2 justify-content-center justify-content-xl-end l-spacing-1 text-primary text-uppercase">
                    See All Categories
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                        </path>
                    </svg>
                </a>
            </div>
            <!-- end see all categories button -->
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
                            Popular</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2
                            class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                            Popular Foods</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16 text-center text-xl-start">Discover exciting foods. <span
                                class="text-primary fw-semibold">Find what you’re looking for.</span></div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
                <div class="col-12 col-xl-auto">
                    <!-- start button -->
                    {{-- <a href="listings-map-grid-1.html"
                        class="align-items-center d-flex fs-14 fw-bold gap-2 justify-content-center justify-content-xl-end l-spacing-1 text-primary text-uppercase">
                        See All
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                            </path>
                        </svg>
                    </a> --}}
                    <!-- end /. button -->
                </div>
            </div>
            <div class="items-carousel owl-carousel owl-theme owl-nav-center">
                <!-- Start Latest Products Section -->
                @foreach ($latestProducts as $product)
                    <!-- Start listing card -->
                    <div class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                        <!-- Start card image wrap -->
                        <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                            <!-- Start card link -->
                            <a href="{{ route('front.product.details', encrypt($product->id)) }}"
                                class="stretched-link"></a>
                            <!-- End card link -->
                            <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                alt="{{ $product->product_thumbnail_image }}" class="img-fluid w-100 img-fit">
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
                                        data-bs-placement="top" data-bs-title="Bookmark">
                                        <!-- Check if product is in wishlist and set correct icon class -->
                                        <i
                                            class="fa-heart @if ($countWishlist > 0) fa-solid @else fa-regular @endif"></i>
                                    </a>
                                @else
                                    <!-- If the user is not logged in, show empty heart and redirect to login -->
                                    <a href="javascript:void(0)"
                                        class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle userLogin"
                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                        data-bs-title="Login to Bookmark">
                                        <i class="fa-regular fa-heart me-1"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <!-- End card image wrap -->
                        <div class="row g-1 pt-2">
                            <div class="col-sm-auto">
                                {{-- Badge can go here if needed --}}
                            </div>
                            <div class="col-sm order-sm-first">
                                <!-- Start card title -->
                                <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                    <span>{{ $product->product_name }}</span>
                                </h4>
                                <!-- End card title -->
                                <!-- Start card description -->
                                <p class="mb-0 fs-13"><i class="fa-solid fa-location-dot"></i>
                                    {{ $product->pro_location_name }} ({{ $product->pro_zipcode }})</p>
                                <!-- End card description -->
                            </div>
                        </div>
                        <!-- Start price -->
                        <div class="fs-6 fw-bold text-primary text-uppercase mt-3">
                            @if (!empty($product->product_regular_price))
                                    @if ($product->product_discount_price)
                                    <span class="text-success fw-semibold">
                                        €{{ number_format($product->product_discount_price, 2) }}
                                    </span>
                                    <del class="text-muted">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </del>
                                @else
                                    <span class="text-primary fw-semibold">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </span>
                                @endif
                            @endif
                        </div>
                        <!-- End price -->
                    </div>
                    <!-- End listing card -->
                @endforeach
                <!-- End Latest Products Section -->
            </div>
        </div>
    </div>
    <!-- end /. listing section -->
    @if (isset($lowStockProducts) && $lowStockProducts->count() > 0)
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
                                Delicious</div>
                            <!-- end /. subtitle -->
                            <!-- start title -->
                            <h2
                                class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                                Soon out of stock</h2>
                            <!-- end /. title -->
                            <!-- start description -->
                            <div class="sub-title fs-16 text-center text-xl-start">Discover exciting foods. <span
                                    class="text-primary fw-semibold">Find what you’re looking for.</span></div>
                            <!-- end /. description -->
                        </div>
                        <!-- end /. section header -->
                    </div>
                    <div class="col-12 col-xl-auto">
                        <!-- start button -->
                        {{-- <a href="listings-map-grid-1.html"
                            class="align-items-center d-flex fs-14 fw-bold gap-2 justify-content-center justify-content-xl-end l-spacing-1 text-primary text-uppercase">
                            See All
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                                </path>
                            </svg>
                        </a> --}}
                        <!-- end /. button -->
                    </div>
                </div>
                <div class="items-carousel owl-carousel owl-theme owl-nav-center">
                    <!-- Start Low Stock Products Section -->
                    @foreach ($lowStockProducts as $product)
                        <!-- Start listing card -->
                        <div
                            class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                            <!-- Start card image wrap -->
                            <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                                <!-- Start card link -->
                                <a href="{{ route('front.product.details', encrypt($product->id)) }}"
                                    class="stretched-link"></a>
                                <!-- End card link -->
                                <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                    alt="{{ $product->product_thumbnail_image }}" class="img-fluid w-100 img-fit">
                                <div class="bg-primary card-badge d-inline-block text-white position-absolute">
                                    {{ $product->product_quantity > 0 ? $product->product_quantity . ' left' : 'Out of stock' }}
                                </div>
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
                                            data-bs-placement="top" data-bs-title="Bookmark">
                                            <!-- Check if product is in wishlist and set correct icon class -->
                                            <i
                                                class="fa-heart @if ($countWishlist > 0) fa-solid @else fa-regular @endif"></i>
                                        </a>
                                    @else
                                        <!-- If the user is not logged in, show empty heart and redirect to login -->
                                        <a href="javascript:void(0)"
                                            class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle userLogin"
                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                            data-bs-title="Login to Bookmark">
                                            <i class="fa-regular fa-heart me-1"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <!-- End card image wrap -->
                            <div class="row g-1 pt-2">
                                <div class="col-sm-auto">
                                    {{-- Badge can go here if needed --}}
                                </div>
                                <div class="col-sm order-sm-first">
                                    <!-- Start card title -->
                                    <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                        <span>{{ $product->product_name }}</span>
                                    </h4>
                                    <!-- End card title -->
                                    <!-- Start card description -->
                                    <p class="mb-0 fs-13"><i class="fa-solid fa-location-dot"></i>
                                        {{ $product->pro_location_name }} ({{ $product->pro_zipcode }})</p>
                                    <!-- End card description -->
                                </div>
                            </div>
                            <!-- Start price -->
                            <div class="fs-6 fw-bold text-primary text-uppercase mt-3">
                                @if (!empty($product->product_regular_price))
                                    @if ($product->product_discount_price)
                                    <span class="text-success fw-semibold">
                                        €{{ number_format($product->product_discount_price, 2) }}
                                    </span>
                                    <del class="text-muted">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </del>
                                @else
                                    <span class="text-primary fw-semibold">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </span>
                                @endif
                            @endif
                            </div>
                            <!-- End price -->
                        </div>
                        <!-- End listing card -->
                    @endforeach
                    <!-- End Low Stock Products Section -->
                </div>
            </div>
        </div>
        <!-- end /. listing section -->
    @endif

    @if (isset($threeDaysBeforeExpireProducts) && $threeDaysBeforeExpireProducts->count() > 0)
        <!-- start listing section -->
        <div class="py-5 bg-light rounded-4 mx-3 mt-3 bg-size-contain js-bg-image js-bg-image-lines"
            data-image-src="assets/images/lines.svg">
            <div class="container">
                <div class="align-items-end row g-4 mb-5" data-aos="fade-down">
                    <div class="col">
                        <!-- start section header -->
                        <div class="section-header">
                            <div
                                class="font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-center text-primary text-xl-start">
                                Favourite
                            </div>
                            <h2
                                class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                                Expiring Soon
                            </h2>
                            <div class="sub-title fs-16 text-center text-xl-start">Discover exciting foods. <span
                                    class="text-primary fw-semibold">Don’t miss out.</span></div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto">
                        {{-- <a href="listings-map-grid-1.html"
                        class="align-items-center d-flex fs-14 fw-bold gap-2 justify-content-center justify-content-xl-end l-spacing-1 text-primary text-uppercase">
                            See All
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                                </path>
                            </svg>
                        </a> --}}
                    </div>
                </div>
                <div class="items-carousel owl-carousel owl-theme owl-nav-center">
                    <!-- Start Expiring Soon Products Section -->
                    @foreach ($threeDaysBeforeExpireProducts as $product)
                        <div
                            class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                            <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                                <a href="{{ route('front.product.details', encrypt($product->id)) }}"
                                    class="stretched-link"></a>
                                <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                    alt="{{ $product->product_thumbnail_image }}" class="img-fluid w-100 img-fit">
                                <div class="bg-primary card-badge d-inline-block text-white position-absolute">
                                    Expires on {{ \Carbon\Carbon::parse($product->product_expires)->format('d M, Y') }}
                                </div>
                            </div>
                            <div class="row g-1 pt-2">
                                <div class="col-sm-auto"></div>
                                <div class="col-sm order-sm-first">
                                    <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                        <span>{{ $product->product_name }}</span>
                                    </h4>
                                    <p class="mb-0 fs-13"><i class="fa-solid fa-location-dot"></i>
                                        {{ $product->pro_location_name }} ({{ $product->pro_zipcode }})
                                    </p>
                                </div>
                            </div>
                            <div class="fs-6 fw-bold text-primary text-uppercase mt-3">
                                @if (!empty($product->product_regular_price))
                                    @if ($product->product_discount_price)
                                    <span class="text-success fw-semibold">
                                        €{{ number_format($product->product_discount_price, 2) }}
                                    </span>
                                    <del class="text-muted">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </del>
                                @else
                                    <span class="text-primary fw-semibold">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </span>
                                @endif
                            @endif
                            </div>
                        </div>
                    @endforeach
                    <!-- End Expiring Soon Products Section -->
                </div>
            </div>
        </div>
    @endif

    @if (isset($pickupAvailableProducts) && $pickupAvailableProducts->count() > 0)
        <!-- start pickup available products section -->
        <div class="py-5 bg-light rounded-4 mx-3 mt-3 bg-size-contain js-bg-image js-bg-image-lines"
            data-image-src="assets/images/lines.svg">
            <div class="container">
                <div class="align-items-end row g-4 mb-5" data-aos="fade-down">
                    <div class="col">
                        <!-- start section header -->
                        <div class="section-header">
                            <div
                                class="font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-center text-primary text-xl-start">
                                Pickup Available Now
                            </div>
                            <h2
                                class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                                Ready for Pickup
                            </h2>
                            <div class="sub-title fs-16 text-center text-xl-start">Hurry up! These products are available
                                for pickup now. <span class="text-primary fw-semibold">Don’t miss out.</span></div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-auto">
                        {{-- <a href="listings-map-grid-1.html"
                        class="align-items-center d-flex fs-14 fw-bold gap-2 justify-content-center justify-content-xl-end l-spacing-1 text-primary text-uppercase">
                            See All
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-up-right" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M14 2.5a.5.5 0 0 0-.5-.5h-6a.5.5 0 0 0 0 1h4.793L2.146 13.146a.5.5 0 0 0 .708.708L13 3.707V8.5a.5.5 0 0 0 1 0v-6z">
                                </path>
                            </svg>
                        </a> --}}
                    </div>
                </div>
                <div class="items-carousel owl-carousel owl-theme owl-nav-center">
                    <!-- Start Pickup Available Products Section -->
                    @foreach ($pickupAvailableProducts as $product)
                        <div
                            class="bg-transparent border-0 card card-hover-bg flex-fill overflow-hidden rounded-4 card-width">
                            <div class="card-img-wrap card-image-hover overflow-hidden dark-overlay rounded-4">
                                <a href="{{ route('front.product.details', encrypt($product->id)) }}"
                                    class="stretched-link"></a>
                                <img src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                    alt="{{ $product->product_thumbnail_image }}" class="img-fluid w-100 img-fit">
                                <div class="bg-primary card-badge d-inline-block text-white position-absolute">
                                    Pickup Available Now
                                </div>
                            </div>
                            <div class="row g-1 pt-2">
                                <div class="col-sm-auto"></div>
                                <div class="col-sm order-sm-first">
                                    <h4 class="fs-5 fw-semibold restaurant-text-truncate overflow-hidden mb-0">
                                        <span>{{ $product->product_name }}</span>
                                    </h4>
                                    <p class="mb-0 fs-13"><i class="fa-solid fa-location-dot"></i>
                                        {{ $product->pro_location_name }} ({{ $product->pro_zipcode }})
                                    </p>
                                </div>
                            </div>
                            <div class="fs-6 fw-bold text-primary text-uppercase mt-3">
                                @if (!empty($product->product_regular_price))
                                    @if ($product->product_discount_price)
                                    <span class="text-success fw-semibold">
                                        €{{ number_format($product->product_discount_price, 2) }}
                                    </span>
                                    <del class="text-muted">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </del>
                                @else
                                    <span class="text-primary fw-semibold">
                                        €{{ number_format($product->product_regular_price, 2) }}
                                    </span>
                                @endif
                            @endif
                            </div>
                        </div>
                    @endforeach
                    <!-- End Pickup Available Products Section -->
                </div>
            </div>
        </div>
    @endif

    <!-- start testimonial -->
    <div class="py-5 dark-overlay position-relative overflow-hidden mx-3 mb-3 rounded-4 text-white">
        <img src="{{ asset('front/assets/images/testimonial-bg-4.jpg') }}" class="bg-image js-image-parallax"
            alt="">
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
                        <div class="sub-title fs-16">Our customers love the quality and freshness of our products. <span
                                class="text-primary fw-semibold">Find out why.</span></div>
                        <!-- end /. description -->
                    </div>
                    <!-- end /. section header -->
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-10 col-lg-10">
                    <div class="testimonial-carousel owl-carousel owl-theme">
                        <!-- Testimonial Item 1 -->
                        <div class="testimonial-item">
                            <div class="text-center mb-3">
                                <img src="assets/images/quote-white.svg" alt="" class="m-auto w-auto">
                            </div>
                            <div class="fs-3 text-center">"The freshness and taste of the food are unmatched. Every bite
                                is full of flavor, and I can always count on getting the best quality. It's like having a
                                five-star meal at home every time! Highly recommend!"</div>
                            <div class="text-center mt-4 fw-semibold">JULIA, HAPPY CUSTOMER</div>
                        </div>

                        <!-- Testimonial Item 2 -->
                        <div class="testimonial-item">
                            <div class="text-center mb-3">
                                <img src="assets/images/quote-white.svg" alt="" class="m-auto w-auto">
                            </div>
                            <div class="fs-3 text-center">"I’ve tried so many food providers, but nothing compares to the
                                variety and quality here. The ingredients are fresh, and the meals are always delivered on
                                time. This is now my go-to for all my meals!"</div>
                            <div class="text-center mt-4 fw-semibold">TOM, LOYAL CUSTOMER</div>
                        </div>

                        <!-- Testimonial Item 3 -->
                        <div class="testimonial-item">
                            <div class="text-center mb-3">
                                <img src="assets/images/quote-white.svg" alt="" class="m-auto w-auto">
                            </div>
                            <div class="fs-3 text-center">"Absolutely love the service! The food is delicious and perfect
                                for my busy schedule. Plus, knowing that it’s made with care and high-quality ingredients
                                makes me feel good about every meal I order." </div>
                            <div class="text-center mt-4 fw-semibold">SARAH, SATISFIED CUSTOMER</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. testimonial -->

@endsection
