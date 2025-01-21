
<script src="{{asset('assets/js/bundle.js')}}"></script>
<script src="{{asset('assets/js/scripts.js')}}"></script>
<script src="{{asset('assets/js/charts/chart-ecommerce.js?ver=3.0.0')}}"></script>
<script src="{{asset('assets/js/libs/editors/summernote.js?ver=2.2.0')}}"></script>
<script src="{{asset('assets/js/editors.js?ver=2.2.0')}}"></script>
<script src="{{ asset('front/dashboard/assets/plugins/apexcharts/apexcharts.min.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="http://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{asset('assets/js/dark-mode-switch.js')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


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
                 url: '/admin/toggle-theme',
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

    $(document).ready(function() {
        $("#my_summernote").summernote({
            height: 200
        });
        $('.dropdown-toggle').dropdown();
    });

    $( function() {
        $( "#datepicker" ).datepicker({
            minDate:0,
            dateFormat:'dd-mm-yy'
        });

    } );

    $( function() {
        $( "#daily_report" ).datepicker({
            dateFormat:'dd/mm/yy'
        });

    } );

    $( function() {
        $( "#campaignStartDatepicker" ).datepicker({
            minDate:0,
            dateFormat:'mm-dd-yy'
        });

    } );
    $( function() {
        $( "#campaignEndDatepicker" ).datepicker({
            minDate:0,
            dateFormat:'mm-dd-yy'
        });

    } );


//     $('#user_id').on('change',function (e) {
//         console.log(e);
//
//         var user_id = e.target.value;
//
// //ajax
//         $.get('/ajax-userList?user_id' + user_id , function (data) {
// //success data
//             console.log(data);
//         });
//
//     });

    $(document).ready(function () {
        $('select[name="vendor_id"]').on('change',function () {
            var vendor_id = $(this).val();
            if(vendor_id){
                $.ajax({
                    url: "{{url('/get/user-list/')}}/" + vendor_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#brand_id").empty();
                        $.each(data,function (key,value) {
                            $("#brand_id").append('<option value="'+value.id+'">'+value.brand_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).ready(function () {
        $('select[name="category_id"]').on('change',function () {
            var category_id = $(this).val();
            if(category_id){
                $.ajax({
                    url: "{{url('/get/parent_sub_cat-list/')}}/" + category_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#parent_sub_cat").empty();
                        $.each(data,function (key,value) {
                            $("#parent_sub_cat").append('<option value="'+value.id+'">'+value.sub_cat_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).ready(function () {
        $('select[name="parent_sub_cat"]').on('change',function () {
            var parent_sub_cat_id = $(this).val();
            if(parent_sub_cat_id){
                $.ajax({
                    url: "{{url('/get/child_sub_cat-list/')}}/" + parent_sub_cat_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#child_sub_cat").empty();
                        $.each(data,function (key,value) {
                            $("#child_sub_cat").append('<option value="'+value.id+'">'+value.child_sub_cat_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).on('change', '.toggle-status', function () {
        const paymentId = $(this).data('id');
        const status = $(this).is(':checked') ? 'Approved' : 'Unapproved';

        $.ajax({
            url: "{{ route('admin.payment.toggleStatus') }}",
            method: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                id: paymentId,
                status: status,
            },
            success: function (response) {
                alert(response.message);
                location.reload(); // Reload the page to reflect changes
            },
            error: function (response) {
                alert(response.responseJSON.message); // Display the error message
                $(this).prop('checked', !$(this).is(':checked')); // Revert the checkbox state
            }.bind(this) // Ensure `this` refers to the checkbox
        });
    });


</script>



