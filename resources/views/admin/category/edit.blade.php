@extends('admin.layouts.master')

@section('content')

    <!-- content @s
        -->
        <div class="nk-content ">
            <div class="container-fluid">
                <div class="nk-content-inner">
                    <div class="nk-content-body">
                        <div class="components-preview wide-md mx-auto">
                            <div class="nk-block nk-block-lg">
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-inner">
                                            <form action="{{ route('category.update', encrypt($category->id)) }}" method="post"
                                                class="gy-3" enctype="multipart/form-data">
                                                @csrf
                                                @method('put')
                                                <div class="row g-3 align-center">
                                                    <div class="col-lg-10">
                                                        <div class="form-group">
                                                            <div class="form-control-wrap">
                                                                <label for="name" class="form-label">Category Name</label>
                                                                <input type="text" class="form-control" name="category_name"
                                                                    id="name"
                                                                    value="{{ old('category_name', $category->category_name) }}"
                                                                    placeholder="Enter category name">
                                                                @error('category_name')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="meta_title">Meta Title</label>
                                                            <input type="text" name="meta_title" class="form-control"
                                                                id="meta_title"
                                                                value="{{ old('meta_title', $category->meta_title) }}">
                                                        </div>

                                                        <div class="form-group">
                                                            <label for="meta_description">Meta Description</label>
                                                            <textarea name="meta_description" class="form-control" id="meta_description">{{ old('meta_description', $category->meta_description) }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row g-3 align-center">
                                                    <div class="col-lg-10">
                                                        <div class="form-group">
                                                            <div class="form-check">
                                                                <input type="checkbox" name="display_homepage"
                                                                    class="form-check-input" value="1"
                                                                    id="display_homepage"
                                                                    @if (old('display_homepage', $category->display_homepage) == 1) checked @endif>
                                                                <label for="display_homepage">Display homepage</label>
                                                                @error('display_homepage')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label class="form-label" for="image">Category Image Upload (Image size - width: 261px height: 391px)</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="image" id="image"
                                                                    class="custom-file-input">
                                                                <label class="custom-file-label" for="image">Choose
                                                                    file</label>
                                                                @error('image')
                                                                    <i class="text-danger">{{ $message }}</i>
                                                                @enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                @if (isset($category->category_image))
                                                    <img src="{{ asset($category->category_image) }}" width="150px"
                                                        alt="Current Category Image">
                                                @endif

                                                <div class="row g-3 align-center">
                                                    <div class="col-lg-10">
                                                        <div class="form-group">
                                                            <label class="form-label" for="default-06">Category Icon Upload
                                                                (Image size - width: 92px height: 105px [transparent])</label>
                                                            <div class="form-control-wrap">
                                                                <div class="custom-file">
                                                                    <input type="file" name="icon" id="icon" multiple
                                                                        class="custom-file-input">
                                                                    <label class="custom-file-label" for="customFile">Choose
                                                                        file</label>
                                                                    @error('icon')
                                                                        <i class="text-danger">{{ $message }}</i>
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if (isset($category->category_icon))
                                                    <img src="{{ asset($category->category_icon) }}" width="150px"
                                                        alt="Current Category Image">
                                                @endif
                                                <div class="row g-3">
                                                    <div class="col-lg-10">
                                                        <div class="form-group mt-2">
                                                            <button type="submit"
                                                                class="btn btn-lg btn-primary">Update</button>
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
