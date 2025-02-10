{{-- <script src="{{ asset('assets/js/bundle.js?ver=3.0.0') }}"></script>
<script src="{{ asset('assets/js/scripts.js?ver=3.0.0') }}"></script>
<script src="{{ asset('assets/js/libs/editors/summernote.js') }}"></script>
<script src="{{ asset('assets/js/editors.js?ver=2.2.0') }}"></script>
<script src="{{ asset('assets/js/charts/chart-ecommerce.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.modal/0.9.1/jquery.modal.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="https://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script> --}}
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


<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>
<script src="{{ asset('vendor/flasher/flasher.min.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<!-- Magnific Popup core JS file -->
{{-- <script src="{{ asset('front/assets/magnific-popup/jquery.magnific-popup.js') }}"></script> --}}
<!-- Time picker js code -->
<script>
    $(function () {
            $("#datepicker").datepicker({
                dateFormat: 'dd-mm-yy',  // Set the desired date format
                minDate: 0,           // Prevent selecting past dates
                changeMonth: true,
                changeYear: true,
                yearRange: "2024:2030", // Adjust the year range as needed
                beforeShow: function() {
                    setTimeout(function(){
                        $('.ui-datepicker').css('z-index', 99999999999999);
                    }, 0);
                }
            });
        });

     $(document).ready(function() {
       $('.timepicker').timepicker({
           timeFormat: 'HH:mm',
           interval: 30,
           startTime: '00:00',
           dynamic: false,
           dropdown: true,
           scrollbar: true,
           change: function(time) {  // Add the change event
               if (time) {
                   const hours = String(time.getHours()).padStart(2, '0');
                   const minutes = String(time.getMinutes()).padStart(2, '0');
                   const formattedTime = `${hours}:${minutes}`;
                   $(this).val(formattedTime); // Update the input's value
               } else {
                   $(this).val(''); // Clear the input if time is cleared
               }
           }
       });
   });

</script>
<script>
$(document).ready(function() {
     // Initial Theme Check on Page Load
     const storedTheme = localStorage.getItem('theme');
     if (storedTheme === 'dark') {
         enableDarkMode();
         updateDarkSwitchIcon(true);
          updateLogo(true)
     } else {
         disableDarkMode();
         updateDarkSwitchIcon(false);
          updateLogo(false)
     }

      $(".dark-switch").on("click", function(e) {
          e.preventDefault(); // Prevent link navigation

         const body = $("body");
         const currentTheme = body.hasClass('dark-mode') ? 'dark' : 'light';
         const csrfToken = $('meta[name="csrf-token"]').attr('content'); // Get csrf token


         $.ajax({
             url: '/toggle-theme',
             type: 'POST',
             contentType: 'application/json',
             data: JSON.stringify({ current_theme: currentTheme,  _token: csrfToken }), // Include CSRF token
             dataType: 'json',  // Expect JSON response
             success: function(response) {
                  if (response && response.new_theme) {

                     localStorage.setItem('theme', response.new_theme);
                     if(response.new_theme === 'dark'){
                         enableDarkMode();
                         updateDarkSwitchIcon(true);
                          updateLogo(true)
                     } else {
                         disableDarkMode();
                          updateDarkSwitchIcon(false);
                          updateLogo(false)
                     }

                 } else {
                     console.error("Invalid response from server.");
                 }
                 reflow();
             },
             error: function(xhr, status, error) {
                 console.error("AJAX request failed:", status, error);
             }
         });
      });

     function enableDarkMode() {
         const body = $("body");
         body.removeClass("light-mode").addClass("dark-mode").attr("theme", "dark");
      }

     function disableDarkMode() {
          const body = $("body");
         body.removeClass("dark-mode").addClass("light-mode").attr("theme", "light");
     }

     function updateDarkSwitchIcon(isDarkMode) {
         const icon = $(".dark-switch em");
         if (isDarkMode) {
             icon.removeClass("ni-moon").addClass("ni-sun");
         } else {
              icon.removeClass("ni-sun").addClass("ni-moon");
          }
      }
    function updateLogo(isDarkMode) {
          const logoContainer = $('.logo-container');
         const logoDark = logoContainer.find('.logo-dark');
         const logoWhite = logoContainer.find('.logo-white');
         if(isDarkMode){
             logoDark.addClass("d-none")
              logoWhite.removeClass("d-none")
         } else {
               logoDark.removeClass("d-none")
               logoWhite.addClass("d-none")
         }
     }

      // Helper function to trigger reflow
     function reflow(){
         const body = $("body")[0];
         void body.offsetWidth;
     }
 });
</script>

<script type="text/javascript">
    $(function() {
        $("#report").datepicker({
            dateFormat: 'dd/mm/yy',
        });

    });
    $(document).ready(function() {
        $('#summernote').summernote();
    });

    $(document).ready(function() {
        $(document).on('change', 'select[name="payout_payment_method"]', function() {
            $('.payout-payment-wrapper').addClass('d-none');
            $('#payout-payment-' + $(this).val()).removeClass('d-none');
        });
    });

    $(document).ready(function() {
        $('select[name="vendor_id"]').on('change', function() {
            var vendor_id = $(this).val();
            if (vendor_id) {
                $.ajax({
                    url: "{{ url('/get/user-list/') }}/" + vendor_id,
                    type: "get",
                    dataType: "json",
                    success: function(data) {
                        $("#brand_id").empty();
                        $.each(data, function(key, value) {
                            $("#brand_id").append('<option value="' + value.id +
                                '">' + value.brand_name + '</option>')
                        });
                    },
                });
            } else {
                alert('danger');
            }
        });
    });
</script>


<!-- Product create categories, subcategories, child sub categories javascript -->
<script>
    $(document).ready(function() {
        // Get old values from the server-side blade template
        var oldCategoryId = '{{ old('category_id') }}';
        var oldParentSubCatId = '{{ old('parent_sub_cat') }}';
        var oldChildSubCatId = '{{ old('child_sub_cat') }}';

        // Flags to ensure old values are applied only once
        var oldValuesApplied = {
            parentSubCat: false,
            childSubCat: false
        };

        // Function to populate parent subcategories
        function loadParentSubcategories(category_id, selectedParentSubCatId = null) {
            $("#parentSubCategorySelect").empty().attr('disabled', 'disabled');
            $("#parentSubCategorySelect").append(
                '<option value="" selected disabled>Unterkategorie auswählen</option>');

            if (category_id) {
                $.ajax({
                    url: "{{ url('/vendor/get/parent_sub_cat-list/') }}/" + category_id,
                    type: "get",
                    dataType: "json",
                    success: function(data) {
                        $("#parentSubCategorySelect").removeAttr('disabled');
                        if (data.length > 0) {
                            $.each(data, function(key, value) {
                                $("#parentSubCategorySelect").append(
                                    '<option value="' + value.id + '">' + value
                                    .sub_cat_name + '</option>'
                                );
                            });

                            // Apply old value only once
                            if (!oldValuesApplied.parentSubCat && oldParentSubCatId) {
                                $('#parentSubCategorySelect').val(oldParentSubCatId).trigger('change');
                                oldValuesApplied.parentSubCat = true; // Prevent re-application
                            } else if (selectedParentSubCatId) {
                                $('#parentSubCategorySelect').val(selectedParentSubCatId).trigger('change');
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        }

        // Function to populate child subcategories
        function loadChildSubcategories(parent_sub_cat_id, selectedChildSubCatId = null) {
            $("#childSubCategorySelect").empty().attr('disabled', 'disabled');
            $("#childSubCategorySelect").append(
                '<option value="" selected disabled>Wählen Sie die untergeordnete Unterkategorie aus</option>');

            if (parent_sub_cat_id) {
                $.ajax({
                    url: "{{ url('/vendor/get/child_sub_cat-list/') }}/" + parent_sub_cat_id,
                    type: "get",
                    dataType: "json",
                    success: function(data) {
                        $("#childSubCategorySelect").removeAttr('disabled');
                        if (data.length > 0) {
                            $.each(data, function(key, value) {
                                $("#childSubCategorySelect").append(
                                    '<option value="' + value.id + '">' + value
                                    .child_sub_cat_name + '</option>'
                                );
                            });

                            // Apply old value only once
                            if (!oldValuesApplied.childSubCat && oldChildSubCatId) {
                                $('#childSubCategorySelect').val(oldChildSubCatId);
                                oldValuesApplied.childSubCat = true; // Prevent re-application
                            } else if (selectedChildSubCatId) {
                                $('#childSubCategorySelect').val(selectedChildSubCatId);
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        }

        // Handle category change
        $('select[name="category_id"]').on('change', function() {
            var category_id = $(this).val();

            // Reset parent and child subcategory dropdowns
            $("#parentSubCategorySelect").empty().attr('disabled', 'disabled');
            $("#parentSubCategorySelect").append(
                '<option value="" selected disabled>Select Subcategory</option>');
            $("#childSubCategorySelect").empty().attr('disabled', 'disabled');
            $("#childSubCategorySelect").append(
                '<option value="" selected disabled>Wählen Sie die untergeordnete Unterkategorie aus</option>');

            if (category_id) {
                loadParentSubcategories(category_id);
            }
        });

        // Handle parent subcategory change
        $('select[name="parent_sub_cat"]').on('change', function() {
            var parent_sub_cat_id = $(this).val();

            // Reset child subcategory dropdown
            $("#childSubCategorySelect").empty().attr('disabled', 'disabled');
            $("#childSubCategorySelect").append(
                '<option value="" selected disabled>Wählen Sie die untergeordnete Unterkategorie aus</option>');

            if (parent_sub_cat_id) {
                loadChildSubcategories(parent_sub_cat_id);
            }
        });

        // Trigger category change on page load with old values
        if (oldCategoryId) {
            $('select[name="category_id"]').val(oldCategoryId).trigger('change');
        }

    });
</script>


<script>
    $(document).ready(function() {
        // Check if there's an old value for zipcode
        var oldZipcode = "{{ old('zipcode', $product->zipcode ?? '') }}";
        var oldLocationName = "{{ old('location_name', $product->location_name ?? '') }}";
        var oldCustomAddress = "{{ old('custom_address', $product->custom_address ?? '') }}";
        var customCheckboxChecked = "{{ old('customCheckforadress') ? 'true' : 'false' }}";

        // Pre-fill zipcode
        if (oldZipcode) {
            $('#zipcode').val(oldZipcode).trigger('input'); // Change to 'input' event
        }

        // Pre-fill custom address if available
        if (oldCustomAddress) {
            $('#custom_address').val(oldCustomAddress).prop('disabled', customCheckboxChecked !== 'true');
        }

        // Pre-fill location name or handle multiple select options
        if (oldLocationName) {
            $('#location_name').addClass('d-none'); // Hide input
            $('#location_select_wrapper').removeClass('d-none'); // Show select

            // Populate the select box
            $.ajax({
                url: "{{ route('get.locations') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    zipcode: oldZipcode, // Use old zipcode to fetch locations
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
        } else {
            // Default case: Hide select box, show input field
            $('#location_name').removeClass('d-none');
            $('#location_select_wrapper').addClass('d-none');
        }

        // Checkbox logic
        if (customCheckboxChecked === 'true') {
            $('#customCheckforadress').prop('checked', true);
            $('#custom_address').prop('disabled', false);
        }

        // Zipcode input event (instantly triggers as the user types)
        $('#zipcode').on('input', function() { // Changed 'change' to 'input'
            var zipcode = $(this).val();
            // Reset fields
            $('#location_name').val('').removeClass('d-none');
            $('#location_select_wrapper').addClass('d-none');
            $('#location_select').html('');

            if (zipcode) {
                $.ajax({
                    url: "{{ route('get.locations') }}",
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
                                '<option selected disabled>Wählen Sie einen Standort aus</option>');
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
                            if ($('#error-message').length ===
                                0) { // Only show if message doesn't exist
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

        customCheckbox.addEventListener('change', function() {
            if (customCheckbox.checked) {
                customAddressField.disabled = false;
            } else {
                customAddressField.disabled = true;
            }
        });
    });
</script>

<script>
    $('#headerImage').on('change', function() {
        var formData = new FormData();
        formData.append('header_image', this.files[0]);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content')); // Add the CSRF token

        $.ajax({
            url: '{{ route('vendor.upload.header.image') }}',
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
