@extends('layout')

@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Travel Management</a></li>
                                    <li class="breadcrumb-item"><a href="">Travel Package </a></li>
                                    <li class="breadcrumb-item active">Bulk Update </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <livewire:tours::manage_tour :id="$travelPackage->id"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
