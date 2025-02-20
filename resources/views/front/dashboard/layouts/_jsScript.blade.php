<!-- Global script(used by all pages) -->
<script src="{{ asset('front/dashboard/assets/plugins/jQuery/jquery.min.js') }}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/metisMenu/metisMenu.min.js') }}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<!-- Third Party Scripts(used by this page) -->
{{-- <script src="{{ asset('front/dashboard/assets/plugins/toastr/toastr.min.js') }}"></script> --}}
<script src="{{ asset('front/dashboard/assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/datatables/dataTables.bootstrap5.min.js') }}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/jquery.counterup/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/jquery.counterup/jquery.counterup.min.js') }}"></script>
<!-- Page Scripts(used by all page) -->
<script src="{{ asset('front/dashboard/assets/dist/js/app.min.js') }}"></script>
<!-- Page Active Scripts(used by this page) -->
<script src="{{ asset('front/dashboard/assets/dist/js/dashboard.js') }}"></script>

<script
    src="{{ asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.ui.widget.js') }}">
</script>
<script
    src="{{ asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fileupload.js') }}">
</script>
<script
    src="{{ asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.iframe-transport.js') }}">
</script>
<script
    src="{{ asset('front/dashboard/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fancy-fileupload.js') }}">
</script>
<script src="{{ asset('front/dashboard/assets/dist/js/messenger.active.js') }}"></script>


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<!-- Magnific Popup core JS file -->
{{-- <script src="{{ asset('front/assets/magnific-popup/jquery.magnific-popup.js') }}"></script> --}}

<script>
$(document).ready(function() {
    // Initial Theme Check on Page Load
    const htmlElement = $('html');
    if (htmlElement.hasClass('dark')) {
        updateLogo(true);
    } else {
        updateLogo(false);
    }

    // Attach click handler to a parent container (e.g., the body or a nav)
    $("body").on("click", ".dark-button", function(e) {
        e.preventDefault(); // Prevent link navigation

        const button = $(this) // Store the button
        const currentTheme = $('html').hasClass('dark') ? 'dark' : 'light';
        const csrfToken = $('meta[name="csrf-token"]').attr('content'); // Get csrf token

        $.ajax({
            url: '/front/toggle-theme',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ current_theme: currentTheme, _token: csrfToken }),
            dataType: 'json',
            beforeSend: function() {
                // Disable the button during the request
                button.prop('disabled', true);
             },
            success: function(response) {
                if (response && response.new_theme) {
                    localStorage.setItem('theme', response.new_theme);
                    // Use a setTimeout to allow the DOM to update the 'html' class
                    setTimeout(() => {
                        if ($('html').hasClass('dark')) {
                            updateLogo(true);
                        } else {
                            updateLogo(false);
                        }
                       //Enable the button after request has finished
                        button.prop('disabled', false);
                    }, 0); // Timeout 0 is used to force it into the next event loop
                } else {
                    console.error("Invalid response from server.");
                     //Enable the button after request has finished
                    button.prop('disabled', false);
                }
                reflow();
            },
            error: function(xhr, status, error) {
                console.error("AJAX request failed:", status, error);
                 //Enable the button after request has finished
                button.prop('disabled', false);
            }
        });
    });

    function updateLogo(isDarkMode) {
        const logoContainer = $('.logo-container');
        const logoDark = logoContainer.find('.logo-dark');
        const logoWhite = logoContainer.find('.logo-white');
        if (isDarkMode) {
            logoDark.addClass("d-none");
            logoWhite.removeClass("d-none");
        } else {
            logoDark.removeClass("d-none");
            logoWhite.addClass("d-none");
        }
    }

    // Helper function to trigger reflow
    function reflow() {
        const body = $("body")[0];
        void body.offsetWidth;
    }
});
</script>
<script>
    @if (session('success'))
        toastr.options = {
            closeButton: true,
            progressBar: true,
            showMethod: 'slideDown',
            timeOut: 5000
        };
        toastr.success("{{ session('success') }}", "Success");
    @endif

    @if (session('error'))
        toastr.options = {
            closeButton: true,
            progressBar: true,
            showMethod: 'slideDown',
            timeOut: 5000
        };
        toastr.error("{{ session('error') }}", "Error");
    @endif
</script>
<!-- Page Scripts(used by all page) -->
{{-- <script>
    /*-------------------------------------------
        Toastr
    --------------------------------------------- */
    setTimeout(function () {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            showMethod: 'slideDown',
            timeOut: 5000
        };
        toastr.success('Online food market', 'Welcome to JustyFood');
    }, 500);
</script> --}}

