<div class="container">
    @if(count($carts) > 0)
        <div class="row gutter-lg mb-10">
            <div class="col-lg-8 pr-lg-4 mb-6">
                <table class="shop-table cart-table">
                    <thead>
                        <tr>
                            <th class="product-name"><span>@lang('public.product')</span></th>
                            <th></th>
                            <th class="product-price" style="padding-left: 0px;"><span>@lang('public.price')</span></th>
                            <th class="product-quantity"><span>@lang('public.quantity')</span></th>
                            <th class="product-subtotal"><span>@lang('public.total')</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total_amount = 0; ?>
                        @foreach($carts as $cart)
                            <tr>
                                <td class="product-thumbnail">
                                    <div class="p-relative">
                                        <a href="{{ route('product.details', encrypt($cart->pro_id)) }}">
                                            <figure>
                                                <img src="{{ asset('images/products/'.$cart->image) }}" alt="product" width="200" height="70">
                                            </figure>
                                        </a>
                                    </div>
                                </td>
                                <td class="product-name">
                                    <a href="{{ route('product.details', encrypt($cart->pro_id)) }}">
                                        {{ $cart->pro_name }}
                                    </a>
                                    @if(isset($cart->pro_size))
                                        <span>[{{ $cart->pro_size }}]</span>
                                    @endif
                                    @if(isset($cart->pro_colour))
                                        <span>[{{ $cart->pro_colour }}]</span>
                                    @endif
                                </td>
                                <td class="product-price" style="padding-left: 40px"><span class="amount mobile-view">€ {{ number_format($cart->pro_price,2) }}</span></td>
                                <td class="product-quantity" style="padding-left: 20px">
                                    <div class="input-group">
                                        <input class="form-control" type="number" value="{{ $cart->pro_quantity }}">
                                        <button class="quantity-plus w-icon-plus qtyPlus btnItemUpdate" data-cartId="{{ $cart->id }}"></button>
                                        <button class="quantity-minus w-icon-minus qtyMinus btnItemUpdate" data-cartId="{{ $cart->id }}"></button>
                                    </div>
                                </td>
                                <td class="product-subtotal">
                                    <span class="amount" style="padding-left: 40px">€ {{ number_format($cart->pro_price * $cart->pro_quantity,2) }} </span>
                                </td>
                                <td>
                                    <button type="submit" class="remove-item-cart" data-cart_id="{{ $cart->id }}"><i class="fas fa-times"></i></button>
                                </td>
                            </tr>
                            <?php $total_amount += ($cart->pro_price * $cart->pro_quantity); ?>
                        @endforeach
                    </tbody>
                </table>
                <div class="cart-action mb-6">
                    <a href="{{ route('front.shop') }}" class="btn btn-dark btn-rounded btn-icon-left btn-shopping mr-auto"><i class="w-icon-long-arrow-left"></i>@lang('public.continue_shopping')</a>
                    <form action="{{ route('deleteAll.cartItem') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-rounded btn-default btn-clear" name="clear_cart" value="Clear Cart">@lang('public.clear_cart')</button>
                    </form>
                </div>
                <form class="coupon" action="{{ route('cart.applyCoupon.php') }}" method="post">
                    @csrf
                    <h5 class="title coupon-title font-weight-bold text-uppercase">@lang('public.coupon_discount')</h5>
                    <input type="text" class="form-control mb-4" id="coupon_code" placeholder="@lang('public.enter_coupon_code')" name="coupon_code" required />
                    <button class="btn btn-dark btn-outline btn-rounded" type="submit">@lang('public.apply_coupon')</button>
                </form>
            </div>
            <div class="col-lg-4 sticky-sidebar-wrapper">
                @if(!empty(Session::get('CouponAmount')))
                    <div class="sticky-sidebar">
                        <div class="cart-summary mb-4">
                            <form action="{{ route('checkout') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <h3 class="cart-title text-uppercase">@lang('public.cart_totals')</h3>
                                <div class="cart-subtotal d-flex align-items-center justify-content-between">
                                    <label class="ls-25">@lang('public.subtotal')</label>
                                    <span>€ {{ number_format($total_amount,2) }} </span>
                                </div>
                                <br>
                                <div class="cart-subtotal d-flex align-items-center justify-content-between">
                                    <label class="ls-25">@lang('public.coupon_discount')</label>
                                    <span>{{ Session::get('CouponAmount') }} </span>
                                </div>

                                <hr class="divider mb-6">
                                <div class="order-total d-flex justify-content-between align-items-center">
                                    <label>@lang('public.total')</label>
                                    <span class="ls-50">€ {{ $total_amount - Session::get('CouponAmount') }}</span>
                                </div>
                                <button type="submit" class="btn btn-block btn-dark btn-icon-right btn-rounded btn-checkout">
                                    @lang('public.proceed_to_checkout')<i class="w-icon-long-arrow-right"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <form action="{{ route('checkout') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <h3 class="cart-title text-uppercase">@lang('public.cart_totals')</h3>
                        <div class="cart-subtotal d-flex align-items-center justify-content-between">
                            <label class="ls-25">@lang('public.subtotal')</label>
                            <span>€ {{ number_format($total_amount,2) }}</span>
                        </div>

                        <hr class="divider mb-6">
                        <div class="order-total d-flex justify-content-between align-items-center">
                            <label>@lang('public.total')</label>
                            <span class="ls-50">€ {{ number_format($total_amount,2) }}</span>
                        </div>
                        @if(\Illuminate\Support\Facades\Auth::check())
                            <button type="submit" class="btn btn-block btn-dark btn-icon-right btn-rounded btn-checkout">
                                @lang('public.proceed_to_checkout')<i class="w-icon-long-arrow-right"></i>
                            </button>
                        @else
                            <a href="#ex1" rel="modal:open" class="btn btn-block btn-dark btn-icon-right btn-rounded btn-checkout">
                                @lang('public.proceed_to_checkout')<i class="w-icon-long-arrow-right"></i>
                            </a>
                        @endif
                    </form>
                @endif
            </div>
        </div>
    @else
        <div class="text-center" style="text-align: center; justify-items: center">
            <h4 class="text-danger text-center font-size-lg"><i class="w-icon-cart font-weight-bold"></i> @lang('public.your_cart_empty')</h4>
            <br>
            <a class="button text-center btn btn-rounded btn-dark" href="{{ route('front.shop') }}">@lang('public.continue_shopping')</a>
        </div>
    @endif
    <br>
</div>
