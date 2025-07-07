@extends('layout')

@section('title', 'Dashboard - Hotel')

@section('customPageCSS')
     @vite(['Modules/Dashboard/resources/assets/sass/app.scss'], 'build-dashboards')
@endsection

@section('content')
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <div id="app-dashboard">
                    <!-- Page-Title -->
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="page-title-box flex justify-content-between align-content-center">
                                <h4 class="page-title">Dashboard</h4>
                                <filters />
                            </div><!--end page-title-box-->
                        </div><!--end col-->
                    </div>
                    <!-- end page title end breadcrumb -->
                    
                    <dashboard />
                </div>
            </div><!-- container -->


        </div>
        <!-- end page content -->
    </div>


@section('customPageJS')
    @vite('Modules/Dashboard/resources/assets/js/app.js', 'build-dashboards')
@endsection
