<?php

use App\Http\Controllers\Admin\BrandCommissionController;
use App\Http\Controllers\Admin\ParentSubcategoryController;
use App\Http\Controllers\Admin\ChildSubcategoryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\MainPageSeoController;
use App\Http\Controllers\Admin\WithdrawController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\DashboardController;


use App\Http\Controllers\BaseController;
use App\Http\Controllers\Dashboard\ListingController;
use App\Http\Controllers\Dashboard\OfferController;
use App\Http\Controllers\Dashboard\RatingController;
use App\Http\Controllers\Dashboard\WishlistController;

use App\Http\Controllers\Front\CuponsController;
use App\Http\Controllers\Front\CustomerController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\LoginWithGoogleController;
use App\Http\Controllers\RegisterSellerController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Vendor\ZipCoordinateController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\VendorPaymentController;
use App\Http\Controllers\Vendor\CouponsController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');

require __DIR__ . '/auth.php';

Route::get('/', [HomeController::class, 'index'])->name('home');

//sellerRegistration
Route::get('seller/create', [RegisterSellerController::class, 'index'])->name('seller.create');
Route::post('seller/store', [RegisterSellerController::class, 'store'])->name('seller.store');

Route::get('authorized/google', [LoginWithGoogleController::class, 'redirectToGoogle']);
Route::get('authorized/google/callback', [LoginWithGoogleController::class, 'handleGoogleCallback']);
//admin route
Route::middleware(['auth', 'admin', 'prevent-back-history'])->group(function () {

    Route::post('/admin/payment/toggle-status', [WithdrawController::class, 'toggleStatus'])->name('admin.payment.toggleStatus');

    //main page seo
    Route::get('admin/mainPage_seo/create', [MainPageSeoController::class, 'create'])->name('admin.mainPage_seo.create');
    Route::post('admin/mainPage_seo/store', [MainPageSeoController::class, 'store'])->name('admin.mainPage_seo.store');
    Route::put('admin/mainPage_seo/update/{id}', [MainPageSeoController::class, 'update'])->name('admin.mainPage_seo.update');

    Route::post('/admin/toggle-theme', [DashboardController::class, 'adminToggleTheme']);

    //Admin login
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    //admin Profile Information
    Route::get('admin/view-profile', [DashboardController::class, 'viewProfile'])->name('admin.view.profile');
    Route::get('admin/view-profile-image', [DashboardController::class, 'viewProfileImage'])->name('profile.image.upload');
    Route::get('admin/profile-info/edit/{id}', [DashboardController::class, 'editProInfo'])->name('profile.information.edit');
    Route::put('admin/profile-info/update/{id}', [DashboardController::class, 'updateProInfo'])->name('profile.information.update');
    Route::put('admin/profile-image/store', [DashboardController::class, 'proImageStore'])->name('profile.image.store');

    //Slider
    Route::resource('admin/slider', SliderController::class);
    Route::get('admin/slider/delete/{id}', [SliderController::class, 'deleteSlider'])->name('admin.slider.delete');

    //Category
    Route::resource('admin/category', CategoryController::class);
    Route::get('admin/category/delete/{id}', [CategoryController::class, 'deleteCat'])->name('admin.category.delete');

    //parent-sub-Category
    Route::get('create/admin/parent-sub-category/', [ParentSubcategoryController::class, 'view'])->name('admin.parent-sub-category');
    Route::get('admin/parent-sub-category/list', [ParentSubcategoryController::class, 'index'])->name('admin.parent-sub-category.list');
    Route::post('store/admin/parent-sub-category/', [ParentSubcategoryController::class, 'store'])->name('admin.parent-sub-category.store');
    Route::get('edit/admin/parent-sub-category/{id}', [ParentSubcategoryController::class, 'edit'])->name('admin.parent-sub-category.edit');
    Route::post('update/admin/parent-sub-category/{id}', [ParentSubcategoryController::class, 'update'])->name('admin.parent-sub-category.update');
    Route::get('delete/admin/parent-sub-category/{id}', [ParentSubcategoryController::class, 'delete'])->name('admin.parent-sub-category.delete');

    //child-sub-Category
    Route::get('create/admin/child-sub-category/', [ChildSubcategoryController::class, 'view'])->name('admin.child-sub-category');
    Route::get('admin/child-sub-category/list', [ChildSubcategoryController::class, 'index'])->name('admin.child-sub-category.list');
    Route::post('store/admin/child-sub-category/', [ChildSubcategoryController::class, 'store'])->name('admin.child-sub-category.store');
    Route::get('edit/admin/child-sub-category/{id}', [ChildSubcategoryController::class, 'edit'])->name('admin.child-sub-category.edit');
    Route::post('update/admin/child-sub-category/{id}', [ChildSubcategoryController::class, 'update'])->name('admin.child-sub-category.update');
    Route::get('delete/admin/child-sub-category/{id}', [ChildSubcategoryController::class, 'delete'])->name('admin.child-sub-category.delete');

    //ajax parent category data fetch
    Route::get('/get/parent_sub_cat-list/{id}', [ChildSubcategoryController::class, 'getSubCat']);

    //ajax child category data fetch
    Route::get('/get/child_sub_cat-list/{id}', [ChildSubcategoryController::class, 'getChildSubCat']);

    //brand_commission
    Route::resource('brand-commission', BrandCommissionController::class);
    Route::get('admin/brand-commission/delete/{id}', [BrandCommissionController::class, 'deleteBrandCommissionList'])->name('admin.brandCommission.delete');


    //orderlist
    Route::get('admin/order-list', [OrderController::class, 'index'])->name('order.index');
    Route::get('admin/order/details/{id}', [OrderController::class, 'show'])->name('admin.order.show');
    Route::put('admin/order/{id}/{status}', [OrderController::class, 'change_status'])->name('admin.order.change.status');
    Route::get('admin/orders/export/{status}', [OrderController::class, 'export'])->name('admin.order.export');

    //Invoice
    Route::get('invoice/{id}', [OrderController::class, 'invoice'])->name('invoice');

    //Invoice pdf
    Route::get('pdf/{id}', [OrderController::class, 'invoicePdf'])->name('invoice-pdf');

    //Invoice print
    Route::get('print/{id}', [OrderController::class, 'invoicePrint'])->name('invoice-print');

    // Sales Report
    Route::get('daily/report', [OrderController::class, 'dailyReport'])->name('daily.report');
    Route::get('daily/report/details/{id}', [OrderController::class, 'salesDetails'])->name('admin.sales.details');
    Route::get('monthly/report', [OrderController::class, 'monthlyReport'])->name('monthly.report');
    Route::get('yearly/report', [OrderController::class, 'yearlyReport'])->name('yearly.report');

    //Withdraw
    Route::get('admin/withdraw', [WithdrawController::class, 'index'])->name('withdraw.index');
    Route::get('admin/withdraw/edit/{id}', [WithdrawController::class, 'withdrawEdit'])->name('admin.withdrawl.edit');
    Route::post('admin/withdraw/update/{id}', [WithdrawController::class, 'withdrawUpdate'])->name('admin.withdrawl.update');
    Route::get('admin/withdraw/details/{id}', [WithdrawController::class, 'withdrawDetails'])->name('admin.withdrawl.details');

});


