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
                        <h6 class="fs-17 fw-semi-bold my-1">Produktbewertung</h6>
                        <p class="mb-0">Hier sind alle Produktbewertungen!</p>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-borderless">
                        <thead>
                            <tr>
                                <th>Nr.</th>
                                <th>Bewertung</th>
                                <th>Bewertung</th>
                                <th>Aktion</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ratings as $index => $rating)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit(strip_tags($rating->review), 100) }}</td>
                                    <td>
                                        <!-- Display rating as stars -->
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $rating->rating)
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="gold" class="bi bi-star-fill" viewBox="0 0 16 16">
                                                    <path d="M3.612 15.443c-.396.198-.877-.149-.757-.592l.83-3.873-2.897-2.522c-.329-.286-.158-.848.283-.87l3.993-.36 1.588-3.468c.197-.43.73-.43.927 0l1.588 3.468 3.993.36c.441.04.612.584.283.87l-2.897 2.522.83 3.873c.12.443-.36.79-.757.592L8 13.187l-3.389 2.256z"/>
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="gray" class="bi bi-star" viewBox="0 0 16 16">
                                                    <path d="M2.866 14.85c-.078.444.36.791.746.593l3.39-1.256 3.389 1.256c.386.198.824-.149.746-.593l-.83-3.873 2.897-2.522c.33-.286.158-.848-.283-.87l-3.993-.36-1.588-3.468c-.197-.43-.73-.43-.927 0L6.761 7.225l-3.993.36c-.441.04-.612.584-.283.87l2.897 2.522-.83 3.873zM8 12.027L4.61 14.284l.755-3.516-2.548-2.216 3.499-.315L8 4.155l1.684 3.782 3.499.315-2.548 2.216.755 3.516L8 12.027z"/>
                                                </svg>
                                            @endif
                                        @endfor
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('customer.ratings.edit', encrypt($rating->id)) }}" class="btn btn-success btn-sm">Bearbeiten</a>
                                            <a href="{{ route('customer.ratings.destroy', encrypt($rating->id)) }}" class="btn btn-primary btn-sm">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                                                    <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H2.506a.58.58 0 0 0-.01 0H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1h-.995a.59.59 0 0 0-.01 0zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47ZM8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"></path>
                                                </svg>
                                            </a>
                                        </div>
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
@endsection
