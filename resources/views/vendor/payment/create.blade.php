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
                                <form action="{{ $paymentSettings ? route('vendor.payment.update', $paymentSettings->id) : route('vendor.payment.store') }}"
                                      method="post" class="gy-3">
                                    @csrf
                                    @if($paymentSettings)
                                        @method('PUT')
                                    @endif

                                    <div class="card mb-4">
                                        <div class="card-header position-relative">
                                            <h6 class="fs-17 fw-semi-bold mb-0">Mollie-Zahlungs-ID aktualisieren</h6>
                                        </div>
                                        <div class="card-body">

                                            @if($paymentSettings && $paymentSettings->payment_approval === 'Unapproved')
                                                <div class="alert alert-warning">
                                                    <strong>Hinweis:</strong> Ihre Zahlungs-ID ist derzeit
                                                    <strong>nicht genehmigt</strong>.
                                                    Bitte <a href="{{ URL('/chatify/1')}}" target="_blank">kontaktieren
                                                        Sie den Administrator</a> zur Genehmigung.
                                                </div>
                                            @endif

                                            <div class="row g-4">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="payment_id" class="required fw-medium mb-2">Mollie-Zahlungs-ID
                                                            (<a href="https://my.mollie.com/dashboard/signup"
                                                                target="_blank">Neue ID erstellen</a>)</label>
                                                        <input type="text"
                                                               class="form-control @error('payment_id') is-invalid @enderror"
                                                               name="payment_id" id="payment_id"
                                                               value="{{ old('payment_id', $paymentSettings->payment_id ?? '') }}"
                                                               placeholder="#12345678" required>
                                                        @error('payment_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-center mt-5">
                                        <button type="submit"
                                                class="btn btn-primary btn-lg d-inline-flex hstack gap-2">
                                            <span>Zahlungs-ID senden</span>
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
