@extends('layout')

@section('title', config('app.name').' - Preferences')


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Preferences</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">List</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Preferences</h4>
                        </div>
                    </div>
                </div>
                <livewire:preference::preference/>
            </div>
        </div>
    </div>
@endsection
