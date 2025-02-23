@extends('front.layouts.master')
@section('content')
@if(!empty($coupon))

<!-- Coupon Modal -->
<div class="modal fade" id="couponModal" tabindex="-1" aria-labelledby="couponModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header bg-gradient text-white" style="background-color: #521C70;">
                <h5 class="modal-title fw-bold" id="couponModalLabel">🎉 Sonderangebot für dieses Produkt!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-5">
                <h4 class="fw-bold">Ihr exklusiver Rabattcode:</h4>
                <div class="coupon-code-box my-3 p-3" style="background-color: #f8f9fa; border: 2px dashed #521C70; border-radius: 10px;">
                    <span class="fs-3 text-uppercase text-danger">{{ $coupon->coupon_code }}</span>
                </div>
                <p class="text-muted">Verwenden Sie diesen Code an der Kasse, um Ihren Rabatt zu erhalten.</p>
                <p class="text-success">⚠️ Dieses Angebot ist nur einmal gültig. Verpassen Sie es nicht!</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button id="copyCouponButton" type="button" class="btn btn-success rounded-pill px-4">📋 Code kopieren</button>
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Schließen</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const couponModal = new bootstrap.Modal(document.getElementById('couponModal'));
        const copyCouponButton = document.getElementById('copyCouponButton');

        if (document.getElementById('couponModal')) {
            couponModal.show();
        }

        copyCouponButton.addEventListener('click', function () {
            const couponCode = '{{ $coupon->coupon_code ?? "" }}';
            if (couponCode) {
                navigator.clipboard.writeText(couponCode).then(() => {
                    copyCouponButton.innerHTML = '✅ Code kopiert!';
                    setTimeout(() => {
                        copyCouponButton.innerHTML = '📋 Code kopieren';
                    }, 2000);
                });
            }
        });
    });
