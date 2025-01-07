@section('customPageJS')
    
@endsection 

@extends('layout')

@section('title', config('app.name').' - Payment Gateways')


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Payment Gateways</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Payment Gateways</h4>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <livewire:payment-gateways::form/>
                    </div> <!--end col-->                               
                </div><!--end row-->
            </div>
        </div>
    </div>
@endsection
