@extends('layout')

@section('title', 'Hotels')


@section('content')
    {{-- @include('hotel.create') --}}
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
                                    <li class="breadcrumb-item active">List of Hotels</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotels</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col">
                        <livewire:hotel::hotel-admin-list/>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


