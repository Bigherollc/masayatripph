@extends('layout')

@section('title', config('app.name').' - Storage Setting')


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
                                    <li class="breadcrumb-item"><a href="{{route('coupons.index')}}">Storage</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Storage List</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Storage List</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <livewire:storage-setting::storage-setting-form />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <livewire:storage-setting::storage-setting-list/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

