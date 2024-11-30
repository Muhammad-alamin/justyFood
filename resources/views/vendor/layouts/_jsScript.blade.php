
<script src="{{asset('assets/js/bundle.js?ver=3.0.0')}}"></script>
<script src="{{asset('assets/js/scripts.js?ver=3.0.0')}}"></script>
<script src="{{asset('assets/js/libs/editors/summernote.js')}}"></script>
<script src="{{asset('assets/js/editors.js?ver=2.2.0')}}"></script>
<script src="{{asset('assets/js/charts/chart-ecommerce.js')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.modal/0.9.1/jquery.modal.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript" >
    $( function() {
        $( "#report" ).datepicker({
            dateFormat:'dd/mm/yy',
        });

    });

    $(document).ready(function() {
        $('#summernote').summernote();
    });

    $(document).ready(function () {
        $(document).on('change', 'select[name="payout_payment_method"]', function () {
        $('.payout-payment-wrapper').addClass('d-none');
        $('#payout-payment-' + $(this).val()).removeClass('d-none');
        });
    });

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
                    url: "{{url('/vendor/get/parent_sub_cat-list/')}}/" + category_id,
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
                    url: "{{url('/vendor/get/child_sub_cat-list/')}}/" + parent_sub_cat_id,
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
</script>


<script>
    $(document).ready(function () {
        $('#zipcode').on('change', function () {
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
                    success: function (response) {
                        if (response.status === 'single') {
                            // Show single location in input field
                            $('#location_name').val(response.location).removeClass('d-none');
                            $('#location_select_wrapper').addClass('d-none');
                        } else if (response.status === 'multiple') {
                            // Hide input field and show select box
                            $('#location_name').addClass('d-none');
                            $('#location_select_wrapper').removeClass('d-none');

                            // Populate select box with multiple locations
                            $('#location_select').append('<option selected disabled>Select a location</option>');
                            $.each(response.locations, function (index, location) {
                                $('#location_select').append(`<option value="${location.name}">${location.name}</option>`);
                            });
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const customCheckbox = document.getElementById('customCheckforadress');
        const customAddressField = document.getElementById('custom_address');

        customCheckbox.addEventListener('change', function () {
            if (customCheckbox.checked) {
                // Enable the field when checkbox is checked
                customAddressField.disabled = false;
            } else {
                // Disable the field when checkbox is unchecked
                customAddressField.disabled = true;
            }
        });
    });
</script>



