<!-- Optional JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('front/assets/plugins/jQuery/jquery.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/aos/aos.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/macy/macy.js') }}"></script>
<script src="{{ asset('front/assets/plugins/simple-parallax/simpleParallax.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/OwlCarousel2/owl.carousel.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/theia-sticky-sidebar/ResizeSensor.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/waypoints/jquery.waypoints.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/counter-up/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.ui.widget.js') }}">
</script>
<script src="{{ asset('front/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fileupload.js') }}">
</script>
<script
    src="{{ asset('front/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.iframe-transport.js') }}">
</script>
<script
    src="{{ asset('front/assets/plugins/jquery-fancyfileuploader/fancy-file-uploader/jquery.fancy-fileupload.js') }}">
</script>
<script src="{{ asset('front/assets/plugins/ion.rangeSlider/ion.rangeSlider.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('front/assets/plugins/select2/select2.js') }}"></script>
<script src="{{ asset('front/assets/js/script.js') }}"></script>

<script src="{{ asset('front/dashboard/assets/plugins/toastr/toastr.min.js') }}"></script>

{{-- <script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script><!-- Custom script for this template --> --}}

<!-- Magnific Popup core JS file -->
<script src="{{ asset('front/assets/magnific-popup/jquery.magnific-popup.js') }}"></script>
<script src="{{ asset('vendor/flasher/flasher.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>


{{-- <!-- Bootstrap 5 and jQuery modal js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> --}}
<!-- Time picker js code -->
<script>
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


<style>
    .text-success {
        color: green !important;
    }

    .text-danger {
        color: red !important;
    }
</style>

