@extends('layout')
@section('title', config('app.name').' - Masaya Points Settings')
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Masaya Points</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Settings</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Settings</h4>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <livewire:masaya-points::settings/>
                    </div> <!--end col-->                               
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection
