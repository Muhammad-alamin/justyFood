@extends('front.layouts.master')
@section('content')
    <!-- start hero header (waves) -->
    <div class="hero-header-waves overflow-hidden dark-overlay position-relative">
        <!-- start background header carousel -->
        <div class="header-carousel owl-carousel owl-theme position-absolute top-0 start-0 end-0 h-100">
            @foreach ($sliders as $slider)
                <img class="h-100 object-fit-cover" src="{{ asset($slider->slider_image) }}" alt="{{ $slider->slider_title }}">
            @endforeach
        </div>
        <!-- end /. background header carousel -->
        <div class="inner-header position-relative z-2">
            <div class="container">
                <h1 class="display-1 fw-bold hero-header_title text-capitalize text-white text-center mb-5">Rette Lebensmittel in deiner<br class="d-none d-lg-block"> <span class="font-caveat text-span">Nachbarschaft!</span></h1>
                <div class="lead mb-4 mb-sm-5 text-center text-white">Justyfood verbindet Menschen in deiner Nachbarschaft, um Lebensmittel vor der Tonne zu retten. Privat kostenlos, von Unternehmen günstig. Sei dabei!</div>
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
                                        placeholder="Wonach suchen Sie?" name="search_input" autocomplete="off">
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
                                {{-- <div class="dropdown align-items-center d-flex search-field w-100">
                                    <div class="svg-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" class="bi bi-box" viewBox="0 0 16 16">
                                            <path
                                                d="M4.5 1a1 1 0 0 0-.894.553L0 8l3.606 6.447a1 1 0 0 0 .894.553h7a1 1 0 0 0 .894-.553L16 8l-3.606-6.447A1 1 0 0 0 11.5 1h-7zM2.06 8l2.72-4.853L8 3.894l3.22-1.747L13.94 8l-2.72 4.853L8 12.106l-3.22 1.747L2.06 8z" />
                                        </svg>
                                    </div>
                                    <!-- Start Search Select -->
                                    <div class="search-select has-icon position-relative">
                                        <select class="form-select" id="categorySelect" name="category_id">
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
                                    /* @media (max-width: 768px) {

                                        #categorySelect {
                                            padding: 12px 20px;
                                            font-size: 16px;
                                            border: var(--bs-border-width) solid var(--bs-border-color);
                                            border-radius: 10;
                                        }
                                    } */
                                </style> --}}
                                {{-- <script>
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
                                </script> --}}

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
                                            /* width: 200px !important; */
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
                                        placeholder="Postleitzahl oder Stadt" autocomplete="off">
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
                                        color:#000;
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

                                {{-- <div class="align-items-center d-flex search-field w-100 d-none d-lg-block">
                                    <div class="custom-dropdown">
                                        <button class="btn btn-light dropdown-toggle" type="button"
                                            id="distanceDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            + 200 km
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="distanceDropdown">
                                            <li class="dropdown-item" data-value="whole_town">ganze Stadt</li>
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
                                </script> --}}

                                <div class="vertical-divider"></div>

                                <!-- Search Button -->
                                <button type="submit" class="btn btn-primary btn-sm">Suche</button>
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
                            Marken</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2 class="display-6 fw-semibold mb-3 section-header__title text-capitalize">Beliebte Kategorien
                        </h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Entdecken Sie aufregende Kategorien. <span
                                class="text-primary fw-semibold">Finden Sie, was Sie suchen.</span></div>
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
                    Alle Kategorien Ansehen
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
                            Beliebt</div>
                        <!-- end /. subtitle -->
                        <!-- start title -->
                        <h2
                            class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                            Beliebte Lebensmittel</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16 text-center text-xl-start">Entdecken Sie aufregende Lebensmittel. <span
                                class="text-primary fw-semibold">Finden Sie, was Sie suchen.</span></div>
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
                                Köstlich</div>
                            <!-- end /. subtitle -->
                            <!-- start title -->
                            <h2
                                class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                                Bald ausverkauft</h2>
                            <!-- end /. title -->
                            <!-- start description -->
                            <div class="sub-title fs-16 text-center text-xl-start">Entdecken Sie aufregende Lebensmittel. <span
                                    class="text-primary fw-semibold">Finden Sie, was Sie suchen.</span></div>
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
                                    {{ $product->product_quantity > 0 ? $product->product_quantity . ' übrig' : 'Ausverkauft' }}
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
                                Favorit
                            </div>
                            <h2
                                class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                                Läuft bald ab
                            </h2>
                            <div class="sub-title fs-16 text-center text-xl-start">Entdecken Sie aufregende Lebensmittel. <span
                                    class="text-primary fw-semibold">Verpassen Sie es nicht.</span></div>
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
                                    Läuft ab am {{ \Carbon\Carbon::parse($product->product_expires)->format('d. M, Y') }}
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
                                Abholung jetzt möglich
                            </div>
                            <h2
                                class="fw-semibold mb-0 section-header__title text-capitalize text-center text-xl-start display-6">
                                Bereit zur Abholung
                            </h2>
                            <div class="sub-title fs-16 text-center text-xl-start">Beeilen Sie sich! Diese Produkte sind ab sofort zur
                                Abholung verfügbar. <span class="text-primary fw-semibold">Verpassen Sie es nicht.</span></div>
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
                                    Abholung jetzt möglich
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
                    @endforeach
                    <!-- End Pickup Available Products Section -->
                </div>
            </div>
        </div>
    @endif
