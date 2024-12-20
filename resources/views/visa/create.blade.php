@extends('layout')

@section('title', 'Create Visa ')

@section('customPageCSS')
    @trixassets
    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    {{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    {{-- Selectize Email Tags Plugin --}}
    <link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <link rel='stylesheet' href={{ asset('plugins/bootstrap.min.css') }}>
    <link rel='stylesheet' href={{ asset('plugins/bootstrap.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/bootstrap.min.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/all.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/fontawesome-iconpicker.min.css') }}>
    <style>
        .fade:not(.show) {
            opacity: 100;
        }

        .card-body {
            height: 500px;
            overflow-y: scroll;
        }

        /* The container */
        .container {
            display: block;
            position: relative;
            padding-left: 35px;
            margin-bottom: 12px;
            cursor: pointer;
            font-size: 22px;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

        /* Hide the browser's default checkbox */
        .container input {
            position: relative;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        /* Create a custom checkbox */
        .checkmark {
            position: absolute;
            top: 0;
            left: 0;
            height: 50px;
            width: 100%;
            background-color: #f5f6f5;
            font-size: 16px;
            padding-top: 10px;
            padding-bottom: 10px;
            padding-left: 10px;
            border: 1px solid #2ddab5;
            color: rgb(105, 105, 105)
        }

        /* On mouse-over, add a grey background color */
        .container:hover input~.checkmark {
            background-color: #2ddab5;
        }

        .container:hover input:disabled~.checkmark {
            background-color: lightgray;
        }

        .container:hover input:checked~.checkmark {
            background-color: #2ddab5;
        }

        /* When the checkbox is checked, add a blue background */
        .container input:checked~.checkmark {
            background-color: #2ddab5;
            color: white;
        }

        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: relative;
            display: none;
        }

        /* Show the checkmark when checked */
        .container input:checked~.checkmark:after {
            display: block;
            content: "";
            width: 0.65em;
            height: 0.65em;
            transform: scale(0);
            transition: 120ms transform ease-in-out;
            box-shadow: inset 1em 1em var(--form-control-color);
        }

        /* Style the checkmark/indicator */
        .container .checkmark:after {
            left: 9px;
            top: 5px;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 3px 3px 0;
            -webkit-transform: rotate(45deg);
            -ms-transform: rotate(45deg);
            transform: rotate(45deg);
        }

        ul {
            list-style-type: none
        }

        trix-editor {
            height: 300px;
        }
    </style>
@endsection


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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Visa Management</a></li>
                                    <li class="breadcrumb-item"><a href="">Visa </a></li>
                                    <li class="breadcrumb-item active">Create </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Visa </h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>


                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                @endif


                <form autocomplete="off" action="">
                    <div class="row">
                        <div class="col-sm-12 ">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Create Visa </h5>
                                    <small>Please fill in the fields below and press submit to Create visa.</small>
                                </div>
                                <div class="card-body-main">
                                    @csrf
                                    <div class="row py-3">
                                        {{-- Visa Table  --}}
                                        <div class="col-md-6">
                                            <div class="pb-3">
                                                <label for="visaTypeId" class="form-label">Visa Type</label>
                                                <select class="form-control" id="visaTypeId" name="visaTypeId" required>
                                                    <option selected>Open this select menu</option>
                                                    <option value="">One</option>
                                                    <option value="">Two</option>
                                                    <option value="">Three</option>
                                                </select>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="" class="form-label">Merchant</label>
                                            <select class="form-control" id="" name="" required>
                                                <option selected>Open this select menu</option>
                                                <option value="">One</option>
                                                <option value="">Two</option>
                                                <option value="">Three</option>
                                            </select>
                                            <small style="color:red">error</small>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="pb-3">
                                                <label for="voucherId" class="form-label">Voucher Name</label>
                                                <select class="form-control" id="voucherId" name="voucherId" required>
                                                    <option selected>Open this select menu</option>
                                                    <option value="">One</option>
                                                    <option value="">Two</option>
                                                    <option value="">Three</option>
                                                </select>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="pb-3">
                                                <label for="merchantId" class="form-label">Merchant</label>
                                                <select class="form-control" id="merchantId" name="merchantId" required>
                                                    <option selected>Open this select menu</option>
                                                    <option value="">One</option>
                                                    <option value="">Two</option>
                                                    <option value="">Three</option>
                                                </select>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="city">City</label>
                                                <input type="text" name="city" id="city" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="country">Country</label>
                                                <input type="text" name="country" id="country" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="validFrom">Valid From</label>
                                                <input type="date" name="validFrom" id="validFrom" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="validUntil">Valid Until</label>
                                                <input type="date" name="validUntil" id="validUntil" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="noOfPax">No. of Pax</label>
                                                <input type="number" name="noOfPax" id="noOfPax" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="quantity">Quantity</label>
                                                <input type="number" name="quantity" id="quantity" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="visaFee">Visa Fee</label>
                                                <input type="number" name="visaFee" id="visaFee" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="processingFee">Processing Fee</label>
                                                <input type="number" name="processingFee" id="processingFee" class="form-control" value="" required>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>


                                        {{-- Visa Requirements Table --}}
                                        <div class="col-md-12">
                                            <div class="form-group mb-6">
                                                <label for="requirement">Visa Requirements</label>
                                                <input type="file" name="requirement[]" id="requirement" class="form-control" multiple>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="pb-3">
                                                <label for="applicantTypeId" class="form-label">Applicant Type</label>
                                                <select class="form-control" id="applicantTypeId" name="applicantTypeId" required>
                                                    <option selected>Open this select menu</option>
                                                    <option value="">One</option>
                                                    <option value="">Two</option>
                                                    <option value="">Three</option>
                                                </select>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>

                                        {{-- Visa Applicant Forms Table --}}
                                        <div class="col-md-12">
                                            <div class="form-group mb-6">
                                                <label for="applicationForm">Visa Applicant Forms</label>
                                                <input type="file" name="applicationForm[]" id="applicationForm" class="form-control" multiple>
                                                <small style="color:red">error</small>
                                            </div>
                                        </div>

                                        {{-- Visa Steps Table --}}
                                        <div class="col-md-12 ">
                                            <label for="visaSteps">Visa Steps</label>
                                            <trix-editor input="visaSteps"></trix-editor>
                                            <small style="color:red">error</small>
                                            {{-- @trix(\App\Models\TermsAndConditions::class, 'content')
                                            @error('termsAndConditions')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Required datatable js --}}
    <script src={{ asset('iconpicker/js/jquery-2.2.1.min.js') }}></script>
    <script src={{ asset('iconpicker/js/bootstrap.min.js') }}></script>
    <script src={{ asset('iconpicker/js/fontawesome-iconpicker.js') }}></script>

@endsection