//vendor route
Route::middleware(['auth', 'vendor', 'prevent-back-history'])->group(function () {

    //Coupons Route
    Route::match(['get', 'post'], '/vendor/add-coupon', [CouponsController::class, 'addCoupon'])->name('add-coupon');
    Route::match(['get', 'post'], '/vendor/view-coupons', [CouponsController::class, 'viewCoupons'])->name('view-coupons');
    Route::match(['get', 'post'], '/vendor/edit-coupon/{id}', [CouponsController::class, 'editCoupon'])->name('edit-coupons');
    Route::get('/vendor/delete-coupon/{id}', [CouponsController::class, 'deleteCoupon'])->name('delete-coupon');
    Route::post('/vendor/update-coupon-status', [CouponsController::class, 'updateStatus'])->name('update-coupon-status');

    Route::get('vendor/payment/create', [VendorPaymentController::class, 'create'])->name('vendor.payment.create');
    Route::post('vendor/payment/store', [VendorPaymentController::class, 'store'])->name('vendor.payment.store');
    Route::put('vendor/payment/update/{id}', [VendorPaymentController::class, 'update'])->name('vendor.payment.update');

    Route::post('/toggle-theme', [\App\Http\Controllers\Vendor\DashboardController::class, 'toggleTheme']);

    Route::get('vendor/dashboard', [\App\Http\Controllers\Vendor\DashboardController::class, 'index'])->name('vendor.dashboard');

    //admin Profile Information
    Route::get('vendor/view-profile', [\App\Http\Controllers\Vendor\DashboardController::class, 'viewProfile'])->name('vendor.view.profile');
    Route::get('vendor/view-profile-image', [\App\Http\Controllers\Vendor\DashboardController::class, 'viewProfileImage'])->name('vendor.profile.image.upload');
    Route::get('vendor/profile-info/edit/{id}', [\App\Http\Controllers\Vendor\DashboardController::class, 'editProInfo'])->name('vendor.profile.information.edit');
    Route::put('vendor/profile-info/update/{id}', [\App\Http\Controllers\Vendor\DashboardController::class, 'updateProInfo'])->name('vendor.profile.information.update');
    Route::put('vendor/profile-image/store', [\App\Http\Controllers\Vendor\DashboardController::class, 'proImageStore'])->name('vendor.profile.image.store');
    //user profile header image upload
    Route::post('/vendor/upload-header-image', [\App\Http\Controllers\Vendor\DashboardController::class, 'uploadHeaderImage'])->name('vendor.upload.header.image');


    //products
    Route::resource('vendor/products', ProductController::class);
    Route::get('vendor/expired/products', [ProductController::class, 'expired'])->name('products.expired');
    Route::get('vendor/products/delete/{id}', [ProductController::class, 'delete'])->name('products.delete');
    Route::get('vendor/products/details/{id}', [ProductController::class, 'details'])->name('vendor.product.details');

    //fetch zip code for a vendor
    Route::post('/get-locations', [ZipCoordinateController::class, 'getLocations'])->name('get.locations');


    //ajax parent category data fetch
    Route::get('/vendor/get/parent_sub_cat-list/{id}', [\App\Http\Controllers\Vendor\ChildSubcategoryController::class, 'getSubCat']);

    //ajax child category data fetch
    Route::get('/vendor/get/child_sub_cat-list/{id}', [\App\Http\Controllers\Vendor\ChildSubcategoryController::class, 'getChildSubCat']);


    //stock Update
    Route::get('stock/product/', [ProductController::class, 'productList'])->name('stock.product');
    Route::get('stock/edit/{id}', [ProductController::class, 'stockEdit'])->name('stock.edit');
    Route::put('stock/update/{id}', [ProductController::class, 'stockUpdate'])->name('stock.update');

    //order
    Route::get('vendor/order-list', [\App\Http\Controllers\Vendor\OrderController::class, 'index'])->name('vendor.order.index');
    Route::get('vendor/order/details/{id}', [\App\Http\Controllers\Vendor\OrderController::class, 'show'])->name('vendor.order.show');

    //Invoice
    Route::get('vendor/invoice/{id}', [\App\Http\Controllers\Vendor\OrderController::class, 'invoice'])->name('vendor.invoice');

    //Invoice print
    Route::get('vendor/invoice/print/{id}', [\App\Http\Controllers\Vendor\OrderController::class, 'invoicePrint'])->name('vendor.invoice-print');

    // Sales Report
    Route::get('vendor/daily/report', [\App\Http\Controllers\Vendor\OrderController::class, 'dailyReport'])->name('vendor.daily.report');
    Route::get('vendor/monthly/report', [\App\Http\Controllers\Vendor\OrderController::class, 'monthlyReport'])->name('vendor.monthly.report');
    Route::get('vendor/yearly/report', [\App\Http\Controllers\Vendor\OrderController::class, 'yearlyReport'])->name('vendor.yearly.report');

    //withdraw
    Route::get('pay-out/info', [\App\Http\Controllers\Vendor\WithdrawController::class, 'info'])->name('vendor.payout.info');
    Route::post('bank_info/store', [\App\Http\Controllers\Vendor\WithdrawController::class, 'store'])->name('bank_info.store');
    Route::get('bank_info/edit/{id}', [\App\Http\Controllers\Vendor\WithdrawController::class, 'edit'])->name('bank_info.edit');
    Route::post('bank_info/update/{id}', [\App\Http\Controllers\Vendor\WithdrawController::class, 'update'])->name('bank_info.update');
    Route::get('withdraw/create', [\App\Http\Controllers\Vendor\WithdrawController::class, 'withdrawCreate'])->name('vendor.withdrawl.create');
    Route::post('withdraw/store', [\App\Http\Controllers\Vendor\WithdrawController::class, 'withdrawRequestStore'])->name('withdraw.request.store');
    Route::get('withdraw', [\App\Http\Controllers\Vendor\WithdrawController::class, 'withdrawIndex'])->name('vendor.withdrawl.index');
    Route::get('withdraw/edit/{id}', [\App\Http\Controllers\Vendor\WithdrawController::class, 'withdrawEdit'])->name('vendor.withdrawl.edit');
    Route::post('withdraw/update/{id}', [\App\Http\Controllers\Vendor\WithdrawController::class, 'withdrawUpdate'])->name('vendor.withdrawl.update');
    Route::get('withdraw/details/{id}', [\App\Http\Controllers\Vendor\WithdrawController::class, 'withdrawDetails'])->name('vendor.withdrawl.details');

});

