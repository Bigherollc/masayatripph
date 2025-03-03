@extends('layout')

@section('title', 'Masaya - Add Hotel')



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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title current-tab">Create Hotel</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row mb-2">
                    <div class="col-12">
                        <div class="mb-0 float-left">
                            <a href="/hotel" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back to Hotels</span></a>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <livewire:hotel::hotel-admin-form/>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