</script>
@endif



     <!-- start details header -->
    <div class="py-4">
        <div class="container">
            <div class="justify-content-between row align-items-center g-4">
                <div class="col-lg col-xxl-8">
                    <h1 class="h2 page-header-title fw-semibold">{{ $product->product_name }}</h1>
                    <ul class="list-inline list-separator d-flex align-items-center mb-2">
                        {{-- <li class="list-inline-item">
                        <a class="fw-medium" href="#">Chuijhal<i class="fa-solid fa-arrow-up-right-from-square fs-14 ms-2"></i></a>
                    </li> --}}
                        <li class="list-inline-item">
                            <div class="d-flex align-items-center gap-2 ms-auto">
                                <!-- Dynamic Rating Stars -->
                                <div class="d-flex align-items-center text-primary rating-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($averageRating))
                                            <i class="fa fa-star text-primary"></i>
                                        @elseif($i - $averageRating < 1)
                                            <i class="fa fa-star-half-alt text-primary"></i>
                                        @else
                                            <i class="fa fa-star text-muted"></i>
                                        @endif
                                    @endfor
                                </div>

                                <!-- Start Counter Text -->
                                <span class="fw-medium text-primary">
                                    <span class="fs-6 fw-semibold me-1">
                                        ({{ number_format($averageRating, 1) }}) <!-- Dynamic average rating -->
                                    </span>
                                    <small>{{ $totalRatings }} Bewertungen</small> <!-- Dynamic total reviews -->
                                </span>
                                <!-- End Counter Text -->
                            </div>
                        </li>
                    </ul>
                    <ul class="fs-14 fw-medium list-inline list-separator mb-0 text-muted" style="margin-bottom: 10px !important;">
                        {{-- <li class="list-inline-item">Published 7 hours ago</li> --}}
                        <!-- Vendor Address -->
                        @if ($product->vendor)
                            @if ($product->vendor->address)
                            <li style="font-weight: bold; font-size: 15px;"><i class="fa-solid fa-location-dot fs-13 me-2"></i>Adresse:
                                {{ $product->vendor->address }}</li>
                            @endif
                        @else
                            <li><i class="fa-solid fa-user fs-13 me-2"></i>Anbieter: Keine Informationen verfügbar</li>
                        @endif
                    </ul>
                    <ul class="fs-14 fw-medium list-inline list-separator mb-0 text-muted">
                        @if (isset($product->custom_address))
                            <li class="list-inline-item" style="font-weight: bold; font-size: 15px;"><i class="fa-solid fa-location-dot fs-13 me-2"></i>Zusätzliche Adresse: {{ $product->custom_address }} </li>
                        @endif
                    </ul>
                </div>
                <div class="col-lg-auto">
                    <!-- start checkbbox bookmark -->
                    @if (\Illuminate\Support\Facades\Auth::check())
                        @php
                            $isInWishlist = \App\Models\Wishlist::where([
                                'user_id' => auth()->user()->id,
                                'w_product_id' => $product->id,
                            ])->exists();
                        @endphp
                        <div class="form-check form-check-bookmark mb-2 mb-sm-0">
                            <input class="form-check-input updateWishlist" type="checkbox"
                                id="jobBookmarkCheck{{ $product->id }}" data-pro_id="{{ $product->id }}"
                                @if ($isInWishlist) checked @endif>
                            <label class="form-check-label" for="jobBookmarkCheck{{ $product->id }}">
                                <span class="form-check-bookmark-default">
                                    <i class="fa-regular fa-heart me-1"></i> Dieses Angebot speichern
                                </span>
                                <span class="form-check-bookmark-active">
                                    <i class="fa-solid fa-heart me-1"></i> Gespeichert
                                </span>
                            </label>
                        </div>
                    @else
                        <div class="form-check form-check-bookmark mb-2 mb-sm-0">
                            <input class="form-check-input" type="checkbox" disabled>
                            <label class="form-check-label" for="jobBookmarkCheck">
                                <span class="form-check-bookmark-default">
                                    <i class="fa-regular fa-heart me-1"></i> Dieses Angebot speichern
                                </span>
                                <span class="form-check-bookmark-active">
                                    <i class="fa-solid fa-heart me-1"></i> Gespeichert
                                </span>
                            </label>
                        </div>
                    @endif
                    <!-- end /. checkbbox bookmark -->
                    {{-- <div class="small mt-1">46 people bookmarked this place</div> --}}
                </div>
            </div>
        </div>
    </div>
    <!-- end /. details header -->
        <!-- satart gallery -->
        <div class="container">
            <div class="rounded-4 overflow-hidden">
                <div class="row gx-2 zoom-gallery">
                    {{-- Additional Images --}}
                    @if (!empty($product->product_image))
                        @php
                            $images = json_decode($product->product_image);
                        @endphp
                        {{-- Main Product Thumbnail Image --}}
                        @if (!empty($product->product_thumbnail_image))
                            <div class="col-md-8">
                                <a class="d-block position-relative"
                                    href="{{ asset('images/products/' . $product->product_thumbnail_image) }}">
                                    <img class="img-fluid w-100 thumbnail-image"
                                        src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                        alt="{{ $product->product_name }}">
                                    <div class="position-absolute bottom-0 end-0 mb-3 me-3">
                                        <span
                                            class="align-items-center btn btn-light btn-sm d-flex d-md-none fw-semibold gap-2">
                                            <i class="fa-solid fa-expand"></i>
                                            <span> Fotos ansehen</span>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        @endif
                        <div class="col-md-4 d-none d-md-inline-block">
                            {{-- Assuming additional images are stored in $product->product_image --}}
                            @if ($images)
                                @foreach ($images as $eachImage)
                                    <a class="d-block mb-2" href="{{ asset('images/products/' . $eachImage) }}">
                                        <img class="img-fluid w-100 product-image"
                                            src="{{ asset('images/products/' . $eachImage) }}" alt="Image Description">
                                    </a>
                                @endforeach
                            @endif
                        </div>
                    @else
                        @if (!empty($product->product_thumbnail_image))
                            <div class="col-md-12">
                                <a class="d-block position-relative"
                                    href="{{ asset('images/products/' . $product->product_thumbnail_image) }}">
                                    <img class="img-fluid w-100 thumbnail-image"
                                        src="{{ asset('images/products/' . $product->product_thumbnail_image) }}"
                                        alt="{{ $product->product_name }}">
                                    <div class="position-absolute bottom-0 end-0 mb-3 me-3">
                                        <span class="align-items-center btn btn-dark btn-sm d-flex d-md-none fw-semibold gap-2">
                                            <i class="fa-solid fa-expand"></i>
                                            <span> Fotos ansehen</span>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
                <style>
                    .thumbnail-image {
                        width: 100%;
                        /* Fit width of the container */
                        height: 550px;
                        /* Fixed height */
                        object-fit: cover;
                        /* Ensures the image fills the area without distortion */
                        border-radius: 10px;
                    }

                    .product-image {
                        width: 100%;
                        /* Fit width of the container */
                        height: 273px;
                        /* Fixed height */
                        object-fit: cover;
                        /* Ensures the image fills the area without distortion */
                        border-radius: 10px;
                    }

                    .img-fluid {
                        display: block;
                        /* Ensures no inline gaps */
                    }
                </style>
            </div>
            <div class="d-flex justify-content-end mt-2">
                <span class="small text-dark fw-semibold">Veröffentlicht:</span>
                <span class="small ms-1 text-muted">{{ $product->created_at->format('d M Y') }}</span>
            </div>
        </div>
        <!-- end /. gallery -->
        <!-- start listing details -->
        <div class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 content">
                        <div class="mb-4">
                            <h4 class="fw-semibold fs-3 mb-4">Angebots-<span class="font-caveat text-primary">Details</span></h4>
                            <p>{!! $product->product_description !!}</p>
                        </div>
                        <hr class="my-5">
                        <!-- start reviews section -->
                        <div class="mb-4">
                            <h4 class="fw-semibold fs-3 mb-4">Neueste <span
                                    class="font-caveat text-primary">Bewertungen</span></h4>
                            <div class="border p-4 mb-5 rounded-4">
                                <div class="row g-4 align-items-center">
                                    <div class="col-sm-auto">
                                        <div class="rating-block text-center">
                                            <!-- Start Title -->
                                            <h5 class="font-caveat fs-4 mb-4">Durchschnittliche Benutzerbewertung</h5>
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
                                                        <span
                                                            class="fs-14 fw-semibold rating-points">{{ $stars }}</span>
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
                                                            aria-valuenow="{{ $percentage }}" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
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
                                            alt="..." height="70" width="70"
                                            class="object-fit-cover rounded-circle">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="comment-header d-flex flex-wrap gap-2 mb-3">
                                            <div>
                                                <h4 class="fs-18 mb-0">{{ $review->users->name }}</h4>
                                                <div class="comment-datetime fs-12 text-muted">
                                                    {{ \Carbon\Carbon::parse($review->created_at)->format('d M Y \a\t h:i a') }}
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
                                                        <a href="{{ asset('images/rating/images/' . $image) }}"
                                                            target="_blank"
                                                            class="galary-overlay-hover dark-overlay position-relative d-block overflow-hidden rounded-3 review-image-link">
                                                            <img src="{{ asset('images/rating/images/' . $image) }}"
                                                                alt="" class="img-fluid rounded-3 object-fit-cover"
                                                                height="70" width="112">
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
                        <!-- end /. reviews section -->
                        <hr class="my-5">
                        <!-- Start Comment and Rating Form Section -->

                        <style>
                            .star-rating {
                                display: flex;
                                flex-direction: row-reverse;
                                /* Reverse the visual order */
                                justify-content: flex-end;
                            }

                            .star-rating input[type="radio"] {
                                display: none;
                                /* Hide radio buttons */
                            }

                            .star-rating label.star {
                                font-size: 24px;
                                color: grey;
                                cursor: pointer;
                                margin-right: 5px;
                            }

                            .star-rating input[type="radio"]:checked~label.star,
                            .star-rating label.star:hover,
                            .star-rating label.star:hover~label.star {
                                /* Highlight the current star and all previous stars */
                                color: orange;
                            }
                        </style>
                        <div class="mb-4 mb-lg-0">
                            <h4 class="fw-semibold fs-3 mb-4">Hinterlassen Sie eine <span class="font-caveat text-primary">Bewertung</span>
                            </h4>
                            <form action="{{ route('rating.store') }}" method="POST" class="row g-4"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="pro_id" value="{{ $product->id }}">
                                <!-- Rating Section -->
                                <div class="col-sm-12">
                                    <label class="required fw-medium mb-2">Produkt bewerten</label>
                                    <div class="rating-container">
                                        <div class="star-rating">
                                            <input type="radio" id="5-stars" name="rating" value="5" required>
                                            <label for="5-stars" class="star">★</label>

                                            <input type="radio" id="4-stars" name="rating" value="4">
                                            <label for="4-stars" class="star">★</label>

                                            <input type="radio" id="3-stars" name="rating" value="3">
                                            <label for="3-stars" class="star">★</label>

                                            <input type="radio" id="2-stars" name="rating" value="2">
                                            <label for="2-stars" class="star">★</label>

                                            <input type="radio" id="1-star" name="rating" value="1">
                                            <label for="1-star" class="star">★</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Review Textarea -->
                                <div class="col-sm-12">
                                    <div class="">
                                        <label class="required fw-medium mb-2">Kommentar</label>
                                        <textarea class="form-control" rows="7" placeholder="Schreiben Sie hier Ihre Bewertung" name="review" required></textarea>
                                    </div>
                                </div>

                                <!-- Image Upload -->
                                <div class="col-sm-12">
                                    <label class="fw-medium mb-2">Bilder hochladen (Optional)</label>
                                    <input type="file" name="image[]" multiple class="form-control"
                                        accept=".jpg,.jpeg,.png" style="height: 35px; !important">
                                </div>

                                <!-- Submit Button -->
                                <div class="col-sm-12 text-end">
                                    <button type="submit" class="btn btn-primary">Senden</button>
                                </div>
                            </form>
                        </div>
                        <!-- End Comment and Rating Form Section -->

                    </div>
                    <div class="col-lg-4 ps-xxl-5 sidebar">
                        <!-- start profile card -->
                        <div class="card border-0 p-4 p-xl-5 position-relative profile-card rounded-4 shadow-sm text-center">
                            <!-- profile image -->
                            <div class="bg-cover bg-dark bg-no-repeat js-bg-image overflow-hidden position-absolute profile-card_bg--img start-0 top-0 w-100"
                                data-image-src="{{ $product->vendor->header_image ? asset('images/user-header-image/' . $product->vendor->header_image) : asset('assets/images/profile-cover.jpg') }}"
                                style="background-image: url('{{ $product->vendor->header_image ? asset('images/user-header-image/' . $product->vendor->header_image) : asset('assets/images/profile-cover.jpg') }}');">
                            </div>
                            <div class="border border-3 border-white d-block position-relative profile-image-wrap rounded-circle">
                                <!-- profile photo -->
                                <img src="{{ $product->vendor->avatar ? asset('storage/users-avatar/' . $product->vendor->avatar) : asset('assets/images/avatar/01.jpg') }}"
                                    class="h-100 img-fluid object-fit-cover profile-image rounded-circle w-100" alt="Vendor Avatar">
                                <div class="align-items-center bg-white d-flex end-0 justify-content-center position-absolute rounded-circle star-circle text-primary top-0 btn-icon">
                                    <i class="fa-solid fa-star"></i>
                                </div>
                            </div>

                            <!--profile title-->
                            <h3 class="profile-card__name">{{ $product->vendor->name }}</h3>
                            <div class="profile-card__txt">{{ $product->vendor->country ?? '' }}</div>

                            <!--profile socials-->
                            <div class="card-social d-flex flex-wrap fs-19 gap-3 justify-content-center mb-4 mt-2">
                                @if($product->vendor->user_fb)
                                    <a class="facebook" target="_blank" href="{{ $product->vendor->user_fb }}"><i class="fab fa-facebook"></i></a>
                                @endif
                                @if($product->vendor->user_website)
                                    <a class="globe" target="_blank" href="{{ $product->vendor->user_website }}"><i class="fa fa-globe"></i></a>
                                @endif
                                <!-- Add other social links as needed -->
                            </div>

                            <div class="mb-5">
                                <div class="border-bottom border-top py-3 fs-15">
                                    @if (isset($product->vendor->mobile))
                                        <div class="align-items-center d-flex justify-content-between">
                                            <span class="text-muted">Mobil</span>
                                            <span class="fw-semibold">{{ $product->vendor->mobile}}</span>
                                        </div>
                                    @endif
                                    <div class="align-items-center d-flex justify-content-between mb-2">
                                        <span class="text-muted">Email</span>
                                        <span class="fw-semibold">{{ $product->vendor->email }}</span>
                                    </div>
                                </div>
                                <div class="border-bottom py-3 fs-15">
                                    @if (isset($product->vendor->address))
                                        <div class="align-items-center d-flex justify-content-between mb-2">
                                            <span class="text-muted">Adresse</span>
                                            <span class="fw-semibold">{{ $product->vendor->address }}</span>
                                        </div>
                                    @endif
                                    @if (isset($product->vendor->city))
                                        <div class="align-items-center d-flex justify-content-between mb-2">
                                            <span class="text-muted">Stadt</span>
                                            <span class="fw-semibold">{{ $product->vendor->city }}</span>
                                        </div>
                                    @endif
                                    @if (isset($product->vendor->zip))
                                        <div class="align-items-center d-flex justify-content-between mb-2">
                                            <span class="text-muted">Postleitzahl</span>
                                            <span class="fw-semibold">{{ $product->vendor->zip }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="pt-3 fs-15">
                                    @if ($product->vendor->role_as === 'vendor')
                                        <!-- Product Price Section -->
                                        <div class="row g-0">
                                            <div class="col-sm-12 ps-0 py-3">
                                                @if ($product->product_discount_price)
                                                @php
                                                    $formattedDiscountPrice = number_format($product->product_discount_price, 2, ',', '.');
                                                    $formattedRegularPrice = number_format($product->product_regular_price, 2, ',', '.');
                                                @endphp
                                                <p id="product-price" class="fs-3 fw-bold fw-medium mb-0 text-primary text-center">
                                                    €<span id="price">{{ $formattedDiscountPrice }}</span>
                                                    <del class="text-muted fs-5">€{{ $formattedRegularPrice }}</del>
                                                </p>
                                            @else
                                                @php
                                                    $formattedRegularPrice = number_format($product->product_regular_price, 2, ',', '.');
                                                @endphp
                                                <p id="product-price" class="fs-3 fw-bold fw-medium mb-0 text-primary text-center">
                                                    €<span id="price">{{ $formattedRegularPrice }}</span>
                                                </p>
                                            @endif

                                            </div>
                                        </div>
                                    @endif
                                    @if ($product->vendor->role_as === null)
                                        <!-- Chat and Buy Now -->
                                        <a href="{{ URL('/chatify/' . $product->vendor->id) }}"
                                        class="btn btn-dark w-100" style="margin-bottom: 10px;">
                                            <i class="fa-solid fa-envelope" style="margin-right: 5px;"></i> Nachricht senden
                                        </a>
                                    @elseif ($product->vendor->role_as === 'vendor')
                                        <!-- Example: Adding vendor ID dynamically in the DOM -->
                                        <input type="hidden" id="vendor-id" value="{{ $product->vendor->id }}">
                                        <button type="button" id="buy-now" class="btn btn-primary w-100">
                                            <i class="fa-solid fa-bag-shopping" style="margin-right: 5px;"></i> Jetzt kaufen
                                            <span id="loading-indicator" class="spinner-border spinner-border-sm text-light ms-2"
                                                style="display: none;" role="status" aria-hidden="true"></span>
                                        </button>
                                        <!-- Apply Coupon Section -->
                                        <div class="small text-center mt-2">
                                            <a href="javascript:void(0)" id="apply-coupon-link">Gutschein einlösen?</a>
                                        </div>
                                        <div id="coupon-box" class="mt-3" style="display: none;">
                                            <input type="text" id="coupon-code" class="form-control"
                                                placeholder="Gutscheincode eingeben">
                                            <small id="coupon-message" class="text-muted"></small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            @if($product->vendor->role_as === 'vendor')
                                <!--card buttons (Adjust these as needed)-->
                                <div class="bottom-0 card-btn_wrap g-0 position-absolute row start-0 w-100">
                                    @if (!empty($product->vendor->user_website))
                                        <a href="{{ $product->vendor->user_website }}"
                                        class="align-items-center card-btn col-6 d-flex fs-13 fw-bold gap-2 justify-content-center position-relative text-uppercase">
                                            <span class="text">Webseite</span>
                                            <i class="fa-solid fa-globe fs-18"></i>
                                        </a>
                                    @endif
                                    @if (!empty($product->vendor->user_fb))
                                        <a href="{{ $product->vendor->user_fb }}"
                                        class="align-items-center card-btn col-6 d-flex fs-13 fw-bold gap-2 justify-content-center position-relative text-uppercase">
                                            <span class="text">Facebook</span>
                                            <i class="fab fa-facebook fs-18"></i>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                        <br>
                        <!-- end /. profile card -->
                        @if ($product->vendor->role_as === null)
                            <!-- start pickup times -->
                            <div class="border p-4 rounded-4">
                                <div class="align-items-center d-flex justify-content-between mb-4">
                                    <h4 class="w-semibold mb-0">Abhol-<span class="font-caveat text-primary">Zeit</span></h4>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
                                        class="bi bi-clock" viewBox="0 0 16 16">
                                        <path
                                            d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z">
                                        </path>
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                    </svg>
                                </div>
                                <div class="align-items-center d-flex justify-content-between mb-3">
                                    {{-- <span class="fw-semibold">Monday</span> --}}
                                    <span class="fw-semibold">
                                        @if ($product->pickup_start_time && $product->pickup_end_time)
                                            {{ \Carbon\Carbon::parse($product->pickup_start_time)->format('H:i') }} -
                                            {{ \Carbon\Carbon::parse($product->pickup_end_time)->format('H:i') }}
                                        @else
                                            Abholzeit nicht verfügbar
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <!-- end /. pickup times -->
                        @else
                            <!-- start opening hours -->
                            <div class="border p-4 rounded-4">
                                <div class="align-items-center d-flex justify-content-between mb-4">
                                    <h4 class="w-semibold mb-0">Öffnungs<span class="font-caveat text-primary"> zeiten</span></h4>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"></path>
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"></path>
                                    </svg>
                                </div>
                                <div class="align-items-center d-flex justify-content-between mb-3">
                                    <span class="fw-semibold">Montag</span>
                                    <span class="fs-14">
                                        @if($product->monday_open && $product->monday_close)
                                            {{ date('H:i', strtotime($product->monday_open)) }} - {{ date('H:i', strtotime($product->monday_close)) }}
                                        @else
                                        <span class="fw-semibold text-danger">Geschlossen</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="align-items-center d-flex justify-content-between mb-3">
                                    <span class="fw-semibold">Dienstag</span>
                                    <span class="fs-14">
                                        @if($product->tuesday_open && $product->tuesday_close)
                                            {{ date('H:i', strtotime($product->tuesday_open)) }} - {{ date('H:i', strtotime($product->tuesday_close)) }}
                                        @else
                                        <span class="fw-semibold text-danger">Geschlossen</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="align-items-center d-flex justify-content-between mb-3">
                                    <span class="fw-semibold">Mittwoch</span>
                                    <span class="fs-14">
                                        @if($product->wednesday_open && $product->wednesday_close)
                                            {{ date('H:i', strtotime($product->wednesday_open)) }} - {{ date('H:i', strtotime($product->wednesday_close)) }}
                                        @else
                                        <span class="fw-semibold text-danger">Geschlossen</span>
                                        @endif
                                    </span>
                                </div>
                                    <div class="align-items-center d-flex justify-content-between mb-3">
                                    <span class="fw-semibold">Donnerstag</span>
                                    <span class="fs-14">
                                        @if($product->thursday_open && $product->thursday_close)
                                            {{ date('H:i', strtotime($product->thursday_open)) }} - {{ date('H:i', strtotime($product->thursday_close)) }}
                                        @else
                                        <span class="fw-semibold text-danger">Geschlossen</span>
                                        @endif
                                    </span>
                                </div>
                                    <div class="align-items-center d-flex justify-content-between mb-3">
                                    <span class="fw-semibold">Freitag</span>
                                    <span class="fs-14">
                                        @if($product->friday_open && $product->friday_close)
                                            {{ date('H:i', strtotime($product->friday_open)) }} - {{ date('H:i', strtotime($product->friday_close)) }}
                                        @else
                                        <span class="fw-semibold text-danger">Geschlossen</span>
                                        @endif
                                    </span>
                                </div>
                                    <div class="align-items-center d-flex justify-content-between mb-3">
                                    <span class="fw-semibold">Samstag</span>
                                    <span class="fs-14">
                                        @if($product->saturday_open && $product->saturday_close)
                                            {{ date('H:i', strtotime($product->saturday_open)) }} - {{ date('H:i', strtotime($product->saturday_close)) }}
                                        @else
                                            <span class="fw-semibold text-danger">Geschlossen</span>
                                        @endif
                                    </span>
                                </div>
                                    <div class="align-items-center d-flex justify-content-between mb-3">
                                    <span class="fw-semibold">Sonntag</span>
                                    <span class="fs-14">
                                        @if($product->sunday_open && $product->sunday_close)
                                            {{ date('H:i', strtotime($product->sunday_open)) }} - {{ date('H:i', strtotime($product->sunday_close)) }}
                                        @else
                                        <span class="fw-semibold text-danger">Geschlossen</span>
                                        @endif
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- end /. listing details -->
        <!-- start listings carousel -->
        @if (isset($relatedProducts) && count($relatedProducts) > 0)
            <div class="py-5 position-relative overflow-hidden">
                <div class="container py-4">
                    <div class="row justify-content-center">
                        <div class="col-sm-10 col-md-10 col-lg-8 col-xl-7">
                            <!-- start section header -->
                            <div class="section-header text-center mb-5" data-aos="fade-down">
                                <!-- start subtitle -->
                                <div
                                    class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">
                                    Ähnliche Angebote</div>
                                <!-- end /. subtitle -->
                                <!-- start title -->
                                <h2 class="display-5 fw-semibold mb-3 section-header__title text-capitalize">Ähnliche Angebote,
                                    die Ihnen gefallen könnten</h2>
                                <!-- end /. title -->
                                <!-- start description -->
                                <div class="sub-title fs-16">Entdecken Sie spannende Kategorien. <span
                                        class="text-primary fw-semibold">Finden Sie, was Sie suchen.</span></div>
                                <!-- end /. description -->
                            </div>
                            <!-- end /. section header -->
                        </div>
                    </div>
                    <div class="listings-carousel owl-carousel owl-theme owl-nav-bottom">
                        <!-- start listing card -->
                        @foreach ($relatedProducts as $relatedProduct)
                            <div class="card rounded-3 w-100 flex-fill overflow-hidden">
                                <!-- start card link -->
                                <a href="{{ route('front.product.details', encrypt($relatedProduct->id)) }}"
                                    class="stretched-link"></a>
                                <!-- end /. card link -->

                                <!-- start card image wrap -->
                                <div class="card-img-wrap card-image-hover overflow-hidden">
                                    <img src="{{ asset('images/products/' . $relatedProduct->product_thumbnail_image) }}"
                                        alt="{{ $relatedProduct->product_name }}" class="img-fluid">
                                    <div class="d-flex end-0 gap-2 me-3 mt-3 position-absolute top-0 z-1">
                                        @if (Auth::check())
                                            @php
                                                $countWishlist = \App\Models\Wishlist::where([
                                                    'user_id' => auth()->user()->id,
                                                    'w_product_id' => $relatedProduct->id,
                                                ])->count();
                                            @endphp
                                            <!-- Dynamic Wishlist Button -->
                                            <a href="javascript:void(0)"
                                                class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle updateWishlist"
                                                data-pro_id="{{ $relatedProduct->id }}" data-bs-toggle="tooltip"
                                                data-bs-placement="top" data-bs-title="Lesezeichen setzen">
                                                <!-- Check if product is in wishlist and set correct icon class -->
                                                <i
                                                    class="fa-heart @if ($countWishlist > 0) fa-solid @else fa-regular @endif"></i>
                                            </a>
                                        @else
                                            <!-- If the user is not logged in, show empty heart and redirect to login -->
                                            <a href="javascript:void(0)"
                                                class="btn-icon shadow-sm d-flex align-items-center justify-content-center text-primary bg-light rounded-circle userLogin"
                                                data-bs-toggle="tooltip" data-bs-placement="top"
                                                data-bs-title="Anmelden, um ein Lesezeichen zu setzen">
                                                <i class="fa-regular fa-heart me-1"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <!-- end /. card image wrap -->

                                <div class="d-flex flex-column h-100 position-relative p-4">
                                    <div
                                        class="align-items-center bg-primary d-flex justify-content-center position-absolute rounded-circle text-white">
                                    </div>
                                    <div class="align-items-center d-flex flex-wrap gap-1 text-primary card-start">
                                        <!-- start ratings -->
                                        <i class="fa-solid fa-star"></i>
                                        <!-- end /. ratings -->
                                        <!-- start ratings counter text -->
                                        <span class="fw-medium text-primary">
                                            <span class="fs-5 fw-semibold me-1">
                                                {{ number_format($relatedProduct->average_rating, 1) }}
                                            </span>
                                            ({{ $relatedProduct->reviews_count }} Bewertungen)
                                        </span>
                                        <!-- end /. ratings counter text -->
                                    </div>
                                    <!-- start card title -->
                                    <h4 class="fs-5 fw-semibold mb-0">{{ $relatedProduct->product_name }}</h4>
                                    <p class="location">{{ $relatedProduct->pro_location_name }} &
                                        ({{ $relatedProduct->pro_zipcode }})</p>
                                    <!-- end /. card title -->
                                </div>
                            </div>
                        @endforeach
                        <!-- end /. listing card -->
                    </div>
                    <style>
                        /* Ensuring card's height is consistent */
                        .listings-carousel .card {
                            display: flex;
                            flex-direction: column;
                            height: 100%;
                        }

                        /* Ensuring the card's content stays within the same height */
                        .listings-carousel .card-img-wrap {
                            position: relative;
                            overflow: hidden;
                            height: 200px;
                            /* Fixed height for images */
                        }

                        /* Ensuring text doesn't overflow in the location */
                        .listings-carousel .card .location {
                            white-space: nowrap;
                            /* Prevents the location text from wrapping */
                            overflow: hidden;
                            text-overflow: ellipsis;
                            /* Shows "..." if the location is too long */
                            width: 100%;
                            /* Makes sure it takes full available space */
                        }

                        /* Make sure all the card content fills the available space equally */
                        .listings-carousel .card .d-flex.flex-column {
                            flex-grow: 1;
                            display: flex;
                            justify-content: space-between;
                            /* This makes sure the content is spaced evenly */
                        }
                    </style>
                </div>
            </div>
            <!-- end /. listings carousel -->
        @endif

        @if (isset($vendorProducts) && count($vendorProducts) > 0)
            <!-- start vendor products section -->
            <div class="py-5 position-relative overflow-hidden">
                <div class="container py-4">
                    <div class="row justify-content-center">
                        <div class="col-sm-10 col-md-10 col-lg-8 col-xl-7">
                            <!-- start section header -->
                            <div class="section-header text-center mb-5" data-aos="fade-down">
                                <!-- start subtitle -->
                                <div
                                    class="d-inline-block font-caveat fs-1 fw-medium section-header__subtitle text-capitalize text-primary">
                                    Produkte des Anbieters</div>
                                <!-- end /. subtitle -->
                                <!-- start title -->
                                <h2 class="display-5 fw-semibold mb-3 section-header__title text-capitalize">Weitere Produkte
                                    vom Anbieter {{ $product->vendor->vendor_name }}</h2>
                                <!-- end /. title -->
                                <!-- start description -->
                                <div class="sub-title fs-16">Entdecken Sie ähnliche Produkte von diesem Anbieter.</div>
                                <!-- end /. description -->
                            </div>
                            <!-- end /. section header -->
                        </div>
                    </div>
                    <div class="listings-carousel owl-carousel owl-theme owl-nav-bottom">
                        <!-- start listing card -->
                        @foreach ($vendorProducts as $vendorProduct)
                            <div class="card rounded-3 w-100 flex-fill overflow-hidden">
                                <!-- start card link -->
                                <a href="{{ route('front.product.details', encrypt($vendorProduct->id)) }}"
                                    class="stretched-link"></a>
                                <!-- end /. card link -->

                                <!-- start card image wrap -->
                                <div class="card-img-wrap card-image-hover overflow-hidden">
                                    <img src="{{ asset('images/products/' . $vendorProduct->product_thumbnail_image) }}"
                                        alt="{{ $vendorProduct->product_name }}" class="img-fluid">
                                </div>
                                <!-- end /. card image wrap -->

                                <div class="d-flex flex-column h-100 position-relative p-4">
                                    <div class="align-items-center d-flex flex-wrap gap-1 text-primary card-start">
                                        <!-- start ratings -->
                                        <i class="fa-solid fa-star"></i>
                                        <!-- end /. ratings -->
                                        <!-- start ratings counter text -->
                                        <span class="fw-medium text-primary">
                                            <span
                                                class="fs-5 fw-semibold me-1">{{ number_format($vendorProduct->average_rating, 1) }}</span>
                                            ({{ $vendorProduct->reviews_count }} Bewertungen)
                                        </span>
                                        <!-- end /. ratings counter text -->
                                    </div>
                                    <!-- start card title -->
                                    <h4 class="fs-5 fw-semibold mb-0">{{ $vendorProduct->product_name }}</h4>
                                    <p class="location">{{ $vendorProduct->pro_location_name }} &
                                        ({{ $vendorProduct->pro_zipcode }})</p>
                                    <!-- end /. card title -->
                                </div>
                            </div>
                        @endforeach
                        <!-- end /. listing card -->
                    </div>
                </div>
            </div>
            <!-- end /. vendor products section -->
        @endif

@endsection
