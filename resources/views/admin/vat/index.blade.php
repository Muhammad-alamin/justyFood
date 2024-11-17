@extends('admin.layouts.master')

@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="nk-block-head">
                                <div class="nk-block-head-content">
                                    <h4 class="nk-block-title">VAT List</h4>
                                </div>
                            </div>

                            @if(Session::has('success'))
                                <div class="alert alert-success alert-block">
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <strong>{{ session('success') }}</strong>
                                </div>
                            @endif

                            <div class="card card-preview">
                                <div class="card-inner">
                                    <table class="datatable-init nk-tb-list nk-tb-ulist" data-auto-responsive="false">
                                        <thead>
                                            <tr class="nk-tb-item nk-tb-head">
                                                <th class="nk-tb-col"><span class="sub-text">VAT Zone</span></th>
                                                <th class="nk-tb-col"><span class="sub-text">Percentage</span></th>
                                                <th class="nk-tb-col nk-tb-col-tools text-right">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vats as $vat)
                                                <tr class="nk-tb-item">
                                                    <td class="nk-tb-col">{{ $vat->tax_location }}</td>
                                                    <td class="nk-tb-col">{{ $vat->tax_percentage }}%</td>
                                                    <td class="nk-tb-col nk-tb-col-tools">
                                                        <ul class="nk-tb-actions gx-1">
                                                            <li>
                                                                <a href="{{ route('admin.vat.edit', encrypt($vat->id)) }}" class="btn btn-icon btn-trigger">
                                                                    <em class="icon ni ni-edit"></em>
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a href="{{ route('admin.vat.delete', encrypt($vat->id)) }}" class="btn btn-icon btn-trigger" onclick="return confirm('Are you sure you want to delete this VAT?')">
                                                                    <em class="icon ni ni-trash"></em>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div><!-- .card-preview -->
                        </div> <!-- nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
