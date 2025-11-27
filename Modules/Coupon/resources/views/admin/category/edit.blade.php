@extends('layout')

@section('title', config('app.name').' - Edit Coupon Category')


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
                                    <li class="breadcrumb-item"><a href="{{route('coupon.category.index')}}">Coupon Category</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">{{$category['name']}}</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Coupon Category - {{$category['name']}}</h4>
                        </div>
                    </div>
                </div>
                <div class="row pb-4">
                    <div class="col d-flex justify-content-end">
                        <a href="{{route('coupon.category.index')}}" class="btn btn-primary">Back</a>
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
{{--                                <livewire:coupon::coupon-form :id="$data['id]"/>--}}
                                <livewire:coupon::coupon-category-form :category="$category"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

