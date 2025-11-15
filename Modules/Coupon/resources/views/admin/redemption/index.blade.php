@extends('layout')

@section('title', config('app.name').' - Coupons')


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
                                    <li class="breadcrumb-item"><a href="{{route('coupons.index')}}">Coupons</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Coupon Redemption List</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Coupons Redemption List</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="{{route('coupons.create')}}" class="btn btn-primary">Add New Coupon</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <small>Below are the details of coupon.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-end mb-3">
                                    <!-- Export Transaction Button -->
                                    <a href="/export/redemption-list" class="btn btn-secondary px-4">
                                        <i class="mdi mdi-export mr-2"></i>Export Coupon Redemption List
                                    </a>
                                </div>
                                <livewire:coupon::coupon-redemption-list/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

