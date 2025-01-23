@extends('vendor.layouts.master')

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
                                        @if($paymentSettings && $paymentSettings->payment_approval === 'Unapproved')
                                            <div class="alert alert-warning">
                                                <strong>Hinweis:</strong> Ihre Zahlungs-ID ist derzeit
                                                <strong>nicht genehmigt</strong>.
                                                Bitte <a href="{{ URL('/chatify/1')}}" target="_blank">kontaktieren Sie den Administrator</a> zur Genehmigung.
                                            </div>
                                        @endif

                                        <!-- Form for adding/updating payment ID -->
                                        <form action="{{ $paymentSettings ? route('vendor.payment.update', $paymentSettings->id) : route('vendor.payment.store') }}" method="post" class="gy-3">
                                            @csrf
                                            @if($paymentSettings)
                                            @method('PUT')
                                            @endif
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="payment_id" class="form-label">Mollie-Zahlungs-ID (<a href="https://my.mollie.com/dashboard/signup" target="_blank">Neue ID erstellen</a>)</label>
                                                        <input type="text" class="form-control" name="payment_id" id="payment_id"
                                                            value="{{ old('payment_id', $paymentSettings->payment_id ?? '') }}" placeholder="#12345678">
                                                        @error('payment_id')
                                                        <i class="text-danger">{{ $message }}</i>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">Senden</button>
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
