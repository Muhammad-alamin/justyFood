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
                                    <form action="{{ route('admin.professional_category.update', $category->id) }}" method="post" class="gy-3" enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="professional_category_name" class="form-label">Category Name</label>
                                            <input type="text" class="form-control" name="professional_category_name" value="{{ old('professional_category_name', $category->professional_category_name) }}">
                                            @error('professional_category_name')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <!-- Translations for Category Name -->
                                        <div class="form-group">
                                            <label for="professional_category_name_german" class="form-label">Category Name (German)</label>
                                            <input type="text" class="form-control" name="professional_category_name_german" value="{{ old('professional_category_name_german', $category->professional_category_name_german) }}">
                                            @error('professional_category_name_german')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="professional_category_name_italian" class="form-label">Category Name (Italian)</label>
                                            <input type="text" class="form-control" name="professional_category_name_italian" value="{{ old('professional_category_name_italian', $category->professional_category_name_italian) }}">
                                            @error('professional_category_name_italian')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="professional_category_name_french" class="form-label">Category Name (French)</label>
                                            <input type="text" class="form-control" name="professional_category_name_french" value="{{ old('professional_category_name_french', $category->professional_category_name_french) }}">
                                            @error('professional_category_name_french')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="professional_category_name_spanish" class="form-label">Category Name (Spanish)</label>
                                            <input type="text" class="form-control" name="professional_category_name_spanish" value="{{ old('professional_category_name_spanish', $category->professional_category_name_spanish) }}">
                                            @error('professional_category_name_spanish')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <!-- Title and its Translations -->
                                        <div class="form-group">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" class="form-control" name="title" value="{{ old('title', $category->title) }}">
                                            @error('title')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="title_name_german" class="form-label">Title (German)</label>
                                            <input type="text" class="form-control" name="title_name_german" value="{{ old('title_name_german', $category->title_name_german) }}">
                                            @error('title_name_german')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="title_name_italian" class="form-label">Title (Italian)</label>
                                            <input type="text" class="form-control" name="title_name_italian" value="{{ old('title_name_italian', $category->title_name_italian) }}">
                                            @error('title_name_italian')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="title_name_french" class="form-label">Title (French)</label>
                                            <input type="text" class="form-control" name="title_name_french" value="{{ old('title_name_french', $category->title_name_french) }}">
                                            @error('title_name_french')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="title_name_spanish" class="form-label">Title (Spanish)</label>
                                            <input type="text" class="form-control" name="title_name_spanish" value="{{ old('title_name_spanish', $category->title_name_spanish) }}">
                                            @error('title_name_spanish')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <!-- Description and its Translations -->
                                        <div class="form-group">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control summernote-basic" name="description">{{ old('description', $category->description) }}</textarea>
                                            @error('description')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="description_name_german" class="form-label">Description (German)</label>
                                            <textarea class="form-control summernote-basic" name="description_name_german">{{ old('description_name_german', $category->description_name_german) }}</textarea>
                                            @error('description_name_german')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="description_name_italian" class="form-label">Description (Italian)</label>
                                            <textarea class="form-control summernote-basic" name="description_name_italian">{{ old('description_name_italian', $category->description_name_italian) }}</textarea>
                                            @error('description_name_italian')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="description_name_french" class="form-label">Description (French)</label>
                                            <textarea class="form-control summernote-basic" name="description_name_french">{{ old('description_name_french', $category->description_name_french) }}</textarea>
                                            @error('description_name_french')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="description_name_spanish" class="form-label">Description (Spanish)</label>
                                            <textarea class="form-control summernote-basic" name="description_name_spanish">{{ old('description_name_spanish', $category->description_name_spanish) }}</textarea>
                                            @error('description_name_spanish')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>

                                        <!-- Banner and Category Image -->
                                        <div class="form-group">
                                            <label for="banner" class="form-label">Banner Image</label>
                                            <input type="file" name="banner" class="form-control">
                                            @if($category->banner)
                                                <img src="{{ asset($category->banner) }}" alt="Banner Image" width="100">
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label for="professional_category_image" class="form-label">Category Image</label>
                                            <input type="file" name="professional_category_image" class="form-control">
                                            @if($category->category_image)
                                                <img src="{{ asset($category->category_image) }}" alt="Category Image" width="100">
                                            @endif
                                        </div>

                                        <button type="submit" class="btn btn-lg btn-primary">Update</button>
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