//front route
Route::middleware('prevent-back-history')->group(function () {
    Route::get('/search-products', [HomeController::class, 'searchProductNames'])->name('search.product-names');
    Route::get('/search-locations', [HomeController::class, 'searchZipcodeNames'])->name('search.locations');
    Route::get('/product/search', [\App\Http\Controllers\Front\ProductController::class, 'search'])->name('product.search');
    Route::get('/front/categories', [HomeController::class, 'seeallcategories'])->name('front.allcategories');

    Route::get('/disclosure', [HomeController::class, 'disclosure'])->name('front.disclosure');
    Route::get('/faq', [HomeController::class, 'faq'])->name('front.faq');
    Route::get('/aboutus', [HomeController::class, 'aboutus'])->name('front.aboutus');
    Route::get('/blog', [HomeController::class, 'blog'])->name('front.blog');
    Route::get('/front/contact-us', [HomeController::class, 'contactus'])->name('front.contactus');
    Route::post('/fornt/contact-us/store', [HomeController::class, 'contactusStore'])->name('front.contactus.store');
    Route::get('/general-terms-condition', [HomeController::class, 'generalTermsCondition'])->name('front.general-terms-condition');
    Route::get('/privecy-policy', [HomeController::class, 'privecyPolicy'])->name('front.privecy-policy');


    //prpduct details route
    Route::get('/front/product/details/{id}', [\App\Http\Controllers\Front\ProductController::class, 'productDetails'])->name('front.product.details');

    //product rating
    Route::post('/rating-store', [\App\Http\Controllers\Front\RatingController::class, 'addRating'])->name('rating.store');

    //coupon apply in ajax
    Route::post('/cart/apply-coupon', [CuponsController::class, 'applyCoupon']);

    //coupon apply in php
    Route::post('/cart/apply-coupon/php', [CuponsController::class, 'applyCouponPhp'])->name('cart.applyCoupon.php');

    //front cusstomer reg/login
    Route::resource('customer', CustomerController::class);

    //wishlist route
    Route::post('/update-wish-list', [HomeController::class, 'updateWishlist']);
    Route::get('/wishlist-count', [HomeController::class, 'getWishlistCount'])->name('wishlist.count');
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');

    Route::post('/apply-coupon', [\App\Http\Controllers\Front\CuponsController::class, 'applyCoupon'])->name('apply.coupon');


    Route::post('/initiate-payment', [\App\Http\Controllers\Front\PaymentController::class, 'initiatePayment'])->name('payment.initiate');
    Route::post('/webhooks/mollie', [\App\Http\Controllers\Front\PaymentController::class, 'handleWebhookNotification'])->name('webhooks.mollie');
    Route::get('/order-success', [\App\Http\Controllers\Front\PaymentController::class, 'paymentSuccess'])->name('order.success');
    Route::get('/vendor-payout-success', [\App\Http\Controllers\Front\PaymentController::class, 'payoutSuccess'])->name('vendor.payout.success');
    Route::post('/vendor-payout-webhook', [\App\Http\Controllers\Front\PaymentController::class, 'payoutWebhook'])->name('vendor.payout.webhook');
});

