<!-- Start of Footer -->
<footer class="footer">
    <div class="footer-newsletter pt-6 pb-6" style="background-color: darkgrey">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-xl-5 col-lg-6">
                    <div class="icon-box icon-box-side text-white">
                        <div class="icon-box-icon d-inline-flex">
                            <i class="w-icon-envelop3"></i>
                        </div>
                        <div class="icon-box-content">
                            <h4 class="icon-box-title text-white text-uppercase mb-0">@lang('public.subscribe_newsletter')</h4>
                            <p class="text-white">@lang('public.latest_info')</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6 col-md-9 mt-4 mt-lg-0 ">
                    <form action="#" method="get" class="input-wrapper input-wrapper-inline input-wrapper-rounded">
                        <input type="email" class="form-control mr-2 bg-white" name="email" id="email"
                               placeholder="@lang('public.email_placeholder')" />
                        <button class="btn btn-dark btn-rounded" type="submit">@lang('public.subscribe_button')<i
                                class="w-icon-long-arrow-right"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-lg-4 col-sm-6">
                    <div class="widget widget-about">
                        <a href="{{ route('Home') }}" class="logo-footer">
                            {{-- <img src="{{asset('front/assets/images/logo.webp')}}" alt="logo" width="300" height="45" /> --}}
                        </a>
                        <div class="widget-body">
                            <p class="widget-about-title" style="margin-bottom: 0px!important;">Prokauf Handels GmbH</p>
                            <p class="widget-about-title" style="margin-bottom: 0px!important;">Gustav-Mahler Promenade 5</p>
                            <p class="widget-about-title" style="margin-bottom: 0px!important;">AT 5020 Salzburg</p>
                            <br>
                            <div class="social-icons social-icons-colored">
                                <a href="https://www.facebook.com/profile.php?id=61565342429701" class="social-icon social-facebook w-icon-facebook"></a>
                                <a href="javascript:void(0)" class="social-icon social-twitter w-icon-twitter"></a>
                                <a href="javascript:void(0)" class="social-icon social-instagram w-icon-instagram"></a>
                                <a href="javascript:void(0)" class="social-icon social-youtube w-icon-youtube"></a>
                                <a href="javascript:void(0)" class="social-icon social-pinterest w-icon-pinterest"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h3 class="widget-title">@lang('public.help_support')</h3>
                        <ul class="widget-body">
                            <li><a href="{{ route('termsCondition') }}">@lang('public.terms_conditions')</a></li>
                            <li><a href="{{ route('customer.orders') }}">@lang('public.order_history')</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h3 class="widget-title">@lang('public.customer_service')</h3>
                        <ul class="widget-body">
                            <li><a href="{{ route('customer.orders') }}">@lang('public.my_account')</a></li>
                            <!-- <li><a href="javascript:void(0)">@lang('public.faq')</a></li>
                            <li><a href="javascript:void(0)">@lang('public.help_center')</a></li> -->
                            <li><a href="{{ route('trackOrder') }}">@lang('public.track_order')</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h4 class="widget-title">@lang('public.corporation')</h4>
                        <ul class="widget-body">
                            <li><a href="{{ route('investorrelation') }}">Impressum</a></li>
                            <li><a href="{{ route('aboutus') }}">@lang('public.about_us')</a></li>
                            <li><a href="{{ route('privacypolicy') }}">@lang('public.privacy_policy')</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h4 class="widget-title">@lang('public.why_choose_us')</h4>
                        <ul class="widget-body">
                            <li><a href="{{ route('blog') }}">@lang('public.blog')</a></li>
                            <li><a href="{{ route('contactus') }}">@lang('public.contact_us')</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-left">
                <p class="copyright">Copyright © <script>document.write(new Date().getFullYear());</script>
                    @lang('public.company_name'). @lang('public.all_rights_reserved').</p>
            </div>
            <div class="footer-right">
                <!-- <span class="payment-label mr-lg-8">@lang('public.safe_payment')</span> -->
                <figure class="payment">
                    <img src="{{asset('front/assets/images/ssl-mobile.webp')}}" alt="payment" width="350" height="25" />
                </figure>
            </div>
        </div>
    </div>
</footer>
<!-- End of Footer -->

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/393333263488" class="whatsapp-button" target="_blank">
    <img src="{{asset('front/assets/images/whatsapp-icon.png')}}" alt="WhatsApp" />
</a>

<!-- Add this CSS to style the floating button -->
<style>
.whatsapp-button {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #25D366; /* WhatsApp green color */
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    padding: 10px;
    z-index: 1000;
}

.whatsapp-button img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
}
</style>
