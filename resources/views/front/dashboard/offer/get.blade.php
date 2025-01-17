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
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">

                        <tbody>
                            @forelse ($offers as $key => $offer)
                                <tr>
                                    <th>{{ $key + 1 }}</th>
                                    <td>
                                        <div class="fw-medium">
                                            {{ $offer->foodOwner->name ?? 'N/A' }} <br>
                                            ({{ $offer->foodOwner->email ?? 'N/A' }}) <br>
                                        </div>
                                    </td>
                                    <td>{{ $offer->offer_code ?? 'N/A' }}</td> <!-- Display Offer Code -->
                                    <td>{{ $offer->product->product_name ?? 'N/A' }}</td>
                                    <td>{{ $offer->offer_quantity }}</td>
                                    <td>{{ Str::limit($offer->offer_note, 50) }}</td>
                                    <td>
                                        <div class="align-items-center d-flex fw-medium gap-1 text-{{ $offer->offer_status == 'Pending' ? 'primary' : ($offer->offer_status == 'Approved' ? 'success' : 'danger') }} fs-14">
                                            <i class="fa-circle fa-solid fs-10"></i>
                                            <span id="status-{{ $offer->id }}">{{ ucfirst($offer->offer_status) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="toggle">
                                                <input type="checkbox" id="switcher-{{ $offer->id }}" class="check" data-id="{{ $offer->id }}">
                                                <b class="toggle-switch"></b>
                                            </div>
                                            <label class="toggler {{ $offer->offer_status == 'Accepted' ? 'text-success' : 'text-primary' }}" id="manual-{{ $offer->id }}">
                                                {{ $offer->offer_status == 'Pending' ? 'Accept' : ucfirst($offer->offer_status) }}
                                            </label>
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

<script>
    $(document).ready(function () {
        $('.check').change(function () {
            let offerId = $(this).data('id');
            let status = $(this).is(':checked') ? 'Accepted' : 'Unaccepted';

            $.ajax({
                url: `{{ route('front.offer.statusUpdate', '') }}/${offerId}`,
                type: 'POST',
                data: {
                    '_token': $('meta[name="csrf-token"]').attr('content'),
                    'status': status
                },
                success: function (response) {
                    let statusElement = $('#status-' + offerId);
                    let manualLabel = $('#manual-' + offerId);

                    // Update the status text
                    statusElement.text(status.charAt(0).toUpperCase() + status.slice(1));
                    // Update the color classes
                    statusElement.removeClass('text-primary text-success text-danger');
                    statusElement.addClass(status == 'Accepted' ? 'text-success' : (status == 'Unaccepted' ? 'text-primary' : 'text-danger'));

                    // Update the toggle label if status is 'Accepted'
                    if (status == 'Accepted') {
                        manualLabel.text('Accept');
                        manualLabel.removeClass('text-primary').addClass('text-success');
                    } else {
                        manualLabel.text(status.charAt(0).toUpperCase() + status.slice(1));
                        manualLabel.removeClass('text-success').addClass('text-primary');
                    }
                },
                error: function (error) {
                    console.error('Error updating status', error);
                }
            });
        });
    });
</script>

@endsection

