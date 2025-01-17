<?php

use App\Http\Controllers\Admin\BrandCommissionController;
use App\Http\Controllers\Admin\ParentSubcategoryController;
use App\Http\Controllers\Admin\ChildSubcategoryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\CouponsController;
use App\Http\Controllers\Admin\MainPageSeoController;
use App\Http\Controllers\Admin\WithdrawController;
use App\Http\Controllers\Dashboard\ListingController;
use App\Http\Controllers\Dashboard\OfferController;
use App\Http\Controllers\Dashboard\RatingController;
use App\Http\Controllers\Dashboard\WishlistController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CuponsController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Front\CustomerController;
use App\Http\Controllers\LoginWithGoogleController;
use App\Http\Controllers\RegisterSellerController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\VendorPaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Vendor\ZipCoordinateController;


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

    //customer Message
    Route::get('admin/customer-message', 'Admin\CustomerMessageController@index')->name('admin.customerMessage');
    Route::get('admin/send-message/customer/{id}', 'Admin\CustomerMessageController@show')->name('admin.sendMessage.customer');
    Route::get('admin/message/details/{id}', 'Admin\CustomerMessageController@details')->name('admin.customerMessage.details');
    //    Route::get('customer/delete/{id}','Admin\CustomerMessageController@delete')->name('delete.customer.message');
    Route::post('admin/customer-send-email', 'Admin\CustomerMessageController@sendEmail')->name('admin.customer.send.message');

    //backup Controller
    Route::resource('backups', 'Admin\BackupController');
    Route::get('backups/download/{file_name}', 'Admin\BackupController@download')->name('backups.download');
    Route::post('backups/clean', 'Admin\BackupController@clean')->name('backups.clean');

    //Cache clear
    Route::post('admin/cache-clear', 'Admin\CacheController@cacheclear')->name('admin.cacheClear');

    //Admin login
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    //admin Profile Information
    Route::get('admin/view-profile', [DashboardController::class, 'viewProfile'])->name('admin.view.profile');
    Route::get('admin/view-profile-image', [DashboardController::class, 'viewProfileImage'])->name('profile.image.upload');
    Route::get('admin/profile-info/edit/{id}', [DashboardController::class, 'editProInfo'])->name('profile.information.edit');
    Route::put('admin/profile-info/update/{id}', [DashboardController::class, 'updateProInfo'])->name('profile.information.update');
    Route::put('admin/profile-image/store', [DashboardController::class, 'proImageStore'])->name('profile.image.store');

    // user
    Route::resource('user', 'Admin\UserController');
    Route::get('admin/vendor/delete/{id}', 'Admin\UserController@delete')->name('admin.vendor.delete');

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

    // Route::resource('admin/parent-sub-category', 'Admin\ParentSubCategoryController');
    // Route::get('admin/parent-sub-category/delete/{id}', 'Admin\ParentSubCategoryController@deleteParentSubCat')->name('admin.parent-sub-category.delete');

    // //child-sub-Category
    // Route::resource('admin/child-sub-category', 'Admin\ChildSubCategoryController');
    // Route::get('admin/child-sub-category/delete/{id}', 'Admin\ChildSubCategoryController@deleteChildSubCat')->name('admin.child-sub-category.delete');


    //professional category route
    Route::get('admin/professional_category/create', 'Admin\ProfessionalCategoryController@create')->name('admin.professional_category.create');
    Route::post('admin/professional_category/store', 'Admin\ProfessionalCategoryController@store')->name('admin.professional_category.store');
    Route::get('admin/professional_category/list', 'Admin\ProfessionalCategoryController@index')->name('admin.professional_category.index');
    Route::get('admin/professional_category/edit/{id}', 'Admin\ProfessionalCategoryController@edit')->name('admin.professional_category.edit');
    Route::post('admin/professional_category/update/{id}', 'Admin\ProfessionalCategoryController@update')->name('admin.professional_category.update');
    Route::get('admin/professional_category/delete/{id}', 'Admin\ProfessionalCategoryController@delete')->name('admin.professional_category.delete');

    //professional category product route
    Route::get('admin/professional_category_product/create', 'Admin\ProfessionalCategoryProductController@create')->name('admin.professional_category_product.create');
    Route::post('admin/professional_category_product/store', 'Admin\ProfessionalCategoryProductController@store')->name('admin.professional_category_product.store');
    Route::get('admin/professional_category_product/list', 'Admin\ProfessionalCategoryProductController@index')->name('admin.professional_category_product.index');
    Route::get('admin/professional_category_product/edit/{id}', 'Admin\ProfessionalCategoryProductController@edit')->name('admin.professional_category_product.edit');
    Route::post('admin/professional_category_product/update/{id}', 'Admin\ProfessionalCategoryProductController@update')->name('admin.professional_category_product.update');
    Route::get('admin/professional_category_product/delete/{id}', 'Admin\ProfessionalCategoryProductController@delete')->name('admin.professional_category_product.delete');

    //Advertisement-banner
    Route::resource('advertisement-banner', 'Admin\BannerController');
    Route::get('advertisement-banner/delete/{id}', 'Admin\BannerController@deleteBanner')->name('advertisement-banner.delete');

    //brand_commission
    Route::resource('brand-commission', BrandCommissionController::class);
    Route::get('admin/brand-commission/delete/{id}', [BrandCommissionController::class, 'deleteBrandCommissionList'])->name('admin.brandCommission.delete');

    Route::get('/get/user-list/{id}', 'Admin\BrandCommissionController@getBrand');

    //delivery_charge
    Route::resource('delivery_charge', 'Admin\DeliveryChargeController');
    Route::get('admin/delivery_charge/delete/{id}', 'Admin\DeliveryChargeController@delete')->name('admin.delivery_charge.delete');

    //vat
    Route::get('admin/vat/create', 'Admin\VatController@create')->name('admin.vat.create');
    Route::post('admin/vat/store', 'Admin\VatController@store')->name('admin.vat.store');
    Route::get('admin/vat/list', 'Admin\VatController@index')->name('admin.vat.index');
    Route::get('admin/vat/edit/{id}', 'Admin\VatController@edit')->name('admin.vat.edit');
    Route::post('admin/vat/update/{id}', 'Admin\VatController@update')->name('admin.vat.update');
    Route::get('admin/vat/delete/{id}', 'Admin\VatController@delete')->name('admin.vat.delete');


    //Sub Category
    Route::resource('sub-category', 'Admin\SubCategoryController');

    //Campaign
    Route::resource('campaign', 'Admin\CampaignController');
    Route::get('admin/campaign/delete/{id}', 'Admin\CampaignController@delete')->name('admin.campaign.delete');


    //brands
    Route::resource('admin/Brand', 'Admin\CreateBrandController');
    Route::get('admin/Brand/destroy/{id}', 'Admin\CreateBrandController@delete')->name('admin.brand.delete');

    //Create new products
    Route::get('admin/products/create', 'Admin\CreateProductController@create')->name('admin.products.create');
    Route::post('admin/products/store', 'Admin\CreateProductController@store')->name('admin.products.store');
    Route::get('admin/products/list', 'Admin\CreateProductController@index')->name('admin.products.index');
    Route::get('admin/products/edit/{id}', 'Admin\CreateProductController@edit')->name('admin.products.edit');
    Route::post('admin/products/update/{id}', 'Admin\CreateProductController@update')->name('admin.products.update');
    Route::get('admin/Products/delete/{id}', 'Admin\CreateProductController@delete')->name('admin.products.delete');
    Route::get('admin/Products/details/{id}', 'Admin\CreateProductController@details')->name('admin.product.details');

    //subscriber view
    Route::get('subscriber', 'Admin\SubscriberController@index')->name('admin.subscriber');
    Route::get('send-message/subscriber/{id}', 'Admin\SubscriberController@show')->name('sendMessage.subscriber');
    Route::get('subscriber/delete/{id}', 'Admin\SubscriberController@delete')->name('delete.subscriber');
    Route::post('subscribe-send-email', 'Admin\SubscriberController@sendEmail')->name('subscriber.send.message');

    //brands approval
    Route::get('brand/approval', 'Admin\BrandController@index')->name('admin.brand.approval');
    Route::get('brand/edit/{id}', 'Admin\BrandController@edit')->name('admin.brand.edit');
    Route::put('brand/update/{id}', 'Admin\BrandController@update')->name('admin.brand.update');
    Route::get('brand/delete/{id}', 'Admin\BrandController@delete')->name('admin.brand.destroy');

    //products
    Route::get('product/approval', 'Admin\ProductController@index')->name('admin.product.approval');
    Route::get('product/edit/{id}', 'Admin\ProductController@edit')->name('admin.product.edit');
    Route::put('product/update/{id}', 'Admin\ProductController@update')->name('admin.product.update');
    Route::get('admin/products/delete/{id}', 'Admin\ProductController@delete')->name('admin.product.delete');
    Route::get('admin/products/details/{id}', 'Admin\ProductController@details')->name('admin.product.details');

    //attributes
    Route::match(['get', 'post'], '/admin/add/attributes/{id}', 'Admin\AttributesController@addAttributes')->name('admin.add.attributes');
    Route::get('/admin/delete/attributes/{id}', 'Admin\AttributesController@deleteAttribute')->name('admin.delete.attributes');
    Route::get('/admin/edit/attributes/{id}', 'Admin\AttributesController@editAttribute')->name('admin.edit.attributes');
    Route::put('/admin/update/attributes/{id}', 'Admin\AttributesController@update')->name('admin.update.attribute');

    //stock Update
    Route::get('admin/stock/product/', 'Admin\CreateProductController@productList')->name('admin.stock.product');
    Route::get('admin/stock/edit/{id}', 'Admin\CreateProductController@stockEdit')->name('admin.stock.edit');
    Route::put('admin/stock/update/{id}', 'Admin\CreateProductController@stockUpdate')->name('admin.stock.update');

    //User Management

    // Add new user on admin panel
    Route::get('admin/create-new-user', 'Admin\UserManageController@addUser')->name('admin.new.user');
    Route::post('admin/new-user-store', 'Admin\UserManageController@store')->name('admin.store.user');
    Route::get('admin/user-list', 'Admin\UserManageController@userList')->name('admin.userList');
    Route::get('admin/edit/user/{id}', 'Admin\UserManageController@editUser')->name('admin.editUser');
    Route::put('admin/update/user/{id}', 'Admin\UserManageController@updateUser')->name('admin.updateUser');
    Route::get('admin/delete/user/{id}', 'Admin\UserManageController@deleteUser')->name('admin.deleteUser');

    //customer manage
    Route::get('admin/customer/list', 'Admin\UserManageController@customerList')->name('admin.customerList');
    Route::get('admin/edit/customer/{id}', 'Admin\UserManageController@editCustomer')->name('admin.editCustomer');
    Route::put('admin/update/customer/{id}', 'Admin\UserManageController@updateCustomer')->name('admin.updateCustomer');
    Route::get('admin/delete/customer/{id}', 'Admin\UserManageController@deleteCustomer')->name('admin.deleteCustomer');
    Route::get('send-message/customer/{id}', 'Admin\UserManageController@description')->name('sendMessage.customer');
    Route::post('customer-send-email', 'Admin\UserManageController@sendEmail')->name('customer.send.message');


    //seller manage
    Route::get('admin/seller/list', 'Admin\UserManageController@sellerList')->name('admin.sellerList');
    Route::get('admin/edit/seller/{id}', 'Admin\UserManageController@editSeller')->name('admin.editSeller');
    Route::put('admin/update/seller/{id}', 'Admin\UserManageController@updateSeller')->name('admin.updateSeller');
    Route::get('admin/delete/seller/{id}', 'Admin\UserManageController@deleteSeller')->name('admin.deleteSeller');

    //Coupons Route
    Route::match(['get', 'post'], '/admin/add-coupon', [CouponsController::class, 'addCoupon'])->name('add-coupon');
    Route::match(['get', 'post'], '/admin/view-coupons', [CouponsController::class, 'viewCoupons'])->name('view-coupons');
    Route::match(['get', 'post'], '/admin/edit-coupon/{id}', [CouponsController::class, 'editCoupon'])->name('edit-coupons');
    Route::get('/admin/delete-coupon/{id}', [CouponsController::class, 'deleteCoupon'])->name('delete-coupon');
    Route::post('/admin/update-coupon-status', [CouponsController::class, 'updateStatus'])->name('update-coupon-status');

    //customer Rating route
    Route::get('rating/approval', 'Admin\RatingController@index')->name('admin.rating.approval');
    Route::get('rating/edit/{id}', 'Admin\RatingController@edit')->name('admin.rating.edit');
    Route::get('rating/details/{id}', 'Admin\RatingController@details')->name('admin.rating.details');
    Route::put('rating/update/{id}', 'Admin\RatingController@update')->name('admin.rating.update');
    Route::get('rating/delete/{id}', 'Admin\RatingController@delete')->name('admin.rating.delete');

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


    Route::get('vendor/payment/create', [VendorPaymentController::class, 'create'])->name('vendor.payment.create');
    Route::post('vendor/payment/store', [VendorPaymentController::class, 'store'])->name('vendor.payment.store');
    Route::put('vendor/payment/update/{id}', [VendorPaymentController::class, 'update'])->name('vendor.payment.update');

    //Seller Message
    Route::get('customer-message', 'Vendor\CustomerMessageController@index')->name('vendor.customerMessage');
    Route::get('send-message/customer/{id}', 'Vendor\CustomerMessageController@show')->name('sendMessage.customer');
    Route::get('message/details/{id}', 'Vendor\CustomerMessageController@details')->name('customerMessage.details');
    //    Route::get('customer/delete/{id}','Admin\CustomerMessageController@delete')->name('delete.customer.message');
    Route::post('customer-send-email', 'Vendor\CustomerMessageController@sendEmail')->name('customer.send.message');

    //Cache clear
    Route::post('vendor/cache-clear', 'Vendor\CacheController@cacheclear')->name('vendor.cacheClear');


    Route::resource('vendor/information', 'Vendor\InformationController');
    Route::get('vendor/dashboard', [\App\Http\Controllers\Vendor\DashboardController::class, 'index'])->name('vendor.dashboard');

    //admin Profile Information
    Route::get('vendor/view-profile', [\App\Http\Controllers\Vendor\DashboardController::class, 'viewProfile'])->name('vendor.view.profile');
    Route::get('vendor/view-profile-image', [\App\Http\Controllers\Vendor\DashboardController::class, 'viewProfileImage'])->name('vendor.profile.image.upload');
    Route::get('vendor/profile-info/edit/{id}', [\App\Http\Controllers\Vendor\DashboardController::class, 'editProInfo'])->name('vendor.profile.information.edit');
    Route::put('vendor/profile-info/update/{id}', [\App\Http\Controllers\Vendor\DashboardController::class, 'updateProInfo'])->name('vendor.profile.information.update');
    Route::put('vendor/profile-image/store', [\App\Http\Controllers\Vendor\DashboardController::class, 'proImageStore'])->name('vendor.profile.image.store');

    //brands
    Route::resource('brand', 'Vendor\BrandController');
    Route::get('vendor/brand/delete/{id}', 'Vendor\BrandController@delete')->name('vendor.brand.delete');


    //Campaign
    Route::get('vendor-campaign-list', 'Vendor\CampaignController@list')->name('vendor.campaign.list');
    Route::get('all-products', 'Vendor\CampaignController@allProducts')->name('vendor.campaign.allProduct');
    Route::get('add/campaign/{id}', 'Vendor\CampaignController@addcampaign')->name('vendor.add.campaign');
    Route::post('add/product/campaign/store', 'Vendor\CampaignController@addProductcampaign')->name('addProduct.campaign');
    Route::get('campaign/product/list', 'Vendor\CampaignController@campaignProList')->name('campaign.product.list');

    //products
    Route::resource('vendor/products', ProductController::class);
    Route::get('vendor/products/delete/{id}', [ProductController::class, 'delete'])->name('products.delete');
    Route::get('vendor/products/details/{id}', [ProductController::class, 'details'])->name('vendor.product.details');

    //fetch zip code for a vendor
    Route::post('/get-locations', [ZipCoordinateController::class, 'getLocations'])->name('get.locations');


    //ajax parent category data fetch
    Route::get('/vendor/get/parent_sub_cat-list/{id}', [\App\Http\Controllers\Vendor\ChildSubcategoryController::class, 'getSubCat']);

    //ajax child category data fetch
    Route::get('/vendor/get/child_sub_cat-list/{id}', [\App\Http\Controllers\Vendor\ChildSubcategoryController::class, 'getChildSubCat']);

    //attributes
    Route::match(['get', 'post'], '/add/attributes/{id}', 'Vendor\AttributesController@addAttributes')->name('add.attributes');
    Route::get('/delete/attributes/{id}', 'Vendor\AttributesController@deleteAttribute')->name('delete.attributes');
    Route::get('/edit/attributes/{id}', 'Vendor\AttributesController@editAttribute')->name('edit.attributes');
    Route::put('/update/attributes/{id}', 'Vendor\AttributesController@update')->name('update.attribute');

    //    //Gallery Image