Route::get('/check-auth', function () {
    return response()->json(['authenticated' => Auth::check()]);
});




//Customer Account information
Route::middleware('auth', 'prevent-back-history')->group(function () {

    Route::post('/front/toggle-theme', [\App\Http\Controllers\Front\DashboardController::class, 'frontToggleTheme']);

    //user profile header image upload
    Route::post('/user/upload-header-image', [\App\Http\Controllers\Front\DashboardController::class, 'uploadHeaderImage'])->name('user.upload.header.image');

    // Route::match(['get','post'],'/checkout','Front\CheckoutController@index')->name('checkout');
    Route::get('dashboard/{id}', [\App\Http\Controllers\Front\DashboardController::class, 'index'])->name('customer.dashboard');
    Route::get('customer/edit/profile/{id}', [\App\Http\Controllers\Front\DashboardController::class, 'editProfile'])->name('customer.edit.profile');
    Route::post('customer/update/profile/{id}', [\App\Http\Controllers\Front\DashboardController::class, 'updateProfile'])->name('customer.update.profile');
    //add listing
    Route::get('front/listing/create', [ListingController::class, 'create'])->name('front.addlisting.create');
    Route::post('front/listing/store', [ListingController::class, 'store'])->name('front.addlisting.store');
    Route::get('front/listing/index', [ListingController::class, 'index'])->name('front.addlisting.index');
    Route::get('front/listing/edit/{id}', [ListingController::class, 'edit'])->name('front.addlisting.edit');
    Route::post('front/listing/update/{id}', [ListingController::class, 'update'])->name('front.addlisting.update');
    Route::get('front/listing/delete/{id}', [ListingController::class, 'delete'])->name('front.addlisting.delete');

    //create offer
    Route::get('front/offer/create', [OfferController::class, 'create'])->name('front.offer.create');
    Route::post('front/offer/store', [OfferController::class, 'store'])->name('front.offer.store');
    Route::get('front/offer/index', [OfferController::class, 'index'])->name('front.offer.index');
    Route::get('front/offer/get', [OfferController::class, 'get'])->name('front.offer.get');
    Route::get('front/offer/edit/{id}', [OfferController::class, 'edit'])->name('front.offer.edit');
    Route::put('front/offer/update/{id}', [OfferController::class, 'update'])->name('front.offer.update');
    Route::post('front/offer/status/{id}', [OfferController::class, 'statusUpdate'])->name('front.offer.statusUpdate');
    Route::delete('/offer/{id}', [OfferController::class, 'destroy'])->name('front.offer.destroy');


    //customer chatbox
    Route::get('/chatify/{id}', [\App\Http\Controllers\Front\DashboardController::class, 'chatbox'])->name('customer.chatbox');

    //customer wishlist
    Route::get('front/customer/wishlist', [WishlistController::class, 'getWishlist'])->name('customer.wishlist.index');
    Route::delete('/wishlist/remove/{id}', [WishlistController::class, 'removeWishlistItem'])->name('customer.wishlist.remove');

    //customer order
    Route::get('front/customer/order', [\App\Http\Controllers\Dashboard\OrderController::class, 'index'])->name('customer.order.index');
    Route::get('front/customer/order/details/{id}', [\App\Http\Controllers\Dashboard\OrderController::class, 'details'])->name('customer.order.details');
    Route::get('front/customer/order/print/{id}', [\App\Http\Controllers\Dashboard\OrderController::class, 'print'])->name('customer.order.print');

    //customer ratings
    Route::get('front/customer/ratings', [RatingController::class, 'customerFeedback'])->name('customer.ratings.index');
    Route::get('front/customer/ratings/details/{id}', [RatingController::class, 'getProductRatingsDetails'])->name('customer.ratings.details');
    Route::get('front/yourFeedback', [RatingController::class, 'yourFeedback'])->name('your.ratings.index');
    Route::get('front/customer/ratings/{id}/edit', [RatingController::class, 'edit'])->name('customer.ratings.edit');
    Route::put('front/customer/ratings/update/{id}', [RatingController::class, 'update'])->name('customer.ratings.update');
    Route::get('front/customer/ratings/delete/{id}', [RatingController::class, 'destroy'])->name('customer.ratings.destroy');

    //fetch zip code for a vendor
    Route::post('/get-locations', [ZipCoordinateController::class, 'getLocations'])->name('get.locations');


    //ajax parent category data fetch
    Route::get('/vendor/get/parent_sub_cat-list/{id}', [\App\Http\Controllers\Vendor\ChildSubcategoryController::class, 'getSubCat']);

    //ajax child category data fetch
    Route::get('/vendor/get/child_sub_cat-list/{id}', [\App\Http\Controllers\Vendor\ChildSubcategoryController::class, 'getChildSubCat']);


});
