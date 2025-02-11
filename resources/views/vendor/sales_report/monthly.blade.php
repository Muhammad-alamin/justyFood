@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="body-content">
                                <div class="decoration blur-2"></div>
                                <div class="decoration blur-3"></div>
                                <div class="container-xxl">
                                    <!-- End /. statistics -->
                                    <div class="card">
                                        <div class="card-header position-relative">
                                            <h6 class="fs-17 fw-semi-bold my-1">Monatsbericht</h6>
                                        </div>
                                        <div class="card-body">
                                            <form action="" method="">
                                                <div class="row mb-3">
                                                    <div class="col-md-5">
                                                        <select class="form-control" name="monthly_report"
                                                                id="monthly_report">
                                                            <option selected disabled>Monat auswählen</option>
                                                            <option value="January" @if(request('monthly_report') == 'January') selected @endif>
                                                                Januar
                                                            </option>
                                                            <option value="February" @if(request('monthly_report') == 'February') selected @endif>
                                                                Februar
                                                            </option>
                                                            <option value="March" @if(request('monthly_report') == 'March') selected @endif>
                                                                März
                                                            </option>
                                                            <option value="April" @if(request('monthly_report') == 'April') selected @endif>
                                                                April
                                                            </option>
                                                            <option value="May" @if(request('monthly_report') == 'May') selected @endif>
                                                                Mai
                                                            </option>
                                                            <option value="June" @if(request('monthly_report') == 'June') selected @endif>
                                                                Juni
                                                            </option>
                                                            <option value="July" @if(request('monthly_report') == 'July') selected @endif>
                                                                Juli
                                                            </option>
                                                            <option value="August" @if(request('monthly_report') == 'August') selected @endif>
                                                                August
                                                            </option>
                                                            <option value="September" @if(request('monthly_report') == 'September') selected @endif>
                                                                September
                                                            </option>
                                                            <option value="October" @if(request('monthly_report') == 'October') selected @endif>
                                                                Oktober
                                                            </option>
                                                            <option value="November" @if(request('monthly_report') == 'November') selected @endif>
                                                                November
                                                            </option>
                                                            <option value="December" @if(request('monthly_report') == 'December') selected @endif>
                                                                Dezember
                                                            </option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <select class="form-control" name="yearly_report"
                                                                id="yearly_report">
                                                            <option selected disabled>Jahr auswählen</option>
                                                            @php
                                                                $currentYear = date('Y');
                                                                $startYear = 2017; // Or your desired start year
                                                            @endphp
                                                            @for ($year = $currentYear; $year >= $startYear; $year--)
                                                                <option value="{{ $year }}" @if(request('yearly_report') == $year) selected @endif>{{ $year }}</option>
                                                            @endfor
                                                        </select>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="submit"
                                                                class="btn btn-primary w-100">Suche
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                            <div class="table-responsive">
                                                <table class="table table-borderless text-nowrap category-list">
                                                    <thead>
                                                    <tr>
                                                        <th>Nr.</th>
                                                        <th>Bestell-ID</th>
                                                        <th>Kundenname</th>
                                                        <th>Adresse</th>
                                                        <th>Telefonnummer</th>
                                                        <th>Status</th>
                                                        <th>Preis</th>
                                                        <th class="text-end">Details</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($orders as $key => $order)
                                                        <tr >
                                                            <th>{{ $key + 1 }}</th>
                                                            <td>{{ $order->order_id }}</td>
                                                            <td>{{ $order->full_name }}</td>
                                                            <td>{{ $order->address }}</td>
                                                            <td>{{ $order->phone }}</td>
                                                            <td>
                                                                @php
                                                                    $statusColor = '';
                                                                    switch ($order->status) {
                                                                        case 'Approved':
                                                                            $statusColor = 'text-success';
                                                                            break;
                                                                        case 'Pending':
                                                                            $statusColor = 'text-primary';
                                                                            break;
                                                                        case 'Canceled':
                                                                            $statusColor = 'text-danger';
                                                                            break;
                                                                        default:
                                                                            $statusColor = 'text-secondary'; // Or any default color
                                                                    }
                                                                @endphp
                                                                <div class="align-items-center d-flex fw-medium gap-1 {{ $statusColor }} fs-14">
                                                                    <i class="fa-circle fa-solid fs-10"></i>
                                                                    <span>{{ $order->status }}</span>
                                                                </div>
                                                            </td>
                                                            <td>{{ number_format($order->grand_total, 2, ',', '.') }}</td>
                                                            <td class="text-end">
                                                                <a href="{{ route('vendor.order.show',\Illuminate\Support\Facades\Crypt::encryptString($order->id)) }}"
                                                                   class="btn btn-primary fw-medium btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                         height="16" fill="currentColor"
                                                                         class="bi bi-eye" viewBox="0 0 16 16">
                                                                        <path
                                                                            d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/>
                                                                        <path
                                                                            d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0"/>
                                                                    </svg>
                                                                    Details
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
