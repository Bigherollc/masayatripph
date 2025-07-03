@extends('layout')

@section('title', 'Restaurant Manager Dashboard')

@section('customPageCSS')
    @vite(['resources/assets/sass/app.scss'], 'build-restaurantmanagers')
@endsection

@section('content')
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Restaurant Management</a></li>
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Restaurant Manager Dashboard</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div id="partner-dashboard">
                    <restaurant-manager-admin
                        :user="{{ json_encode(Auth::user()) }}"
                        :manager-data="{{ json_encode($data) }}"
                        :user-permissions="{{ json_encode(['restaurant management list', 'restaurant management create', 'restaurant management update', 'restaurant management delete']) }}"
                    />
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    @vite(['resources/assets/js/app.js'], 'build-restaurantmanagers')
@endsection
