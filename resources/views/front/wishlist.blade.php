@extends('front.layouts.master')
@section('content')

<!-- Start of Main -->
<main class="main wishlist-page">
    <!-- Start of Page Header -->
    <div class="page-header">
        <div class="container">
            <h1 class="page-title mb-0">@lang('public.wishlist')</h1>
        </div>
    </div>
    <!-- End of Page Header -->

    <!-- Start of Breadcrumb -->
    <nav class="breadcrumb-nav mb-10">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="{{ route('Home') }}">@lang('public.home')</a></li>
                <li>@lang('public.wishlist')</li>
            </ul>
        </div>
    </nav>
    <!-- End of Breadcrumb -->

    @if(session('success'))
        <div class="alert alert-danger">
            {{ session()->get('success') }}
        </div>
    @endif

    <!-- Start of PageContent -->
    <div class="page-content">
        <div class="container">
            <h3 class="wishlist-title">@lang('public.my_wishlist')</h3>
            <table class="shop-table wishlist-table">
                <thead>
                <tr>
                    <th class="product-name"><span>@lang('public.product')</span></th>
                    <th></th>
                    <th class="product-price" style="padding-right: 148px"><span>@lang('public.price')</span></th>
                    <th class="product-stock-status" style="padding-right: 148px"><span>@lang('public.stock_status')</span></th>
                    <th class="wishlist-action" style="padding-right: 50px">@lang('public.actions')</th>
                </tr>
                </thead>
                <tbody>
                @foreach($wishlist as $eachWishlist)
                    @if($eachWishlist->product)
                        <tr>
                            <td class="product-thumbnail">
                                <div class="p-relative">
                                    <a href="{{ route('product.details', encrypt($eachWishlist->product->id)) }}">
                                        <figure>
                                            <img src="{{ asset('images/products/' . $eachWishlist->product->product_thumbnail_image) }}" alt="product" width="600" height="338" style="height: 100px">
                                        </figure>
                                    </a>
                                </div>
                            </td>
                            <td class="product-name">
                                <a href="{{ route('product.details', encrypt($eachWishlist->product->id)) }}">
                                    {{ $eachWishlist->product->product_name }}
                                </a>
                            </td>
                            <td class="product-price" style="font-size: 18px;">
                                @if(is_null($eachWishlist->product->product_discount_price))
                                    <ins class="new-price">€ {{ $eachWishlist->product->product_regular_price }}</ins>
                                @else
                                    <ins class="new-price">€ {{ $eachWishlist->product->product_discount_price }}</ins>
                                    <del class="old-price">€ {{ $eachWishlist->product->product_regular_price }}</del>
                                @endif
                            </td>
                            <td class="product-stock-status">
                                @php($attrPro = \App\Model\Attributes::where('product_id', $eachWishlist->product->id)->count())
                                @if($eachWishlist->product->product_quantity > 0)
                                    <label class="product-label label-discount" style="background-color: green">@lang('public.stock_in')</label>
                                @elseif($attrPro > 0)
                                    <label class="product-label label-discount" style="background-color: rebeccapurple">@lang('public.variant_product')</label>
                                @else
                                    <label class="product-label label-discount" style="background-color: red">@lang('public.stock_out')</label>
                                @endif
                            </td>
                            <td class="wishlist-action">
                                <div class="d-lg-flex">
                                    <a href="{{ route('product.details', encrypt($eachWishlist->product->id)) }}" class="btn btn-quickview btn-outline btn-default btn-rounded btn-sm mb-2 mb-lg-0">@lang('public.view_details')</a>
                                    <form action="{{ route('delete.wishlist.product', $eachWishlist->id) }}" onclick="return confirm('@lang('public.confirm_delete')')" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <button type="submit" class="btn btn-dark btn-rounded btn-sm ml-lg-2 btn-cart">@lang('public.remove')</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="5" class="text-center text-muted">@lang('public.product_not_found')</td>
                        </tr>
                    @endif
                @endforeach
                </tbody>
            </table>
            <div class="social-links">
                <label>@lang('public.share_on'):</label>
                <div class="social-icons social-no-color border-thin">
                    <a href="javascript:void(0)" class="social-icon social-facebook w-icon-facebook"></a>
                    <a href="javascript:void(0)" class="social-icon social-twitter w-icon-twitter"></a>
                    <a href="javascript:void(0)" class="social-icon social-pinterest w-icon-pinterest"></a>
                    <a href="javascript:void(0)" class="social-icon social-email far fa-envelope"></a>
                    <a href="javascript:void(0)" class="social-icon social-whatsapp fab fa-whatsapp"></a>
                </div>
            </div>
        </div>
    </div>
    <!-- End of PageContent -->
</main>
<!-- End of Main -->

@endsection
