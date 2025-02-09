@extends('vendor.layouts.master')

@section('content')
    <style>
        .body-content {
            margin-top: 20px;
        }

        .card-header {
            background-color: #f8f9fa;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .required::after {
            content: " *";
            color: red;
        }
    </style>

    <div class="body-content">
        <div class="container-xxl">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <form action="{{ route('stock.update', \Illuminate\Support\Facades\Crypt::encryptString($product->id)) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('put')

                                    <div class="card mb-4">
                                        <div class="card-header position-relative">
                                            <h6 class="fs-17 fw-semi-bold mb-0">Produktbestand aktualisieren</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row g-4">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="product_quantity" class="required fw-medium mb-2">Produktmenge</label>
                                                        <input type="number" class="form-control @error('product_quantity') is-invalid @enderror" name="product_quantity" id="product_quantity" value="{{ old('product_quantity', isset($product) ? $product->product_quantity : null) }}" placeholder="Produktmenge eingeben" required>
                                                        @error('product_quantity')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-center mt-5">
                                        <button type="submit" class="btn btn-primary btn-lg d-inline-flex hstack gap-2">
                                            <span>Bestand aktualisieren</span>
                                            <span class="vr"></span>
                                            <i class="fa-arrow-right fa-solid fs-14"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
@endsection
