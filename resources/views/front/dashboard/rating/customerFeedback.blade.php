@extends('front.dashboard.layouts.master')

@section('content')
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <div class="card">
                <div class="card-header position-relative">
                    <h6 class="fs-17 fw-semi-bold my-1">Kundenfeedback</h6>
                </div>
                <div class="card-body">
                    @if ($ratings->isEmpty())
                        <div class="text-center py-4">
                            <p class="mb-0 fs-5 text-muted">Keine Bewertungen für Ihre Produkte gefunden.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-nowrap align-middle category-list">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Produktname</th>
                                        <th scope="col">Durchschnittliche Bewertung</th>
                                        <th scope="col">Gesamtbewertungen</th>
                                        <th scope="col">Aktionen</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ratings as $key => $rating)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td class="fw-semibold">{{ $rating->product_name }}</td>
                                            <td class="text-center">
                                                <span class="badge bg-primary fs-6">
                                                    {{ number_format($rating->average_rating, 2) }}
                                                </span>
                                            </td>
                                            <td class="text-center">{{ $rating->total_ratings }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('customer.ratings.details', encrypt($rating->product_id)) }}"
                                                    class="btn btn-sm btn-primary d-flex align-items-center gap-1 justify-content-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                        fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16">
                                                        <path
                                                            d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8M1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z" />
                                                        <path
                                                            d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5M4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0" />
                                                    </svg>
                                                    Ansehen
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
