@extends('layout')

@section('title', 'Hotels')

@section('customPageCSS')
    @vite(['resources/assets/sass/app.scss'], 'build-hotel')
@endsection

@section('content')
    {{-- @include('hotel.create') --}}
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item active">List of Hotels</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotels</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col">
                        <div id="app-hotels">
                            <hotel-admin 
                                :user="{{ json_encode(Auth::user()) }}" 
                                :columns="{{ json_encode($columns) }}"
                                :user-permissions="{{ json_encode(Auth::guard('admin')->user()?->getPermissionNames()) }}"
                                :property-types="{{ json_encode($propertyTypes) }}"
                            />
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-hotel')
@endsection


