@extends('admin.layouts.master')
@section('content')

<!-- content -->
<div class="nk-content ">
    <div class="container-fluid">
        <div class="nk-content-inner">
            <div class="nk-content-body">
                <div class="nk-block-head nk-block-head-sm">
                    <div class="nk-block-between">
                        <div class="nk-block-head-content">
                            <h3 class="nk-block-title page-title">Professional Category Products</h3>
                        </div>
                        <div class="nk-block-head-content">
                            <a href="{{ route('admin.professional_category_product.create') }}" class="btn btn-primary">Add New</a>
                        </div>
                    </div>
                </div><!-- .nk-block-head -->

                <div class="nk-block">
                    <div class="card card-bordered card-stretch">
                        <div class="card-inner">
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif
                            <table class="datatable-init table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Product Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($professional_category_products as $key => $categoryProduct)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $categoryProduct->category->professional_category_name }}</td>
                                        <td>{{ $categoryProduct->product->product_name }}</td>
                                        <td>
                                            <a href="{{ route('admin.professional_category_product.edit', $categoryProduct->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <a href="{{ route('admin.professional_category_product.delete', $categoryProduct->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div><!-- .card -->
                </div><!-- .nk-block -->
            </div>
        </div>
    </div>
</div>
<!-- content -->
@endsection