<!-- start process -->
<div class="py-5 position-relative overflow-hidden">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-10 col-lg-8 col-xl-7">
                <!-- start section header -->
                <div class="section-header text-center mb-5" data-aos="fade-down">
                    <!-- start subtitle -->

                    <!-- end /. subtitle -->
                    <!-- start title -->
                    <h2 class="display-5 fw-semibold mb-3 section-header__title text-capitalize">So einfach geht's</h2>
                    <!-- end /. title -->
                    <!-- start description -->
                    <div class="sub-title fs-16">Entdecke unsere Kategorien und finde gerettete Lebensmittel <span class="text-primary fw-semibold">in deiner Nähe.</span></div>
                    <!-- end /. description -->
                </div>
                <!-- end /. section header -->
            </div>
        </div>
        <div class="bg-no-repeat numbers-wrapper">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="mx-xl-4 number-wrap text-center" data-aos="fade" data-aos-delay="300">
                        <div class="align-items-center bg-primary d-flex font-caveat fs-1 justify-content-center mb-4 mx-auto number-circle rounded-circle text-white">1</div>
                        <h4>Lebensmittel anbieten</h4>
                        <p class="fs-15 m-0 opacity-75">Du hast Lebensmittel übrig, die du nicht wegwerfen möchtest? Mache ein Foto und stelle sie kostenlos auf Justyfood ein.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mx-xl-4 number-wrap text-center second" data-aos="fade" data-aos-delay="400">
                        <div class="align-items-center bg-primary d-flex font-caveat fs-1 justify-content-center mb-4 mx-auto number-circle rounded-circle text-white">2</div>
                        <h4>Abholer finden</h4>
                        <p class="fs-15 m-0 opacity-75">Vernetze dich mit Menschen in deiner Nachbarschaft und vereinbare einen Abholtermin.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mx-xl-4 number-wrap text-center" data-aos="fade" data-aos-delay="500">
                        <div class="align-items-center bg-primary d-flex font-caveat fs-1 justify-content-center mb-4 mx-auto number-circle rounded-circle text-white">3</div>
                        <h4>Lebensmittel entdecken</h4>
                        <p class="fs-15 m-0 opacity-75">Du suchst Lebensmittel? Entdecke kostenlose Angebote von Privatpersonen oder günstige Angebote von lokalen Unternehmen in deiner Nähe.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end /. process -->




