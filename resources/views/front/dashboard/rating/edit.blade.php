@extends('front.dashboard.layouts.master')

@section('content')
<div class="body-content">
    <style>
        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label.star {
            font-size: 24px;
            color: grey;
            cursor: pointer;
            margin-right: 5px;
        }

        .star-rating input[type="radio"]:checked ~ label.star,
        .star-rating label.star:hover,
        .star-rating label.star:hover ~ label.star {
            color: orange;
        }
    </style>
    <div class="mb-4 mb-lg-0">
        <h4 class="fw-semibold fs-3 mb-4">Bewertung <span class="font-caveat text-primary">bearbeiten</span></h4>
        <form action="{{ route('customer.ratings.update', encrypt($rating->id)) }}" method="POST" class="row g-4" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Rating Section -->
            <div class="col-sm-12">
                <label class="required fw-medium mb-2">Produkt bewerten</label>
                <div class="rating-container">
                    <div class="star-rating">
                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio" id="{{ $i }}-stars" name="rating" value="{{ $i }}" {{ $rating->rating == $i ? 'checked' : '' }} required>
                            <label for="{{ $i }}-stars" class="star">★</label>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Review Textarea -->
            <div class="col-sm-12">
                <div class="">
                    <label class="required fw-medium mb-2">Kommentar</label>
                    <textarea class="form-control" rows="7" placeholder="Schreiben Sie hier Ihre Bewertung" name="review" required>{{ $rating->review }}</textarea>
                </div>
            </div>

            <!-- Image Upload -->
            <div class="col-sm-12">
                <label class="fw-medium mb-2">Bilder hochladen (Optional)</label>
                <input type="file" name="image[]" multiple class="form-control" accept=".jpg,.jpeg,.png" style="height: 35px; !important">
            </div>
            @if (isset($rating->rating_image))
                @foreach(json_decode($rating->rating_image) as $image)
                    <img src="{{ asset('images/rating/images/' . $image) }}" alt="Bewertungsbild" width="50" style="height: 40px; width: 100px">
                @endforeach
            @endif()

            <!-- Submit Button -->
            <div class="col-sm-12 text-end">
                <button type="submit" class="btn btn-primary">Aktualisieren</button>
            </div>
        </form>
    </div>
</div>
@endsection
