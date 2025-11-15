@extends('layout')

@section('title', config('app.name').' - CommunityCategory')


@section('content')
    <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                {{-- <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{route('community.category.index')}}">Category</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Points Summary</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Community Points Summary</h4>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="{{route('community.category.create')}}" class="btn btn-primary">Add New Category</a>
                    </div>
                </div> --}}
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <small>Below are the details of Points Summary.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-end mb-3">
                                    <!-- Export Transaction Button -->
                                    <a href="/admin/points/export" class="btn btn-secondary px-4">
                                        <i class="mdi mdi-export mr-2"></i>Export Transaction
                                    </a>
                                </div>
                                <livewire:community::points-manager/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

