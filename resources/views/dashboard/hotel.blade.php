@extends('layout')

@section('title', 'Dashboard - Hotel')

@section('customPageCSS')
    <link href={{asset('assets/css/app-material.min.css')}} rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css"/>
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
                <livewire:dashboard::hotel-dashboard/>
            </div><!-- container -->

            <footer class="footer text-center text-sm-left">
                &copy; 2023 Voucher Management System <span class="text-muted d-none d-sm-inline-block float-right">Developed by One Over Zero Tech</span>
            </footer><!--end footer-->
        </div>
        <!-- end page content -->
    </div>
