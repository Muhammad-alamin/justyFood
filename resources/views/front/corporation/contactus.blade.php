@extends('front.layouts.master')

@section('content')
    <!-- start page header -->
    <section class="dark-overlay hero mx-3 overflow-hidden position-relative py-4 py-lg-5 rounded-4 text-white">
        <img class="bg-image" src="{{ asset('front/assets/images/contactusbanner.png') }}" alt="Image">
        <div class="container overlay-content py-5">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6 col-lg-6">
                    <!-- start section header -->
                    <div class="section-header" data-aos="fade-down">
                        <!-- start description -->
                        <div class="bg-primary d-inline-block fs-14 mb-3 px-4 py-2 rounded-5 sub-title text-uppercase">Contact us</div>
                        <!-- end /. section header sub title -->
                        <!-- start section header -->
                        <h2 class="display-4 fw-semibold mb-3 section-header__title text-capitalize">Do you have any<br> questions?
                            <span class="font-caveat text-white">Let us Know!</span>
                        </h2>
                        <!-- end /. section header title -->
                        <p class="mb-0">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
                    </div>
                    <!-- end /. section header -->
                </div>
                <div class="col-md-5 col-lg-4">
                    <h5 class="fw-bold mb-4">General contact</h5>
                    <div class="mb-5">
                        <div>1123 Fictional St, San Francisco<br class="d-none d-xxl-block"> , CA 94103</div>
                        <div class="mt-4">
                            <a class="d-block fw-medium mb-1" href="#">
                                <i class="fa-solid fa-phone me-2"></i><span>(123) 456-7890</span>
                            </a>
                            <a class="email-link d-block fw-medium" href="#">
                                <i class="fa-solid fa-envelope me-2"></i>
                                hello@justyfood.de
                            </a>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-4">follow us</h5>
                    <div class="d-flex gap-3">
                        <a href="javascript:void(0)" class="fb d-flex align-items-center justify-content-center fs-19 rounded mr-2">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="javascript:void(0)" class="tw d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="javascript:void(0)" class="ins d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-instagram"></i></a>
                        <a href="javascript:void(0)" class="pr d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                        <a href="javascript:void(0)" class="li d-flex align-items-center justify-content-center fs-21 rounded mr-2">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end /. page header -->
    <div class="py-5 bg-light mx-3 rounded-4 my-3">
        <div class="container py-5">
            <div class="row justify-content-between">
                <div class="col-md-6 col-xl-5">
                    <h3 class="h1 mb-4 font-caveat text-primary">My contact data</h3>
                    <!-- Start Form Group -->
                    <form action="{{ route('front.contactus.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="required fw-medium mb-2">Full Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="David Hall" required>
                        </div>
                        <div class="mb-4">
                            <label class="required fw-medium mb-2">Your Email</label>
                            <input type="email" name="customer_email" class="form-control" placeholder="hello@email.com" required>
                        </div>
                </div>
                <div class="col-md-6 col-xl-5">
                    <h3 class="h1 mb-4 font-caveat text-primary">My message</h3>
                    <div class="mb-4">
                        <label class="required fw-medium mb-2">Your Comments</label>
                        <textarea name="description" class="form-control" rows="7" placeholder="Tell us what we can help you with!" required></textarea>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="authorize_data" value="1" id="flexCheckDefault" required>
                        <label class="form-check-label" for="flexCheckDefault">
                            YES, I AUTHORIZE THE USE OF MY PERSONAL DATA IN ACCORDANCE WITH THE PRIVACY POLICY DESCRIBED ON THE WEBSITE.
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2 mt-4">
                        <span>Send message</span>
                        <span class="vr"></span>
                        <i class="fa-arrow-right fa-solid fs-14"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
