@extends('front.dashboard.layouts.master')

@section('content')
<div class="body-content">
    <div class="decoration blur-2"></div>
    <div class="decoration blur-3"></div>
    <div class="container-xxl">
        <div class="card">
            <div class="card-header position-relative">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h6 class="fs-17 fw-semi-bold my-1">Offers List</h6>
                        <p class="mb-0">View and manage all booking offers made by users.</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-borderless category-list">
                        <thead>
                            <tr>
                                <th>SL.</th>
                                <th>Customer</th>
                                <th>Offer Code</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Note</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($offers as $key => $offer)
                                <tr>
                                    <th>{{ $key + 1 }}</th>
                                    <td>
                                        <div class="fw-medium">
                                            {{ $offer->customer->name ?? 'N/A' }} <br>
                                            ({{ $offer->customer->email ?? 'N/A' }}) <br>
                                        </div>
                                    </td>
                                    <td>{{ $offer->offer_code ?? 'N/A' }}</td> <!-- Display Offer Code -->
                                    <td>{{ $offer->product->product_name ?? 'N/A' }}</td>
                                    <td>{{ $offer->offer_quantity }}</td>
                                    <td>{{ Str::limit($offer->offer_note, 50) }}</td>
                                    <td>
                                        <div class="align-items-center d-flex fw-medium gap-1 text-{{ $offer->offer_status == 'Pending' ? 'primary' : ($offer->offer_status == 'Approved' ? 'success' : 'danger') }} fs-14">
                                            <i class="fa-circle fa-solid fs-10"></i>
                                            <span>{{ ucfirst($offer->offer_status) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{route('front.offer.edit',$offer->id)}}"  class="btn btn-success btn-sm">Edit</a>
                                            <form action="{{ route('front.offer.destroy', $offer->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                                        <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No offers available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
