<!-- Optional JavaScript -->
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
<script src="{{ asset('front/assets/plugins/select2/select2.min.js') }}"></script>
<script src="{{ asset('front/assets/js/script.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script><!-- Custom script for this template -->

<script>
    $(".updateWishlist").click(function() {
        var product_id = $(this).data('pro_id'); // Get product ID from the button's data attribute

        $.ajax({
            type: 'post',
            url: '/update-wish-list', // The route for updating the wishlist
            data: {
                "_token": "{{ csrf_token() }}",
                'product_id': product_id
            },
            success: function(resp) {
                if (resp.action == 'add') {
                    // Update the heart icon to filled when added to wishlist
                    $('a[data-pro_id=' + product_id + '] i').removeClass('fa-regular fa-heart')
                        .addClass('fa-solid fa-heart');
                    toastr["success"]("Product added to wishlist");
                } else if (resp.action == 'remove') {
                    // Update the heart icon to empty when removed from wishlist
                    $('a[data-pro_id=' + product_id + '] i').removeClass('fa-solid fa-heart')
                        .addClass('fa-regular fa-heart');
                    toastr["error"]("Product removed from wishlist");
                }

                // Dynamically update the wishlist count
                updateWishlistCount();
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



    $(document).ready(function () {

        let finalPrice = null; // Global variable to store the final price after applying the coupon
        let appliedCoupon = ""; // Variable to store the currently applied coupon code
        const originalPrice = parseFloat($("#price").text()); // Store the original product price

        // Toggle the coupon input box
        $("#apply-coupon-link").click(function () {
            $("#apply-coupon-link").hide(); // Hide the "Apply Coupon" link
            $("#coupon-box").slideDown(); // Show the input box
        });

        // Handle coupon code input
        $("#coupon-code").on("blur", function () {
            const couponCode = $(this).val().trim();

            if (couponCode === "") {
                $("#coupon-message").text("Please enter a coupon code").css("color", "red");
                return;
            }

            if (couponCode === appliedCoupon) {
                $("#coupon-message").text("Coupon already applied!").css("color", "green");
                return;
            }

            // AJAX request to validate the coupon
            $.ajax({
                type: "POST",
                url: "/apply-coupon",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "coupon_code": couponCode,
                    "product_price": originalPrice // Always send the original price
                },
                success: function (response) {
                    if (response.valid) {
                        // Update the price and store the applied coupon
                        finalPrice = response.discounted_price; // Update the final price with the new discount
                        appliedCoupon = couponCode; // Update the applied coupon code
                        $("#price").text(response.discounted_price.toFixed(2)); // Display the new discounted price
                        // Style the input box and display success message
                        $("#coupon-code").css("border-color", "green");
                        $("#coupon-message").text(response.message).css("color", "green");
                    } else {
                        // Invalid coupon - reset price and show error
                        finalPrice = originalPrice; // Revert to original price
                        appliedCoupon = ""; // Clear the applied coupon code
                        $("#price").text(originalPrice.toFixed(2)); // Reset the price to original
                        $("#coupon-code").css("border-color", "red");
                        $("#coupon-message").text(response.message).css("color", "red");
                    }
                },
                error: function () {
                    alert("An error occurred while validating the coupon.");
                }
            });
        });

        // Handle "Buy Now" button click
        $("#buy-now").click(function () {
            const couponCode = $("#coupon-code").val().trim(); // Get the coupon code if entered
            const priceToUse = finalPrice !== null ? finalPrice : originalPrice;

            // Show loading indicator
            $("#loading-indicator").show();

            // AJAX request to check if user is authenticated
            $.ajax({
                type: "GET",
                url: "/check-auth", // A route to check if the user is authenticated
                success: function (response) {
                    if (!response.authenticated) {
                        // Redirect to login if not authenticated
                        window.location.href = "/login";
                    } else {
                        // Proceed to initiate payment
                        initiatePayment(priceToUse, couponCode);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("Error checking authentication:", xhr.responseText);
                    alert("Error checking authentication. Please try again.");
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
                success: function (response) {
                    // Redirect to Mollie payment page
                    window.location.href = response.payment_url;
                },
                error: function (xhr, status, error) {
                    console.error("Error initiating payment:", xhr.responseText);
                    alert("Error processing the payment. Please try again.");
                    // Hide loading indicator in case of an error
                    $("#loading-indicator").hide();
                }
            });
        }

    });

</script>
