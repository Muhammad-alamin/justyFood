@extends('admin.layouts.master')
@section('content')
    <!-- content @s -->
    <div class="nk-content">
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
                        <div class="row g-gs">
                            <div class="col-xxl-3 col-sm-6">
                                <div class="card" style="background: #abbaab;  /* fallback for old browsers */
background: -webkit-linear-gradient(to right, #ffffff, #abbaab);  /* Chrome 10-25, Safari 5.1-6 */
background: linear-gradient(to right, #ffffff, #abbaab); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */">
                                    <div class="nk-ecwg nk-ecwg6">
                                        <div class="card-inner">
                                            <div class="card-title-group">
                                                <div class="card-title">
                                                    <h6 class="title">Today Sale</h6>
                                                </div>
                                            </div>
                                            <div class="data">
                                                <div class="data-group">
                                                    @if (isset($today_sale))
                                                    <div class="amount">€ {{number_format($today_sale)}}</div>
                                                    @endif
                                                    {{-- <div class="nk-ecwg6-ck">
                                                        <canvas class="ecommerce-line-chart-s3 chartjs-render-monitor" id="todayOrders" width="100" height="40" style="display: block; width: 100px; height: 40px;"></canvas>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </div><!-- .card-inner -->
                                    </div><!-- .nk-ecwg -->
                                </div><!-- .card -->
                            </div>
                            <div class="col-xxl-3 col-sm-6">
                                <div class="card" style="background: #C9FFBF;  /* fallback for old browsers */
background: -webkit-linear-gradient(to right, #FFAFBD, #C9FFBF);  /* Chrome 10-25, Safari 5.1-6 */
background: linear-gradient(to right, #FFAFBD, #C9FFBF); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */">
                                    <div class="nk-ecwg nk-ecwg6">
                                        <div class="card-inner">
                                            <div class="card-title-group">
                                                <div class="card-title">
                                                    <h6 class="title">Today Orders</h6>
                                                </div>
                                            </div>
                                            <div class="data">
                                                <div class="data-group">
                                                    @if (isset($today_orders))
                                                    <div class="amount">{{$today_orders}}</div>
                                                    @endif
                                                    {{-- <div class="nk-ecwg6-ck"><div class="chartjs-size-monitor"><div class="chartjs-size-monitor-expand"><div class=""></div></div><div class="chartjs-size-monitor-shrink"><div class=""></div></div></div>
                                                        <canvas class="ecommerce-line-chart-s3 chartjs-render-monitor" id="todayRevenue" width="100" height="40" style="display: block; width: 100px; height: 40px;"></canvas>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </div><!-- .card-inner -->
                                    </div><!-- .nk-ecwg -->
                                </div><!-- .card -->
                            </div>
                            <div class="col-xxl-3 col-sm-6">
                                <div class="card" style="background: rgb(238,174,202); background: radial-gradient(circle, rgba(238,174,202,1) 0%, rgba(148,187,233,1) 100%);">
                                    <div class="nk-ecwg nk-ecwg6">
                                        <div class="card-inner">
                                            <div class="card-title-group">
                                                <div class="card-title">
                                                    <h6 class="title">Today Customers</h6>
                                                </div>
                                            </div>
                                            <div class="data">
                                                <div class="data-group">
                                                    @if (isset($today_customers))
                                                    <div class="amount">{{$today_customers}}</div>
                                                    @endif
                                                    {{-- <div class="nk-ecwg6-ck"><div class="chartjs-size-monitor"><div class="chartjs-size-monitor-expand"><div class=""></div></div><div class="chartjs-size-monitor-shrink"><div class=""></div></div></div>
                                                        <canvas class="ecommerce-line-chart-s3 chartjs-render-monitor" id="todayVisitors" width="100" height="40" style="display: block; width: 100px; height: 40px;"></canvas>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </div><!-- .card-inner -->
                                    </div><!-- .nk-ecwg -->
                                </div><!-- .card -->
                            </div>
                            <div class="col-xxl-3 col-sm-6">
                                <div class="card" style="background: #A1FFCE;  /* fallback for old browsers */
background: -webkit-linear-gradient(to right, #FAFFD1, #A1FFCE);  /* Chrome 10-25, Safari 5.1-6 */
background: linear-gradient(to right, #FAFFD1, #A1FFCE); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */">
                                    <div class="nk-ecwg nk-ecwg6">
                                        <div class="card-inner">
                                            <div class="card-title-group">
                                                <div class="card-title">
                                                    <h6 class="title">Today Listings</h6>
                                                </div>
                                            </div>
                                            <div class="data">
                                                <div class="data-group">
                                                    @if (isset($today_subscription))
                                                    <div class="amount">{{$today_subscription}}</div>
                                                    @endif
                                                    {{-- <div class="nk-ecwg6-ck"><div class="chartjs-size-monitor"><div class="chartjs-size-monitor-expand"><div class=""></div></div><div class="chartjs-size-monitor-shrink"><div class=""></div></div></div>
                                                        <canvas class="ecommerce-line-chart-s3 chartjs-render-monitor" id="todayCustomers" width="100" height="40" style="display: block; width: 100px; height: 40px;"></canvas>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </div><!-- .card-inner -->
                                    </div><!-- .nk-ecwg -->
                                </div><!-- .card -->
                            </div>
                            <div class="col-xxl-4">
                                <div class="row g-gs">
                                    <div class="col-xxl-12 col-md-6">
                                        <div class="card">
                                            <div class="nk-ecwg nk-ecwg3">
                                                <div class="card-inner pb-0">
                                                    <div class="card-title-group">
                                                        <div class="card-title">
                                                            <h6 class="title">Monthly Report</h6>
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
                                                            <h6 class="title">Order Status</h6>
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
                                                    <h6 class="title">Yearly Sales</h6>
                                                </div>
                                            </div>
                                            <div id="chart"></div>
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
                                                <h6 class="title">Stock out product list</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card card-preview">
                                        <div class="card-inner">
                                            <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                                <thead>
                                                <tr class="nk-tb-item nk-tb-head">
                                                    <th class="nk-tb-col"><span class="sub-text">Product name</span></th>
                                                    <th class="nk-tb-col tb-col-mb"><span class="sub-text">Stock</span></th>
                                                    <th class="nk-tb-col tb-col-md"><span class="sub-text">Brand name</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Price</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Category name</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Quantity</span></th>
                                                    <th class="nk-tb-col tb-col-lg"><span class="sub-text">Image</span></th>
                                                    <th class="nk-tb-col tb-col-md"><span class="sub-text">Approval</span></th>
                                                    <th class="nk-tb-col nk-tb-col-tools text-right">
                                                    </th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if (isset($products))
                                                            @foreach($products as $key=>$product )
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
                                                                        <span class="tb-status text-success">Available</span>
                                                                    @else
                                                                        <span class="tb-status text-danger">Stock Out</span>
                                                                    @endif
                                                                </td>
                                                                <td class="nk-tb-col tb-col-md">
                                                                    <span>{{$product->brand_name}}</span>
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
                                                                    <img src="{{asset($product->product_thumbnail_image)}}" class="img-fluid" alt="" style="height: 20px; width: 20px;">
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
                                                                                            <li><a href="#" class="disabled"><em class="icon ni ni-eye"></em><span>View Product</span></a></li>
                                                                                            <li><a href="{{route('stock.update',\Illuminate\Support\Facades\Crypt::encryptString($product->id))}}" class="disabled"><em class="icon ni ni-edit"></em><span>Stock Update</span></a></li>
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
                                                                                            <li><a href="{{route('admin.stock.edit',\Illuminate\Support\Facades\Crypt::encryptString($product->id))}}" ><em class="icon ni ni-edit"></em><span>Stock Update</span></a></li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </div>
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                @endif
                                                            </tr><!-- .nk-tb-item  -->
                                                    @endforeach
                                                @endif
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

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<!--Monthly order chart data -->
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
                text: 'Month'
            }
        },
        yaxis: {
            title: {
                text: 'Number of Orders'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " Orders"
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#monthly_orders_chart"), options);
    chart.render();
</script>

<!--status chart data -->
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
<!--yearly chart data -->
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
            text: 'Yearly Orders Report',
            align: 'left'
        },
        subtitle: {
            text: 'Order Trends',
            align: 'left'
        },
         labels: yearlyCategories,
        xaxis: {
            type: 'datetime',
        },
        yaxis: {
           title: {
            text: 'Number of Orders'
           },
            opposite: true
        },
        legend: {
            horizontalAlign: 'left'
        }
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();
</script>

@endsection
