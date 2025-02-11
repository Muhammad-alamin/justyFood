@extends('vendor.layouts.master')
@section('content')
    <!-- content @s -->
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-fluid"> <!-- Use container-fluid for full width -->
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card" style="background-image: linear-gradient(120deg, #a6c0fe 0%, #f68084 100%); color: white;">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 ">Heutiger Verkauf</div>
                                        <h3 class="fw-semi-bold mb-0">£ {{ number_format($today_sale, 2, ',', '.') }}
                                        </h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-calendar fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card" style="background-image: linear-gradient(120deg, #84fab0 0%, #8fd3f4 100%); color: white;">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 ">Heutige Bestellungen</div>
                                        <h3 class="fw-semi-bold mb-0">{{ $today_orders }}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-calendar fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card" style="background-image: linear-gradient(-225deg, #69EACB 0%, #EACCF8 48%, #6654F1 100%); color: white;">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 ">Aktive Kampagne</div>
                                        <h3 class="fw-semi-bold mb-0" style="color: green">{{ $active_campaign }}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-calendar fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-6 col-lg-6 col-xl-3 d-flex">
                            <div class="card flex-column flex-fill p-4 position-relative shadow w-100 widget-card" style="background-image: linear-gradient(to top, #fddb92 0%, #d1fdff 100%); color: white;">
                                <div class="d-flex">
                                    <div class="flex-grow-1 ms-3">
                                        <div class="fs-14 ">Nicht vorrätiges Produkt</div>
                                        <h3 class="fw-semi-bold mb-0" style="color: red">{{ $stockOut_pro }}</h3>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-calendar fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">Monatsbericht</div>
                                <div class="card-body">
                                    <div id="monthly_orders_chart"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">Bestellstatus</div>
                                <div class="card-body">
                                    <div id="status_chart"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">Jahresumsatz</div>
                                <div class="card-body">
                                    <div id="yearly_orders_chart"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header position-relative">
                            <h6 class="fs-17 fw-semi-bold my-1">Nicht vorrätige Produkte</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless text-nowrap category-list">
                                    <thead>
                                        <tr>
                                            <th class="nk-tb-col"><span class="sub-text">Produktname</span></th>
                                            <th class="nk-tb-col tb-col-mb"><span class="sub-text">Bestand</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Preis</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Kategoriename</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Menge</span></th>
                                            <th class="nk-tb-col tb-col-lg"><span class="sub-text">Bild</span></th>
                                            <th class="nk-tb-col nk-tb-col-tools text-right">
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($products as $key=>$product )
                                            @if($product->vendor_id == auth()->user()->id)
                                                <tr class="nk-tb-item">
                                                    <td class="nk-tb-col">
                                                        <div class="user-card">
                                                            <div class="user-info">
                                                                <span class="tb-lead">{{$product->product_name}}<span class="dot dot-success d-md-none ml-1"></span></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-mb" data-order="35040.34">
                                                        @if($product->product_quantity >= 1)
                                                            <span class="tb-status text-success">Verfügbar</span>
                                                        @else
                                                            <span class="tb-status text-danger">Nicht vorrätig</span>
                                                        @endif
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg" data-order="Email Verified - Kyc Unverified">
                                                        <span>{{ number_format($product->product_regular_price, 2, ',', '.') }}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-md">
                                                        <span>{{$product->category_name}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <span>{{$product->product_quantity}}</span>
                                                    </td>
                                                    <td class="nk-tb-col tb-col-lg">
                                                        <img src="{{asset('images/products/' . $product->product_thumbnail_image)}}" class="img-fluid" alt="" style="height: 20px; width: 20px;">
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{route('stock.edit',\Illuminate\Support\Facades\Crypt::encryptString($product->id))}}" class="btn btn-primary fw-medium btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                                                <path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z" />
                                                                <path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                                            </svg>
                                                            Bestand aktualisieren
                                                        </a>
                                                    </td>
                                                </tr><!-- .nk-tb-item  -->
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Include ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<!-- Monthly Order Chart -->
<script>
    var monthlyCategories = {!! $monthly_categories !!};
    var monthlyData = {!! $monthly_orders !!};

    var options = {
        series: [{
            name: 'Orders',
            data: monthlyData,
        }],
        chart: {
            type: 'bar',
            height: 350
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '55%',
                borderRadius: 5,
                borderRadiusApplication: 'end'
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: monthlyCategories,
            title: {
                text: 'Monat'
            }
        },
        yaxis: {
            title: {
                text: 'Anzahl der Bestellungen'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " Bestellungen"
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#monthly_orders_chart"), options);
    chart.render();
</script>

<!-- Order Status Pie Chart -->
<script>
     var pieChartLabels = {!! $pieChartLabels !!};
    var pieChartData = {!! $pieChartData !!};
    var options = {
        series: pieChartData,
        chart: {
            width: 380,
            type: 'pie',
        },
        labels: pieChartLabels,
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    };

    var chart = new ApexCharts(document.querySelector("#status_chart"), options);
    chart.render();
</script>

<!-- Yearly Order Area Chart -->
<script>
    var yearlyCategories = {!! $yearly_categories !!};
    var yearlyData = {!! $yearly_orders !!};

   var options = {
        series: [{
            name: "Orders",
            data: yearlyData
        }],
        chart: {
            type: 'area',
            height: 350,
            zoom: {
                enabled: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'straight'
        },

        title: {
            text: 'Jährlicher Bestellbericht',
            align: 'left'
        },
        subtitle: {
            text: 'Bestelltrends',
            align: 'left'
        },
         labels: yearlyCategories,
        xaxis: {
            type: 'datetime',
        },
        yaxis: {
           title: {
            text: 'Anzahl der Bestellungen'
           },
            opposite: true
        },
        legend: {
            horizontalAlign: 'left'
        }
    };

    var chart = new ApexCharts(document.querySelector("#yearly_orders_chart"), options);
    chart.render();
</script>
@endsection
