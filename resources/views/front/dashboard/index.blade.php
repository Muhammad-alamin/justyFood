@extends('front.dashboard.layouts.master')
@section('content')
<div class="body-content">
    <div class="decoration blur-2"></div>
    <div class="decoration blur-3"></div>
    <div class="container-xxl">
       <!-- Start header banner -->
        <div class="header-banner align-items-center d-flex justify-content-between mb-3 p-4 rounded-4 w-100">
            <div class="header-banner-context">
                <h3 class="align-items-center d-flex fs-5 gap-2 text-white mb-3">
                    <img src="assets/dist/img/dashboard-icon.png" alt="" width="35">
                    Dashboard Übersicht
                </h3>
                <div class="content-text fs-14 opacity-75 text-white">
                    Willkommen in Ihrem Dashboard! Hier können Sie Ihre Bestellungen verwalten, Ihren Fortschritt verfolgen und Analysen durchführen, um fundierte Entscheidungen zu treffen. Ihre Geschäftseinblicke sind nur einen Klick entfernt.
                </div>
                <button class="content-button btn btn-light mt-3">Dashboard erkunden</button>
            </div>
            <img class="content-wrapper-img" src="assets/dist/img/dashboard-graphic.png" alt="" width="180">
        </div>
        <!-- End /. header banner -->

        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-4 d-flex">
                <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                    <div class="d-flex">
                        <div class="flex-grow-1 ms-3">
                            <div class="fs-14 text-muted">Insgesamt gespeichert</div>
                            <h3 class="fw-semi-bold mb-0">{{ $wishlistCount }}</h3>
                        </div>
                        <div class="flex-shrink-0">
                            <img src="assets/dist/img/graph-v1.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-4 d-flex">
                <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                    <div class="d-flex">
                        <div class="flex-grow-1 ms-3">
                            <div class="fs-14 text-muted">Gesamte Bestellungen</div>
                            <h3 class="fw-semi-bold mb-0">{{ $orderCount }}</h3>
                        </div>
                        <div class="flex-shrink-0">
                            <img src="assets/dist/img/degrees.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-6 col-lg-6 col-xl-4 d-flex">
                <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card">
                    <div class="d-flex">
                        <div class="flex-grow-1 ms-3">
                            <div class="fs-14 text-muted">Gesamte Angebote</div>
                            <h3 class="fw-semi-bold mb-0">{{ $listingCount }}</h3>
                        </div>
                        <div class="flex-shrink-0">
                            <img src="assets/dist/img/sales-performance-v2.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Start statistics -->
        <div class="card mb-3">
            <div class="card-header position-relative">
                <h6 class="fs-17 fw-semi-bold my-1">Monatliche Bestellstatistik</h6>
            </div>
            <div class="card-body">
                <div id="charts"></div>
            </div>
        </div>

        <!-- Include ApexCharts Script -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            // Prepare data from the backend (dynamically inject data into JavaScript)
            var orderMonths = {!! json_encode(array_keys($monthlyOrders->toArray())) !!};
            var orderTotals = {!! json_encode(array_values($monthlyOrders->toArray())) !!};

            console.log("Order Months:", orderMonths); // Debug: Check order months
            console.log("Order Totals:", orderTotals); // Debug: Check order totals

            // Convert order months to a suitable date format if needed (assuming they're in string format like 'December', 'January')
            var formattedOrderMonths = orderMonths.map(function(month) {
                // Convert month name or other formats into a proper date
                var date = new Date(month + " 1, 2024"); // Assuming month is in string format like 'January', 'February', etc.
                return date.getTime(); // Convert to Unix timestamp
            });

            // ApexCharts configuration options
            var options = {
                series: [{
                    name: 'Bestellungen',
                    data: orderTotals // Data for the orders
                }],
                chart: {
                    type: 'area',
                    height: 350,
                    zoom: {
                        enabled: false // Disable zoom if not needed
                    }
                },
                dataLabels: {
                    enabled: false // Disable data labels
                },
                stroke: {
                    curve: 'smooth' // Smoothing the area curve
                },
                title: {
                    text: 'Monatliche Bestellstatistik', // Dynamic chart title
                    align: 'left'
                },
                subtitle: {
                    text: 'Bestellbewegungen im Zeitverlauf', // Dynamic subtitle
                    align: 'left'
                },
                labels: orderMonths, // Display month names on the x-axis
                xaxis: {
                    type: 'datetime', // Use datetime format for the x-axis
                    categories: formattedOrderMonths // Use timestamps for x-axis categories
                },
                yaxis: {
                    opposite: true // Place y-axis on the opposite side if needed
                },
                legend: {
                    horizontalAlign: 'left' // Align the legend to the left
                }
            };

            // Render the chart inside the div with id "charts"
            var chart = new ApexCharts(document.querySelector("#charts"), options);
            chart.render();
        </script>

    </div>
</div>
<!--/.body content-->
@endsection