//    Route::match(['get','post'], '/add/gallery-image/{id}','Vendor\GalleryImageController@addimage')->name('add.image');
//    Route::get('/delete/gallery-image/{id}','Vendor\GalleryImageController@deleteimage')->name('delete.image');
//    Route::get('/edit/gallery-image/{id}','Vendor\GalleryImageController@editimage')->name('edit.image');
//    Route::put('/update/gallery-image/{id}','Vendor\GalleryImageController@update')->name('update.image');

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
//checkout route
Route::match(['get', 'post'], '/checkout', [CheckoutController::class, 'index'])->name('checkout');

Route::post('/apply-coupon', [\App\Http\Controllers\Front\CuponsController::class, 'applyCoupon'])->name('apply.coupon');


Route::post('/initiate-payment', [\App\Http\Controllers\Front\PaymentController::class, 'initiatePayment'])->name('payment.initiate');
Route::post('/webhooks/mollie', [\App\Http\Controllers\Front\PaymentController::class, 'handleWebhookNotification'])->name('webhooks.mollie');
Route::get('/order-success', [\App\Http\Controllers\Front\PaymentController::class, 'paymentSuccess'])->name('order.success');
Route::get('/vendor-payout-success', [\App\Http\Controllers\Front\PaymentController::class, 'payoutSuccess'])->name('vendor.payout.success');
Route::post('/vendor-payout-webhook', [\App\Http\Controllers\Front\PaymentController::class, 'payoutWebhook'])->name('vendor.payout.webhook');

Route::get('/check-auth', function () {
    return response()->json(['authenticated' => Auth::check()]);
});

//front contact
Route::get('contact-us', 'Front\ContactUsController@contactus')->name('front.contactUs');



//Customer Account information
Route::middleware('auth', 'prevent-back-history')->group(function () {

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

    Route::get('/orders', 'Front\DashboardController@orders')->name('customer.orders');
    Route::get('/orders/details/{id}', 'Front\DashboardController@details')->name('customer.orders.details');
    Route::get('/address', 'Front\DashboardController@address')->name('customer.address');
    Route::get('/edit-address/{id}', 'Front\DashboardController@edit')->name('customer.edit.address');
    Route::post('/address/update/{id}', 'Front\DashboardController@update')->name('customer.address.update');
    Route::post('/get-vat-rate', 'Front\CheckoutController@getVatRate');


    //front Invoice
    Route::get('front/invoice/{id}', 'Front\DashboardController@invoice')->name('front.invoice')->middleware('localization');

    //front Invoice print
    Route::get('front/print/{id}', 'Front\DashboardController@invoicePrint')->name('front.invoice-print')->middleware('localization');

});
