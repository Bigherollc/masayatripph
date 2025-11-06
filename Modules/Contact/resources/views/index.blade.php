@extends('layout')

@section('title', config('app.name').' - Community')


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
                                    <li class="breadcrumb-item"><a href="{{route('community.index')}}">Contact</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);"> List</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Contact Enquires</h4>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <small>Below are the details of Contact Enquires.</small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">

                                <livewire:contact::contact-manager/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

