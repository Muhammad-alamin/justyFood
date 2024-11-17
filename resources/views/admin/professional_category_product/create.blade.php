@extends('admin.layouts.master')
@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <form action="{{route('admin.professional_category_product.store')}}" method="POST" class="gy-3" enctype="multipart/form-data">
                                @csrf
                                <div class="col-lg-12">
                                    <div class="">
                                        <div class="card-inner">
                                            <div class="card-head">
                                                <h5 class="card-title">Add category Product</h5>
                                            </div>
                                                <div class="row g-4">
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Professional Category Name</label>
                                                            <div class="form-control-wrap ">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" id="default-06" name="category_id" id="category_id">
                                                                        <option selected="" disabled="" >Select category</option>
                                                                        @foreach($professional_categories as $key=>$category)
                                                                            <option  value="{{$category->id}}">{{$category->professional_category_name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('category_id')<i class="text-danger">{{$message}}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Professional Product Name</label>
                                                            <div class="form-control-wrap ">
                                                                <div class="form-control-select">
                                                                    <select class="form-control" id="default-06" name="product_id" id="product_id">
                                                                        <option selected="" disabled="" >Select product</option>
                                                                        @foreach($professional_categories_product as $key=>$product)
                                                                            <option  value="{{$product->id}}">{{$product->product_name}}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('product_id')<i class="text-danger">{{$message}}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="profile-ud wider">
                                    <div class="form-group mt-2">
                                        <button type="submit" class="btn btn-lg btn-primary">Submit</button>
                                    </div>
                                </div>                                        </div>
                                    </div><!-- card -->
                                </div>
                            </form>
                            </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
