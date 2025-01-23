@extends('vendor.layouts.master')
@section('content')
    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between">
                            <div class="nk-block-head-content">
                                <h4 class="nk-block-title page-title">Dashboard</h4>
                            </div><!-- .nk-block-head-content -->
                        </div><!-- .nk-block-between -->
                    </div><!-- .nk-block-head -->

                    <div class="nk-block">
                        <div class="row">
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-75" style="background-image: linear-gradient(120deg, #a6c0fe 0%, #f68084 100%);">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-uppercase mb-1">Heutiger Verkauf</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">£ {{number_format($today_sale)}}</div>
                                                {{-- <span class="text-success mr-2">including delivery charge</span> --}}
                                                <div class="mt-2 mb-0 text-muted text-xs">
                                                    <span class="text-success mr-2"><i class="fa fa-arrow-up"></i></span>
                                                    <span></span>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-calendar fa-2x text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-75" style="background-image: linear-gradient(120deg, #84fab0 0%, #8fd3f4 100%);">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-uppercase mb-1">Heutige Bestellungen</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{$today_orders}}</div>
                                                <div class="mt-2 mb-0 text-muted text-xs">
                                                    <span class="text-success mr-2"><i class="fa fa-arrow-up"></i></span>
                                                    <span></span>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-calendar fa-2x text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-75" style="background-image: linear-gradient(-225deg, #69EACB 0%, #EACCF8 48%, #6654F1 100%);">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-uppercase mb-1">Aktive Kampagne</div>
                                                        <div class="h5 mb-0 font-weight-bold text-gray-800" style="color: green">{{$active_campaign}}</div>
                                                <div class="mt-2 mb-0 text-muted text-xs">
                                                    <span class="text-success mr-2"><i class="fa fa-arrow-up"></i></span>
                                                    <span></span>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-calendar fa-2x text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-75" style="background-image: linear-gradient(to top, #fddb92 0%, #d1fdff 100%);">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-uppercase mb-1">Nicht vorrätiges Produkt</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800" style="color: red">{{$stockOut_pro}}</div>
                                                <div class="mt-2 mb-0 text-muted text-xs">
                                                    <span class="text-success mr-2"><i class="fa fa-arrow-up"></i></span>
                                                    <span></span>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-calendar fa-2x text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-4">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-md-6">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg3">
                                                <div class="card-inner pb-0">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Monatsbericht</h6>
                                                        </div>
                                                    </div>
                                                    <div id="monthly_orders_chart"></div>
                                                    {{-- <div class="data">
                                                        <div class="data-group">
                                                            <span id="donutchart" style="width: 400px; height: 300px;"></span>
                                                        </div>
                                                    </div> --}}
                                                </div><!-- .card-inner -->
                                            </div><!-- .nk-ecwg -->
                                        </div><!-- .card -->
                                    </div><!-- .col -->
                                    <div class="col-xxl-12 col-md-6">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg3">
                                                <div class="card-inner pb-0" style="height: 414px;">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Bestellstatus</h6>
                                                        </div>
                                                    </div>
                                                    <div id="status_chart"></div>
                                                    {{-- <div class="data">
                                                        <div class="data-group">
                                                            <span id="donutchart" style="width: 400px; height: 300px;"></span>
                                                        </div>
                                                    </div> --}}
                                                </div><!-- .card-inner -->
                                            </div><!-- .nk-ecwg -->
                                        </div><!-- .card -->
                                    </div><!-- .col -->
                                </div><!-- .row -->
                            </div><!-- .col -->
                            <div class="col-xxl-8" style="padding-top: 30px">
                                <div class="card card-full">
                                    <div class="nk-ecwg nk-ecwg8 h-100">
                                        <div class="card-inner">
                                            <div class="card-title-group mb-3">
                                                <div class="card-title">
                                                    <h6 class="title">Jahresumsatz</h6>
                                                </div>
                                            </div>
                                            <div id="yearly_orders_chart"></div>
                                            {{-- <div id="area_chart" style="width: 100%; height: 300px;"></div> --}}
                                        </div><!-- .card-inner -->
                                    </div>
                                </div><!-- .card -->
                            </div><!-- .col -->

                            <div class="col-xxl-8" style="padding-top: 30px">
                                <div class="card card-full">
                                    <div class="card-inner">
                                        <div class="card-title-group">
                                            <div class="card-title">
                                                <h6 class="title">Liste der nicht vorrätigen Produkte</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-preview">
                                        <div class="card-inner">
                                            <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                                <thead>
                                                <tr class="nk-tb-item nk-tb-head">
                                                    <th class="nk-tb-col"><span class="sub-text">Produktname</span></th>
                                                    <th class="nk-tb-col tb-col-mb"><span class="sub-text">Bestand</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Preis</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Kategoriename</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Menge</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Bild</span></th>
                                                    <th class="nk-tb-col tb-col-md"><span class="sub-text">Genehmigung</span></th>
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
                                                                <span>{{$product->product_regular_price}}</span>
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
                                                            <td class="nk-tb-col tb-col-md">
                                                                @if($product->product_approval == 'Approved')
                                                                    <span class="tb-status text-success">{{$product->product_approval}}</span>
                                                                @else
                                                                    <span class="tb-status text-danger">{{$product->product_approval}}</span>
                                                                @endif
                                                            </td>
                                                            @if($product->product_approval == 'Unapproved')
                                                                <td class="nk-tb-col nk-tb-col-tools">
                                                                    <ul class="nk-tb-actions gx-1">
                                                                        <li>
                                                                            <div class="drodown">
                                                                                <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                                    <ul class="link-list-opt no-bdr">
                                                                                        <li><a href="#" class="disabled"><em class="icon ni ni-eye"></em><span>Produkt anzeigen</span></a></li>
                                                                                        <li><a href="{{route('stock.update',\Illuminate\Support\Facades\Crypt::encryptString($product->id))}}" class="disabled"><em class="icon ni ni-edit"></em><span>Bestand aktualisieren</span></a></li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </td>
                                                            @else
                                                                <td class="nk-tb-col nk-tb-col-tools">
                                                                    <ul class="nk-tb-actions gx-1">
                                                                        <li>
                                                                            <div class="drodown">
                                                                                <a href="#" class="dropdown-toggle btn btn-icon btn-trigger" data-toggle="dropdown"><em class="icon ni ni-more-h"></em></a>
                                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                                    <ul class="link-list-opt no-bdr">
                                                                                        <li><a href="{{route('stock.edit',\Illuminate\Support\Facades\Crypt::encryptString($product->id))}}" ><em class="icon ni ni-edit"></em><span>Bestand aktualisieren</span></a></li>
                                                                                    </ul>
                                                                                </div>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </td>
                                                            @endif
                                                        </tr><!-- .nk-tb-item  -->
                                                    @endif
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div><!-- .card-preview -->
                                </div><!-- .card -->
                            </div>
                        </div><!-- .row -->
                    </div><!-- .nk-block -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->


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
