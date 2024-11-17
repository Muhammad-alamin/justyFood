@extends('admin.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-inner">
                                        <form action="{{ route('delivery_charge.update', encrypt($deliveryCharge->id)) }}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            @method('put')
                                            
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="delivery_product_quantity" class="form-label">Select Quantity</label>
                                                            <input type="text" class="form-control" name="delivery_product_quantity" id="delivery_product_quantity" value="{{ old('delivery_product_quantity', $deliveryCharge->delivery_product_quantity) }}" placeholder="Enter Shipping Product Quantity">
                                                            @error('delivery_product_quantity')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label">Select Range</label>
                                                        <div class="form-control-wrap">
                                                            <div class="form-control-select">
                                                                <select class="form-control" id="range" name="range">
                                                                    <option disabled="">Select Range</option>
                                                                    <option value="<=" {{ old('range', $deliveryCharge->range) == '<=' ? 'selected' : '' }}>Less than (<=)</option>
                                                                    <option value="=" {{ old('range', $deliveryCharge->range) == '=' ? 'selected' : '' }}>Equal (==)</option>
                                                                    <option value=">=" {{ old('range', $deliveryCharge->range) == '>=' ? 'selected' : '' }}>More than (>=)</option>
                                                                </select>
                                                                @error('range')<i class="text-danger">{{ $message }}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="delivery_product_price" class="form-label">Select Price</label>
                                                        <input type="text" class="form-control" name="delivery_product_price" id="delivery_product_price" value="{{ old('delivery_product_price', $deliveryCharge->delivery_product_price) }}" placeholder="Enter Shipping Price">
                                                        @error('delivery_product_price')<i class="text-danger">{{ $message }}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">Update</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div><!-- card -->
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
