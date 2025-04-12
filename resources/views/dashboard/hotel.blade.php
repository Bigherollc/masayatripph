@extends('layout')

@section('title', 'Dashboard - Hotel')

@section('customPageCSS')
    @vite('Modules/Dashboard/resources/assets/sass/app.scss', 'build-dashboards')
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Dashboard</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotel Dashboard</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>
                <!-- end page title end breadcrumb -->
                <div id="app-dashboard">
                    <hotel-dashboard/>
                </div>
            </div><!-- container -->


        </div>
        <!-- end page content -->
    </div>


    @section('customPageJS')
        @vite('Modules/Dashboard/resources/assets/js/app.js', 'build-dashboards')
    @endsection
