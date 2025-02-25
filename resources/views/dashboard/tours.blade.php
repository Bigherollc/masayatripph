@extends('layout')

@section('title', 'Dashboard - Tours')

@section('customPageCSS')
    @vite('resources/assets/sass/app.scss', 'build-dashboards')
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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Tour Package Dashboard</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">Tour Package Dashboard</h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div>
            <!-- end page title end breadcrumb -->

            <div id="app-dashboard">
                <tour-dashboard/>
            </div>

        </div><!-- container -->

{{--        <footer class="footer text-center text-sm-left">--}}
{{--            &copy; 2023 Voucher Management System <span class="text-muted d-none d-sm-inline-block float-right">Developed by One Over Zero Tech</span>--}}
{{--        </footer><!--end footer-->--}}
    </div>
    <!-- end page content -->
</div>
@section('customPageJS')
    @vite('resources/assets/js/app.js', 'build-dashboards')
@endsection