<!-- start about section -->
<div class="bg-primary bg-size-contain home-about js-bg-image mx-3 position-relative pt-5 rounded-4 text-white" data-image-src="assets/images/lines.svg">
    <div class="container pt-5">
        <div class="row">
            <div class="col-lg-10">
                <h1 class="display-1 fw-bold mb-5" data-aos="fade-up">Iss Die Welt Ein Bisschen <span class="text-white font-caveat">BESSER</span>.</h1>
            </div>
        </div>
        <p class="display-6" data-aos="fade-up">Die Idee zu Justyfood entstand aus der einfachen Beobachtung, dass täglich Unmengen an Lebensmitteln im Müll landen, <span class="opacity-75">während gleichzeitig viele Menschen Schwierigkeiten haben,</span> sich ausreichend zu ernähren. <span class="opacity-75">Wir wollten eine Lösung schaffen, die diese beiden Probleme angeht.</span> So entstand Justyfood <span class="opacity-75">– eine Plattform,</span> die Menschen verbindet und den bewussten Umgang mit Lebensmitteln fördert.</p>
        <div class="row g-4 mt-5 pt-5">
            <div class="col-md-6">
                <h2 class="display-4 mb-5">Wir träumen von einer Welt, in der Lebensmittel wertgeschätzt und <span class="font-caveat">nicht verschwendet werden.</span></h2>
                <img src="{{asset('front/assets/images/homepage_image.jpg')}}" alt="" class="home-about-image w-100 rounded-4 object-fit-cover">
            </div>
            <div class="col-md-6 ps-xxl-5">
                <p class="lead mb-4">Mit Justyfood wollen wir einen Beitrag dazu leisten, indem wir:</p>
                <ul class="d-flex flex-column gap-4 lead mb-4">
                    <li>Private Haushalte verbinden: Lebensmittel teilen<br> statt wegwerfen.</li>
                    <li>Gewerblichen Anbietern eine Plattform bieten: <br>Lebensmittelüberschüsse zu fairen Preisen anbieten.</li>
                    <li>Bewusstsein schaffen: Für einen verantwortungsvollen Umgang mit Lebensmitteln.</li>
                    <li>Mach mit!</li>
                </ul>
                <a href="{{route('front.contactus')}}" class="btn btn-dark mt-4">Legen Sie jetzt los</a>
            </div>
        </div>
    </div>