<script>
    $(document).ready(function() {
        const $passwordField = $('#password');
        const $confirmPasswordField = $('#confirmPassword');
        const $submitButton = $('#submitButton');
        const $passwordMatch = $('#passwordMatch');

        const $indicators = {
            uppercase: $('#uppercase'),
            lowercase: $('#lowercase'),
            number: $('#number'),
            special: $('#special'),
            length: $('#length'),
        };

        // Hide the password match message initially
        $passwordMatch.hide();

        function validatePassword() {
            const value = $passwordField.val();

            // Check for each requirement and update the UI
            $indicators.uppercase.toggleClass('text-success', /[A-Z]/.test(value));
            $indicators.uppercase.toggleClass('text-danger', !/[A-Z]/.test(value));

            $indicators.lowercase.toggleClass('text-success', /[a-z]/.test(value));
            $indicators.lowercase.toggleClass('text-danger', !/[a-z]/.test(value));

            $indicators.number.toggleClass('text-success', /[0-9]/.test(value));
            $indicators.number.toggleClass('text-danger', !/[0-9]/.test(value));

            $indicators.special.toggleClass('text-success', /[@$!%*?&#]/.test(value));
            $indicators.special.toggleClass('text-danger', !/[@$!%*?&#]/.test(value));

            $indicators.length.toggleClass('text-success', value.length >= 8);
            $indicators.length.toggleClass('text-danger', value.length < 8);

            validateConfirmationPassword(); // Validate confirm password whenever main password changes
        }

        function validateConfirmationPassword() {
            const passwordValue = $passwordField.val();
            const confirmPasswordValue = $confirmPasswordField.val();

            if (confirmPasswordValue === '') {
                // Nachricht ausblenden, wenn das Bestätigungspasswort leer ist
                $passwordMatch.hide();
            } else if (passwordValue === confirmPasswordValue) {
                // Wenn die Passwörter übereinstimmen
                $passwordMatch.text('Passwörter stimmen überein').removeClass('text-danger').addClass(
                    'text-success').show();
            } else {
                // Wenn die Passwörter nicht übereinstimmen
                $passwordMatch.text('Passwörter stimmen nicht überein').removeClass('text-success').addClass(
                    'text-danger').show();
            }

            // Enable the submit button only if both the main password is valid and passwords match
            const isValidPassword =
                /[A-Z]/.test(passwordValue) &&
                /[a-z]/.test(passwordValue) &&
                /[0-9]/.test(passwordValue) &&
                /[@$!%*?&#]/.test(passwordValue) &&
                passwordValue.length >= 8;

            $submitButton.prop('disabled', !(isValidPassword && passwordValue === confirmPasswordValue));
        }

        // Bind events to validate password and confirmation password in real-time
        $passwordField.on('input', validatePassword);
        $confirmPasswordField.on('input', validateConfirmationPassword);
    });
</script>


<script>
    $(".updateWishlist").click(function() {
   var product_id = $(this).data('pro_id');

   $.ajax({
       type: 'post',
       url: '/update-wish-list',
       data: {
           "_token": "{{ csrf_token() }}",
           'product_id': product_id
       },
       success: function(resp) {
         if (resp.action == 'add') {
             $('a[data-pro_id=' + product_id + '] i').removeClass('fa-regular fa-heart')
                 .addClass('fa-solid fa-heart');
         } else if (resp.action == 'remove') {
             $('a[data-pro_id=' + product_id + '] i').removeClass('fa-solid fa-heart')
                 .addClass('fa-regular fa-heart');
         } else if (resp.action == 'error') {
              console.error('Error updating wishlist');
         }

         if (resp.status === true && resp.message) {
              if(resp.type === 'success'){
                 flasher.success(resp.message);
              }
             if(resp.type === 'error'){
               flasher.error(resp.message);
              }

         }

         if(resp.status === true){
            // Dynamically update the wishlist count
             updateWishlistCount();
         }

       },
       error: function() {
           alert('Error in wishlist operation');
       }
   });
});

    function updateWishlistCount() {
        $.ajax({
            type: 'get',
            url: '/wishlist-count', // Route to fetch the wishlist count
            success: function(resp) {
                // Update the wishlist count badge dynamically
                $(".wishlist-count").text(resp.count);
            },
            error: function() {
                console.error('Failed to fetch wishlist count');
            }
        });
    }



    $(document).ready(function() {
         let finalPrice = null; // Global variable to store the final price after applying the coupon
         let appliedCoupon = ""; // Variable to store the currently applied coupon code
         const originalPrice = parseFloat($("#price").text()); // Store the original product price
         const productId = "{{ isset($product) ? $product->id : null }}"; // Get the product ID from the Blade template
         if (productId) {
             // Product-specific logic here
             // Toggle the coupon input box
             $("#apply-coupon-link").click(function() {
                 $("#apply-coupon-link").hide(); // Hide the "Apply Coupon" link
                 $("#coupon-box").slideDown(); // Show the input box
             });

             // Handle coupon code input
             $("#coupon-code").on("blur keyup", function(event) {
                 // Check if Enter key is pressed (key code 13) or if input field lost focus
                 if (event.type === "keyup" && event.keyCode !== 13) return; // Ignore non-Enter key presses

                 const couponCode = $(this).val().trim();

                 if (couponCode === "") {
                     flasher.error("Geben Sie einen Gutscheincode ein");
                     return;
                 }

                 if (couponCode === appliedCoupon) {
                     flasher.error("Gutschein bereits eingelöst!");
                     return;
                 }

                 // AJAX request to validate the coupon
                 $.ajax({
                     type: "POST",
                     url: "/apply-coupon",
                     data: {
                         "_token": "{{ csrf_token() }}",
                         "coupon_code": couponCode,
                         "product_price": originalPrice, // Always send the original price
                         "product_id": productId // Send the product ID
                     },
                     success: function(response) {
                         if (response.valid) {
                             // Update the price and store the applied coupon
                             finalPrice = response.discounted_price; // Update the final price with the new discount
                             appliedCoupon = couponCode; // Update the applied coupon code
                             $("#price").text(response.discounted_price.toFixed(2)); // Display the new discounted price
                             flasher.success(response.message); // Show success message using Flasher
                         } else {
                             // Invalid coupon - reset price and show error
                             finalPrice = originalPrice; // Revert to original price
                             appliedCoupon = ""; // Clear the applied coupon code
                             $("#price").text(originalPrice.toFixed(2)); // Reset the price to original
                             flasher.error(response.message); // Show error message using Flasher
                         }
                     },
                     error: function() {
                         flasher.error("Bei der Validierung des Coupons ist ein Fehler aufgetreten."); //Display error message using Flasher
                     }
                 });
             });

             // Handle "Buy Now" button click
             $("#buy-now").click(function() {
                 const couponCode = $("#coupon-code").val().trim(); // Get the coupon code if entered
                 const priceToUse = finalPrice !== null ? finalPrice : originalPrice;

                 // Show loading indicator
                 $("#loading-indicator").show();

                 // AJAX request to check if user is authenticated
                 $.ajax({
                     type: "GET",
                     url: "/check-auth", // A route to check if the user is authenticated
                     success: function(response) {
                         if (!response.authenticated) {
                             // Redirect to login if not authenticated
                             window.location.href = "/login";
                         } else {
                             // Proceed to initiate payment
                             initiatePayment(priceToUse, couponCode);
                         }
                     },
                     error: function(xhr, status, error) {
                         console.error("Error checking authentication:", xhr.responseText);
                         flasher.error("Fehler bei der Überprüfung der Authentifizierung. Bitte versuchen Sie es erneut."); // Show error message using Flasher
                         // Hide loading indicator in case of an error
                         $("#loading-indicator").hide();
                     }
                 });
             });

             // Function to initiate payment
             function initiatePayment(price, couponCode) {
                 const vendorId = $("#vendor-id").val(); // Dynamically fetch vendor ID

                 $.ajax({
                     type: "POST",
                     url: "/initiate-payment",
                     data: {
                         "_token": "{{ csrf_token() }}",
                         "price": price,
                         "coupon_code": couponCode,
                         "vendor_id": vendorId // Pass vendor ID
                     },
                     success: function(response) {
                         // Redirect to Mollie payment page
                         window.location.href = response.payment_url;
                     },
                     error: function(xhr, status, error) {
                         console.error("Error initiating payment:", xhr.responseText);
                         flasher.error("Fehler bei der Verarbeitung der Zahlung. Bitte versuchen Sie es erneut."); // Show error message using Flasher
                         // Hide loading indicator in case of an error
                         $("#loading-indicator").hide();
                     }
                 });
             }
         } else {
             console.log("Product ID is not available.");
         }
     });
</script>

<!-- add listing javascript -->
<script>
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
                            '<option selected disabled>Wählen Sie einen Standort aus</option>');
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

        customCheckbox.addEventListener('change', function() {
            if (customCheckbox.checked) {
                customAddressField.disabled = false;
            } else {
                customAddressField.disabled = true;
            }
        });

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
                                $('#parentSubCategorySelect').val(oldParentSubCatId).trigger(
                                    'change');
                                oldValuesApplied.parentSubCat = true; // Prevent re-application
                            } else if (selectedParentSubCatId) {
                                $('#parentSubCategorySelect').val(selectedParentSubCatId).trigger(
                                    'change');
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
                '<option value="" selected disabled>Unterkategorie auswählen</option>');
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
