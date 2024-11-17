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
                                    <form action="{{ route('admin.professional_category_product.update', $categoryProduct->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="col-lg-12">
                                            <div class="">
                                                <div class="card-inner">
                                                    <div class="card-head">
                                                        <h5 class="card-title">Edit Category Product</h5>
                                                    </div>

                                                    <div class="row g-4">
                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Professional Category Name</label>
                                                                <div class="form-control-wrap">
                                                                    <select class="form-control" name="category_id">
                                                                        @foreach($professional_categories as $category)
                                                                            <option value="{{ $category->id }}" {{ $categoryProduct->professional_category_id == $category->id ? 'selected' : '' }}>
                                                                                {{ $category->professional_category_name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('category_id')<i class="text-danger">{{ $message }}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-lg-6">
                                                            <div class="form-group">
                                                                <label class="form-label">Professional Product Name</label>
                                                                <div class="form-control-wrap">
                                                                    <select class="form-control" name="product_id">
                                                                        @foreach($professional_categories_product as $product)
                                                                            <option value="{{ $product->id }}" {{ $categoryProduct->professional_category_product_id == $product->id ? 'selected' : '' }}>
                                                                                {{ $product->product_name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                    @error('product_id')<i class="text-danger">{{ $message }}</i>@enderror
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="form-group mt-2">
                                                            <button type="submit" class="btn btn-lg btn-primary">Update</button>
                                                        </div>
                                                    </div>
                                                </div><!-- card -->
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