</div>
<!-- end /. about section -->
<!-- start video % faq section -->
<div class="pb-5 bg-light">
    <div class="container pb-4">
        <div class="home-video mx-3 mx-sm-0">
            <!-- Start About Video Section -->
            <div class="about-video position-relative rounded-4 overflow-hidden">
                <!-- Image Parallax -->
                <img src="{{asset('front/assets/images/homepage_video.jpg')}}" alt="" class="about-img js-image-parallax">
                <a class="align-items-center bg-blur d-flex justify-content-center popup-youtube position-absolute rounded-circle start-50 text-white top-50 translate-middle video-icon z-1" href="https://www.youtube.com/watch?v=qEeg5mnLPzA">
                    <i class="fa-solid fa-play fs-20"></i>
                </a>
            </div>
            <!-- /. End About Video Section -->
        </div>
        <div class="row mt-5">
            <div class="col-md-4 sidebar">
                <!-- start section header -->
                <div class="section-header mb-5" data-aos="fade-down">
                    <!-- start subtitle -->
                    <div class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">FAQ</div>
                    <!-- end /. subtitle -->
                    <!-- start title -->
                    <h2 class="display-5 fw-semibold mb-3 section-header__title text-capitalize">Frequently Asked Questions</h2>
                    <!-- end /. title -->
                    <!-- start description -->
                    <div class="sub-title fs-16">Wir haben die häufigsten Fragen zu Justyfood, der Plattform zur Rettung von Lebensmitteln, für Sie zusammengestellt. Hier erfahren Sie alles Wichtige über die Nutzung der Plattform, das Anbieten und Abholen von Lebensmitteln sowie die Vorteile für private und gewerbliche Nutzer. Sollten Sie weitere Fragen haben, kontaktieren Sie uns gerne.</div>
                    <!-- end /. description -->
                    <!-- <button type="button" class="btn btn-primary mt-3">View All Posts</button> -->
                </div>
                <!-- end /. section header -->
            </div>
            <div class="col-md-8 ps-xxl-5 content">
                <div class="accordion accordion-2" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fs-5 px-0 py-4 text-dark fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Was ist Justyfood?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                            <div class="accordion-body p-0 pb-4">
                                Justyfood ist eine Online-Plattform, die es ermöglicht, Lebensmittel zu teilen und zu retten. Private Nutzer können überschüssige Lebensmittel kostenlos anbieten und abholen, während gewerbliche Anbieter Lebensmittelreste kostengünstig verkaufen können.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fs-5 fw-semibold px-0 py-4 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Wie funktioniert Justyfood?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body p-0 pb-4">
                                Registriere dich einfach auf unserer Plattform und erstelle ein Profil. Als privater Nutzer kannst du dann Angebote einstellen oder nach Lebensmitteln in deiner Nähe suchen. Als gewerblicher Anbieter kannst du nach der Registrierung und Auswahl eines Abonnements ebenfalls Angebote erstellen. Die Kontaktaufnahme und Abwicklung erfolgt direkt zwischen den Nutzern.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fs-5 fw-semibold px-0 py-4 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Ist Justyfood kostenlos?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body p-0 pb-4">
                                Für private Nutzer ist die Nutzung von Justyfood komplett kostenlos. Gewerbliche Anbieter wählen ein kostenpflichtiges Abonnement gemäß unserer Preisliste.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fs-5 fw-semibold px-0 py-4 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Welche Lebensmittel kann ich anbieten/abholen?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body p-0 pb-4">
                                Grundsätzlich können alle Lebensmittel angeboten werden, die noch genießbar sind. Achte jedoch darauf, dass die Lebensmittel den geltenden Hygienevorschriften entsprechen. Biete keine Lebensmittel an, die bereits verdorben sind.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fs-5 fw-semibold px-0 py-4 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                Wie erfolgt die Übergabe der Lebensmittel?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body p-0 pb-4">
                                Die Übergabe der Lebensmittel wird zwischen den Nutzern individuell vereinbart. Dies kann z.B. eine persönliche Übergabe an einem vereinbarten Ort oder eine Abholung beim Anbieter sein.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fs-5 fw-semibold px-0 py-4 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                Was passiert, wenn ich Lebensmittel anbiete, die nicht abgeholt werden?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body p-0 pb-4">
                                Wir empfehlen, im Angebotstext anzugeben, was mit den Lebensmitteln geschehen soll, falls sie nicht abgeholt werden. So können andere Nutzer sie z.B. direkt beim Anbieter abholen oder du spendest sie an eine soziale Einrichtung.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fs-5 fw-semibold px-0 py-4 text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                Welche Vorteile bietet Justyfood für gewerbliche Anbieter?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body p-0 pb-4">
                                Justyfood bietet gewerblichen Anbietern die Möglichkeit, Lebensmittelüberschüsse zu reduzieren, neue Kunden zu gewinnen und einen Beitrag zur Nachhaltigkeit zu leisten.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end /. video % faq section -->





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
                    <div class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">News & Tipps</div>
                    <!-- end /. subtitle -->
                    <!-- start title -->
                    <h2 class="display-6 fw-semibold mb-3 section-header__title text-capitalize">Dein Blog für weniger Verschwendung</h2>
                    <!-- end /. title -->
                    <!-- start description -->
                    <div class="sub-title fs-16">Hier findest du hilfreiche Tipps, leckere Rezepte und Neuigkeiten rund um Justyfood und nachhaltigen Konsum.</div>
                    <!-- end /. description -->
                    <div>
                        <a href="{{route('front.blog')}}" class="btn btn-primary mt-4">Jetzt entdecken</a>
                    </div>
                    <svg class="text-primary mt-4 d-none d-xl-block" width="200" height="211" viewBox="0 0 200 211" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M198.804 194.488C189.279 189.596 179.529 185.52 169.407 182.07L169.384 182.049C169.227 181.994 169.07 181.939 168.912 181.884C166.669 181.139 165.906 184.546 167.669 185.615C174.053 189.473 182.761 191.837 189.146 195.695C156.603 195.912 119.781 196.591 91.266 179.049C62.5221 161.368 48.1094 130.695 56.934 98.891C84.5539 98.7247 112.556 84.0176 129.508 62.667C136.396 53.9724 146.193 35.1448 129.773 30.2717C114.292 25.6624 93.7109 41.8875 83.1971 51.3147C70.1109 63.039 59.63 78.433 54.2039 95.0087C52.1221 94.9842 50.0776 94.8683 48.0703 94.6608C30.1803 92.8027 11.2197 83.6338 5.44902 65.1074C-1.88449 41.5699 14.4994 19.0183 27.9202 1.56641C28.6411 0.625793 27.2862 -0.561638 26.5419 0.358501C13.4588 16.4098 -0.221091 34.5242 0.896608 56.5659C1.8218 74.6941 14.221 87.9401 30.4121 94.2058C37.7076 97.0203 45.3454 98.5003 53.0334 98.8449C47.8679 117.532 49.2961 137.487 60.7729 155.283C87.7615 197.081 139.616 201.147 184.786 201.155L174.332 206.827C172.119 208.033 174.345 211.287 176.537 210.105C182.06 207.125 187.582 204.122 193.084 201.144C193.346 201.147 195.161 199.887 195.423 199.868C197.08 198.548 193.084 201.144 195.528 199.81C196.688 199.192 197.846 198.552 199.006 197.935C200.397 197.167 200.007 195.087 198.804 194.488ZM60.8213 88.0427C67.6894 72.648 78.8538 59.1566 92.1207 49.0388C98.8475 43.9065 106.334 39.2953 114.188 36.1439C117.295 34.8947 120.798 33.6609 124.168 33.635C134.365 33.5511 136.354 42.9911 132.638 51.031C120.47 77.4222 86.8639 93.9837 58.0983 94.9666C58.8971 92.6666 59.783 90.3603 60.8213 88.0427Z" fill="currentColor"></path>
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
                            <a class="badge border fw-semibold text-primary bg-white" href="{{route('front.blog')}}">Events</a>
                        </div>
                        <!-- end /. meta info -->
                        <!-- start title -->
                        <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a href="{{route('front.blog')}}">Justyfood: Die Revolution des Containerns - Legal, Digital und für Alle!</a></h2>
                        <!-- end /. title -->
                        <p class="mb-0">Containern – ein Begriff, der polarisiert. Für die einen ist es ein Akt des Widerstands gegen die Wegwerfgesellschaft, für die anderen schlicht Diebstahl. Doch was steckt wirklich dahinter? Und wie kann man Lebensmittel retten, ohne mit dem Gesetz in Konflikt zu geraten? Die Antwort lautet: Justyfood – die digitale und legale Form des Containerns.</p>
                    </div>
                    <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                        <!-- start image thumb -->
                        <a href="{{route('front.blog')}}" class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img src="{{asset('front/assets/images/blog.jpeg')}}" alt="" height="300" width="300" class="image-zoom-hover object-fit-cover w-100"></a>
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
                            <a class="badge border fw-semibold text-primary bg-white" href="{{route('front.blog')}}">Events</a>
                        </div>
                        <!-- end /. meta info -->
                        <!-- start title -->
                        <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a href="{{route('front.blog')}}">"Mindestens haltbar bis..." - und oft viel länger!</a></h2>
                        <!-- end /. title -->
                        <p>Das Mindesthaltbarkeitsdatum (MHD) sorgt oft für Verwirrung. Viele denken, nach Ablauf des MHD seien Lebensmittel automatisch verdorben und landen im Müll. Dabei ist das MHD kein Verfallsdatum, sondern ein Qualitätsversprechen des Herstellers.</p>
                    </div>
                    <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                        <!-- start image thumb -->
                        <a href="{{route('front.blog')}}" class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img src="{{asset('front/assets/images/blog2.jpeg')}}" alt="" height="300" width="300" class="image-zoom-hover object-fit-cover w-100"></a>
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
                            <a class="badge border fw-semibold text-primary bg-white" href="{{route('front.blog')}}">Events</a>
                        </div>
                        <!-- end /. meta info -->
                        <!-- start title -->
                        <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a href="{{route('front.blog')}}">"Zu verbrauchen bis..." - Hier ist Vorsicht geboten!</a></h2>
                        <!-- end /. title -->
                        <p>Während das Mindesthaltbarkeitsdatum (MHD) oft für Verwirrung sorgt, ist das Verbrauchsdatum eine viel ernstere Angelegenheit.  Es findet sich auf besonders leicht verderblichen Lebensmitteln, die nach kurzer Zeit eine unmittelbare Gesundheitsgefahr darstellen können.</p>
                    </div>
                    <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                        <!-- start image thumb -->
                        <a href="{{route('front.blog')}}" class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img src="{{asset('front/assets/images/blog3.jpeg')}}" alt="" height="300" width="300" class="image-zoom-hover object-fit-cover w-100"></a>
                        <!-- end /. image thumb -->
                    </div>
                </div>
                <!-- end /. blog list card -->
                <!-- start blog list card -->
                <div class="blog-list-card border-0 card d-md-flex flex-md-row mb-3 p-4 rounded-4 z-2">
                    <div class="flex-grow-1 p-post me-md-5">
                        <!-- start meta info -->
                        <div class="hstack gap-3 mb-3">
                            <span class="fs-sm small text-muted">29.12.2024</span>
                            <span class="opacity-25">|</span>
                            <a class="badge border fw-semibold text-primary bg-white" href="{{route('front.blog')}}">Events</a>
                        </div>
                        <!-- end /. meta info -->
                        <!-- start title -->
                        <h2 class="fw-semibold news-title overflow-hidden text-capitalize"><a href="{{route('front.blog')}}">Zero Waste: Mit kleinen Schritten zum großen Ziel</a></h2>
                        <!-- end /. title -->
                        <p>Zero Waste – ein Leben ohne Müll. Klingt erstmal radikal, oder?  Doch keine Sorge,  es geht nicht darum, von heute auf morgen perfekt zu sein.  Zero Waste ist ein Prozess,  eine Reise zu einem nachhaltigeren Lebensstil. Mit kleinen Schritten und bewussten Entscheidungen kannst auch du deinen Alltag müllfreier gestalten und einen Beitrag zum Umweltschutz leisten.</p>
                    </div>
                    <div class="flex-shrink-0 img-wrapper mt-4 mt-md-0">
                        <!-- start image thumb -->
                        <a href="{{route('front.blog')}}" class="thumb position-relative d-block overflow-hidden position-relative rounded-4"><img src="{{asset('front/assets/images/blog4.jpeg')}}" alt="" height="300" width="300" class="image-zoom-hover object-fit-cover w-100"></a>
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
                        <h2 class="display-6 fw-semibold mb-3 section-header__title text-capitalize">Sehen Sie, was unsere Kunden
                            über uns sagen</h2>
                        <!-- end /. title -->
                        <!-- start description -->
                        <div class="sub-title fs-16">Unsere Kunden lieben die Qualität und Frische unserer Produkte. <span
                                class="text-primary fw-semibold">Finden Sie heraus, warum.</span></div>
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
                            <div class="fs-3 text-center">"Die Frische und der Geschmack der Speisen sind unübertroffen. Jeder Bissen
                                ist voller Geschmack, und ich kann mich immer darauf verlassen, die beste Qualität zu bekommen. Es ist, als hätte man ein
                                Fünf-Sterne-Menü zu Hause jedes Mal! Sehr empfehlenswert!"</div>
                            <div class="text-center mt-4 fw-semibold">JULIA, ZUFRIEDENE KUNDIN</div>
                        </div>

                        <!-- Testimonial Item 2 -->
                        <div class="testimonial-item">
                            <div class="text-center mb-3">
                                <img src="assets/images/quote-white.svg" alt="" class="m-auto w-auto">
                            </div>
                            <div class="fs-3 text-center">"Ich habe schon so viele Lebensmittelanbieter ausprobiert, aber nichts ist vergleichbar mit der
                                Vielfalt und Qualität hier. Die Zutaten sind frisch, und die Mahlzeiten werden immer pünktlich geliefert.
                                Das ist jetzt meine erste Wahl für alle meine Mahlzeiten!"</div>
                            <div class="text-center mt-4 fw-semibold">TOM, TREUER KUNDE</div>
                        </div>

                        <!-- Testimonial Item 3 -->
                        <div class="testimonial-item">
                            <div class="text-center mb-3">
                                <img src="assets/images/quote-white.svg" alt="" class="m-auto w-auto">
                            </div>
                            <div class="fs-3 text-center">"Ich liebe den Service! Das Essen ist köstlich und perfekt
                                für meinen vollen Terminkalender. Außerdem gibt mir das Wissen, dass es mit Sorgfalt und hochwertigen Zutaten zubereitet wird,
                                ein gutes Gefühl bei jeder Mahlzeit, die ich bestelle." </div>
                            <div class="text-center mt-4 fw-semibold">SARAH, ZUFRIEDENE KUNDIN</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end /. testimonial -->

@endsection
