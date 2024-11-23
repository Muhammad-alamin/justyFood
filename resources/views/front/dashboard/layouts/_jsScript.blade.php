<!-- Global script(used by all pages) -->
<script src="{{asset('front/dashboard/assets/plugins/jQuery/jquery.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/metisMenu/metisMenu.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js')}}"></script>
<!-- Third Party Scripts(used by this page) -->
<script src="{{asset('front/dashboard/assets/plugins/toastr/toastr.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/datatables/dataTables.bootstrap5.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/jquery.counterup/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('front/dashboard/assets/plugins/jquery.counterup/jquery.counterup.min.js')}}"></script>
<!-- Page Scripts(used by all page) -->
<script src="{{asset('front/dashboard/assets/dist/js/app.min.js')}}"></script>
<!-- Page Active Scripts(used by this page) -->
<script src="{{asset('front/dashboard/assets/dist/js/dashboard.js')}}"></script>
<script>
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
        toastr.success('Directory & Listing HTML Template', 'Welcome to ListOn');
    }, 500);
</script>
