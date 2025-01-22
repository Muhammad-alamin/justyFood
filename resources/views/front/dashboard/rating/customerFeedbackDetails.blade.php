@extends('front.dashboard.layouts.master')

@section('content')
    <div class="body-content">
        <div class="decoration blur-2"></div>
        <div class="decoration blur-3"></div>
        <div class="container-xxl">
            <!-- start reviews section -->
            <div class="mb-4">
                <h4 class="fw-semibold fs-3 mb-4">Neueste <span class="font-caveat text-primary">Bewertungen</span></h4>
                <div class="border p-4 mb-5 rounded-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-sm-auto">
                            <div class="rating-block text-center" style="background-color: transparent;">
                                <!-- Start Title -->
                                <h5 class="font-caveat fs-4 mb-4">Durchschnittliche Kundenbewertung</h5>
                                <!-- End Title -->

                                <!-- Start Rating Point -->
                                <div class="rating-point position-relative ml-auto mr-auto">
                                    <!-- Start Svg Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width=".5"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="feather feather-star text-primary">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                    <!-- End Svg Icon -->
                                    <h3 class="position-absolute mb-0 fs-18 text-primary">
                                        {{ number_format($averageRating, 1) }}
                                    </h3>
                                </div>
                                <!-- End Rating Point -->

                                <span class="fs-13">{{ $totalRatings }} Bewertungen &</span><br>
                                <span class="fs-13">{{ $totalReviews }} Rezensionen</span>
                            </div>
                        </div>

                        <div class="col">
                            <div class="rating-position">
                                <!-- Start Title -->
                                <h5 class="font-caveat fs-4 mb-4">Aufschlüsselung der Bewertungen</h5>
                                <!-- End Title -->

                                @foreach ($ratingBreakdown as $stars => $percentage)
                                    <div class="align-items-center d-flex mb-2 rating-dimension gap-2">
                                        <!-- Start Rating Quantity -->
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fs-14 fw-semibold rating-points">{{ $stars }}</span>
                                            <div class="d-flex align-items-center text-primary rating-stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i
                                                        class="{{ $i <= $stars ? 'fa-star-icon' : 'fa-star-icon none' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <!-- End Rating Quantity -->

                                        <!-- Start Progress -->
                                        <div class="progress flex-grow-1 me-2">
                                            <div class="progress-bar {{ $percentage > 70 ? 'bg-primary' : ($percentage > 40 ? 'bg-warning' : 'text-bg-danger') }}"
                                                role="progressbar" style="width: {{ $percentage }}%"
                                                aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                            </div>
                                        </div>
                                        <!-- End Progress -->
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                @foreach ($ratings as $review)
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <img src="{{ asset('storage/users-avatar/' . ($review->users->avatar ?? 'default-avatar.png')) }}"
                                alt="..." height="70" width="70" class="object-fit-cover rounded-circle">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="comment-header d-flex flex-wrap gap-2 mb-3">
                                <div>
                                    <h4 class="fs-18 mb-0">{{ $review->users->name }}</h4>
                                    <div class="comment-datetime fs-12 text-muted">
                                        {{ \Carbon\Carbon::parse($review->created_at)->format('d. M Y \u\m h:i a') }}
                                    </div>
                                </div>
                                <!-- start rating -->
                                <div class="d-flex align-items-center gap-2 ms-auto">
                                    <div class="d-flex align-items-center text-primary rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fa-star-icon {{ $review->rating >= $i ? '' : ($review->rating >= $i - 0.5 ? 'half' : 'none') }}"></i>
                                        @endfor
                                    </div>
                                    <span
                                        class="fs-14 fw-semibold rating-points">{{ number_format($review->rating, 1) }}/5</span>
                                </div>
                                <!-- end /. rating -->
                            </div>
                            <div class="fs-15">{{ $review->review }}</div>
                            <div class="row mt-3 g-2 review-image review-gallery">
                                @if (isset($review->rating_image))
                                    @foreach (json_decode($review->rating_image) as $image)
                                        <div class="col-auto">
                                            <a href="{{ asset('images/rating/images/' . $image) }}" target="_blank"
                                                class="galary-overlay-hover dark-overlay position-relative d-block overflow-hidden rounded-3 review-image-link">
                                                <img src="{{ asset('images/rating/images/' . $image) }}" alt=""
                                                    class="img-fluid rounded-3 object-fit-cover" height="70"
                                                    width="112">
                                                <div
                                                    class="galary-hover-element h-100 position-absolute start-50 top-50 translate-middle w-100">
                                                    <i
                                                        class="fa-solid fa-expand text-white position-absolute top-50 start-50 translate-middle bg-primary rounded-1 p-2 lh-1"></i>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <script>
                $(document).ready(function() {
                    $('.review-gallery').magnificPopup({
                        delegate: 'a',
                        type: 'image',
                        closeOnContentClick: false,
                        closeBtnInside: false,
                        mainClass: 'mfp-with-zoom mfp-img-mobile',

                        // If you enable allowHTMLInTemplate -
                        // make sure your HTML attributes are sanitized if they can be created by a non-admin user
                        allowHTMLInTemplate: true,
                        image: {
                            verticalFit: true,
                            titleSrc: function(item) {
                                return item.el.attr('title') + ' · <a class="image-source-link" href="' +
                                    item.el.attr('data-source') + '" target="_blank">image source</a>';
                            }
                        },

                        gallery: {
                            enabled: true
                        },
                        zoom: {
                            enabled: true,
                            duration: 300, // don't foget to change the duration also in CSS
                            opener: function(element) {
                                return element.find('img');
                            }
                        }

                    });
                });
            </script>
        </div>
    </div>
@endsection
