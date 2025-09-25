@extends('layout')

@section('title', 'Travel Package')
@section('customPageCSS')

    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />


    <style>
        th {
            vertical-align: middle !important;
        }

        .dt-button {
            color: #fff;
            background-color: #506ee4;
            border-color: #506ee4;
            font-weight: 400;
            text-align: center;
            vertical-align: middle;
            display: inline-block;
            padding: 0.375rem 0.75rem;
            font-size: 0.845rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }

        button {
            border: none;
            background-color: transparent;
        }

        /* Container for the toggle */
        .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
        }

        /* Hide the default checkbox */
        .switch input {
        opacity: 0;
        width: 0;
        height: 0;
        }

        /* The slider */
        .slider-round {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 34px;
        }

        /* The circle inside */
        .slider-round::before {
        content: "";
        position: absolute;
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        border-radius: 50%;
        transition: 0.4s;
        }

        /* Checked state */
        .switch input:checked + .slider-round {
        background-color: #2196F3;
        }

        .switch input:checked + .slider-round::before {
        transform: translateX(26px);
        }

    </style>
@endsection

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Travel Management</a></li>
                                    <li class="breadcrumb-item active">Travel Package </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Travel Package </h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                @php
                    $link = '/admin/tours' .
                        ($category ? '/' . $category : '') .
                        ($subCategory ? '/' . $subCategory : '') .
                        ($touristType ? '/' . $touristType : '');
                @endphp
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                               <div class="d-flex justify-content-between w-100">
                                   <div>
                                       <h5>List of {{ ucfirst($category) }} {{ ucfirst($subCategory) }} - {{ strtoupper($touristType) }}  Travel Packages </h5>
                                       <small>Below are the list of  {{ ucfirst($category) }} {{ ucfirst($subCategory) }} - {{ strtoupper($touristType) }} travel packages </small>
                                   </div>
                                   <div class="text-right">
                                       @if($category && $subCategory && $touristType)
                                           <a href="{{$link.'/create'}}" class="btn btn-primary text-white">Add New</a>
                                       @endif

                                   </div>
                               </div>
                            </div>
                           <div class="card-body">
                               <livewire:tours::tour-list :category="$category" :subCategory="$subCategory" :touristType="$touristType"/>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('customPageJS')

@endsection