<script type="text/javascript">
    $(document).ready(function() {
        // Pre-fill values if they exist
        var oldZipcode = "{{ old('zipcode', $product->zipcode ?? '') }}";
        var oldLocationName = "{{ old('location_name', $product->location_name ?? '') }}";
        var oldCustomAddress = "{{ old('custom_address', $product->custom_address ?? '') }}";
        var customCheckboxChecked = "{{ old('customCheckforadress') ? 'true' : 'false' }}";

        // Pre-fill zipcode
        if (oldZipcode) {
            $('#zipcode').val(oldZipcode).trigger('input');
        }

        // Pre-fill custom address if available
        if (oldCustomAddress) {
            $('#custom_address').val(oldCustomAddress).prop('disabled', customCheckboxChecked !== 'true');
        }

        // Pre-fill location name or handle multiple select options
        if (oldLocationName) {
            $('#location_name').addClass('d-none'); // Hide input
            $('#location_select_wrapper').removeClass('d-none'); // Show select

            // Populate the select box with location based on zipcode
            $.ajax({
                url: "{{ route('get.locations') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    zipcode: oldZipcode,
                },
                success: function(response) {
                    if (response.status === 'multiple') {
                        // Populate select box with multiple locations
                        $('#location_select').html(
                            '<option selected disabled>Select a location</option>');
                        $.each(response.locations, function(index, location) {
                            $('#location_select').append(
                                `<option value="${location.name}">${location.name}</option>`
                            );
                        });

                        // Pre-select the old value
                        $('#location_select').val(oldLocationName);
                    } else if (response.status === 'single') {
                        // If only one location, revert to input
                        $('#location_name').val(response.location).removeClass('d-none');
                        $('#location_select_wrapper').addClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                },
            });
        }

        // Handle dynamic updates on Zipcode input
        $('#zipcode').on('input', function() {
            var zipcode = $(this).val();

            // Reset fields
            $('#location_name').val('').removeClass('d-none');
            $('#location_select_wrapper').addClass('d-none');
            $('#location_select').html('');

            if (zipcode) {
                $.ajax({
                    url: "{{ route('get.locations') }}", // Adjust to your backend logic
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        zipcode: zipcode
                    },
                    success: function(response) {
                        if (response.status === 'single') {
                            // Show single location in input field
                            $('#location_name').val(response.location).removeClass(
                                'd-none');
                            $('#location_select_wrapper').addClass('d-none');
                            $('#error-message')
                                .remove(); // Remove error message if locations are found
                        } else if (response.status === 'multiple') {
                            // Hide input field and show select box
                            $('#location_name').addClass('d-none');
                            $('#location_select_wrapper').removeClass('d-none');

                            // Populate select box with multiple locations
                            $('#location_select').append(
                                '<option selected disabled>Select a location</option>');
                            $.each(response.locations, function(index, location) {
                                $('#location_select').append(
                                    `<option value="${location.name}">${location.name}</option>`
                                );
                            });

                            // Set the old value in the select box, if available
                            var oldLocationName =
                                "{{ old('location_name', $product->location_name ?? '') }}";
                            if (oldLocationName) {
                                $('#location_select').val(oldLocationName);
                            }
                            $('#error-message')
                                .remove(); // Remove error message if locations are found
                        } else {
                            // Show error message under location select box
                            if ($('#error-message').length === 0) {
                                $('#location_select_wrapper').after(
                                    `<div id="error-message" class="text-danger">${response.message}</div>`
                                );
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });

        // Checkbox for enabling/disabling custom address
        const customCheckbox = document.getElementById('customCheckforadress');
        const customAddressField = document.getElementById('custom_address');

        // Disable by default
        customAddressField.disabled = !customCheckbox.checked;

        // Listen for checkbox changes
        customCheckbox.addEventListener('change', function() {
            customAddressField.disabled = !customCheckbox.checked;
        });


        // Category change handler for dynamic Subcategory and Child Subcategory
        $('select[name="category_id"]').on('change', function() {
            var category_id = $(this).val();
            if (category_id) {
                $.ajax({
                    url: "{{ url('/vendor/get/parent_sub_cat-list/') }}/" + category_id,
                    type: "get",
                    dataType: "json",
                    success: function(data) {
                        $("#parentSubCategorySelect").empty().removeAttr('disabled');
                        $("#parentSubCategorySelect").append(
                            '<option value="" selected disabled>Unterkategorie auswählen</option>'
                        );
                        $.each(data, function(key, value) {
                            $("#parentSubCategorySelect").append('<option value="' +
                                value.id + '">' + value.sub_cat_name +
                                '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                alert('No category selected');
            }
        });

        // Parent Subcategory change handler for Child Subcategory
        $('select[name="parent_sub_cat"]').on('change', function() {
            var parent_sub_cat_id = $(this).val();
            if (parent_sub_cat_id) {
                $.ajax({
                    url: "{{ url('/vendor/get/child_sub_cat-list/') }}/" + parent_sub_cat_id,
                    type: "get",
                    dataType: "json",
                    success: function(data) {
                        $("#childSubCategorySelect").empty().removeAttr('disabled');
                        $("#childSubCategorySelect").append(
                            '<option value="" selected disabled>Wählen Sie die untergeordnete Unterkategorie aus</option>'
                        );
                        $.each(data, function(key, value) {
                            $("#childSubCategorySelect").append('<option value="' +
                                value.id + '">' + value.child_sub_cat_name +
                                '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            } else {
                alert('No subcategory selected');
            }
        });

    });

    $(document).on('click', '.remove-wishlist-item', function() {
        let wishlistId = $(this).data('id');

        $.ajax({
            url: `/wishlist/remove/${wishlistId}`,
            type: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                alert('Item removed from wishlist');
                location.reload();
            },
            error: function(error) {
                alert('Error removing item');
            }
        });
    });

    $('#headerImage').on('change', function() {
        var formData = new FormData();
        formData.append('header_image', this.files[0]);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content')); // Add the CSRF token

        $.ajax({
            url: '{{ route('user.upload.header.image') }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    const timestamp = new Date().getTime();
                    $('.profile-cover-img').attr('src', '/images/user-header-image/' + response
                        .file + '?t=' + timestamp);
                } else {
                    alert(response.message);
                }
            },
            error: function(xhr) {
                console.error(xhr.responseText);
                alert('An error occurred.');
            }
        });
    });

</script>



