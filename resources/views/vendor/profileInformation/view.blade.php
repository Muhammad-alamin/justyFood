@extends('vendor.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="nk-block-head nk-block-head-sm">
                        <div class="nk-block-between g-3">
                            <div class="nk-block-head-content">
                                <h3 class="nk-block-title page-title">Benutzer / <strong class="text-primary small">{{$profileInformation->name}}</strong></h3>
                            </div>
                            <div class="nk-block-head-content">
                                <a href="{{route('vendor.dashboard')}}" class="btn btn-outline-light bg-white d-none d-sm-inline-flex"><em class="icon ni ni-arrow-left"></em><span>Zurück</span></a>
                                <a href="{{route('vendor.dashboard')}}" class="btn btn-icon btn-outline-light bg-white d-inline-flex d-sm-none"><em class="icon ni ni-arrow-left"></em></a>
                            </div>
                        </div>
                        @if(Session::has('success'))
                            <div class="alert alert-success alert-block">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                                <strong>{{ session('success') }}</strong>
                            </div>
                        @endif
                        @if(Session::has('error'))
                            <div class="alert alert-danger alert-block">
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                                <strong>{{ session('error') }}</strong>
                            </div>
                        @endif
                    </div><!-- .nk-block-head -->
                    <div class="nk-block">
                        <div class="card card-bordered">
                            <div class="card-aside-wrap">
                                <div class="card-content">
                                    <ul class="nav nav-tabs nav-tabs-mb-icon nav-tabs-card">
                                        <li class="nav-item">
                                            <a class="nav-link active" href="javascript:void(0)"><em class="icon ni ni-user-circle"></em><span>Persönlich</span></a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{route('vendor.profile.image.upload')}}"><em class="icon ni ni-repeat"></em><span>Profilbild für ein neues Profil</span></a>
                                        </li>
                                    </ul><!-- .nav-tabs -->
                                    <div class="card-inner">
                                        <div class="nk-block">
                                            <div class="nk-block-head">
                                                <h5 class="title">Persönliche Informationen</h5>
                                                <p>Grundlegende Informationen wie Name und Adresse, die Sie auf der Nio-Plattform verwenden.</p>
                                            </div><!-- .nk-block-head -->
                                            <div class="profile-ud-list">
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Vollständiger Name</span>
                                                        <span class="profile-ud-value">{{$profileInformation->name}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">E-Mail</span>
                                                        <span class="profile-ud-value">{{$profileInformation->email}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Rolle</span>
                                                        <span class="profile-ud-value">{{$profileInformation->role_as}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Mobil</span>
                                                        <span class="profile-ud-value">{{$profileInformation->mobile}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Status</span>
                                                        <span class="profile-ud-value text-success">{{$profileInformation->status}}</span>
                                                    </div>
                                                </div>
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                        <div class="nk-block">
                                            <div class="nk-block-head nk-block-head-line">
                                                <h6 class="title overline-title text-base">Zusätzliche Informationen</h6>
                                            </div><!-- .nk-block-head -->
                                            <div class="profile-ud-list">
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Adresse</span>
                                                        <span class="profile-ud-value">{{$profileInformation->address}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Land</span>
                                                        <span class="profile-ud-value">{{$profileInformation->country}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Stadt</span>
                                                        <span class="profile-ud-value">{{$profileInformation->city}}</span>
                                                    </div>
                                                </div>
                                                <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">Postleitzahl</span>
                                                        <span class="profile-ud-value">{{$profileInformation->zip}}</span>
                                                    </div>
                                                </div>
                                                {{-- <div class="profile-ud-item">
                                                    <div class="profile-ud wider">
                                                        <span class="profile-ud-label">NID number</span>
                                                        <span class="profile-ud-value">{{$profileInformation->nid}}</span>
                                                    </div>
                                                </div> --}}
                                            </div><!-- .profile-ud-list -->
                                        </div><!-- .nk-block -->
                                        <div class="nk-divider divider md"></div>
                                        <div class="row g-3">
                                            <div class="col-lg-10">
                                                <div class="form-group mt-2">
                                                    <a href="{{route('vendor.profile.information.edit',encrypt($profileInformation->id))}}" class="btn btn-md btn-primary">Informationen bearbeiten</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- .card-inner -->
                                </div><!-- .card-content -->
                            </div><!-- .card-aside-wrap -->
                        </div><!-- .card -->
                    </div><!-- .nk-block -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
