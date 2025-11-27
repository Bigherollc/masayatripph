@extends('layout')

@section('title', 'Create Merchant')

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
        th {
            vertical-align: middle !important;
            white-space: nowrap !important;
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
            position: absolute;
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
            height: 25px;
            width: 25px;
            background-color: #C7DCA7;
        }

        /* On mouse-over, add a grey background color */
        .container:hover input~.checkmark {
            background-color: #FEDCDC;
        }

        .container:hover input:disabled~.checkmark {
            background-color: lightgray;
        }

        .container:hover input:checked~.checkmark {
            background-color: #C7DCA7;
        }

        /* When the checkbox is checked, add a blue background */
        .container input:checked~.checkmark {
            background-color: #FEB2B4;
        }

        .container .close-out-readonly~.checkmark {
            background-color: lightgray !important;
        }

        /* Create the checkmark/indicator (hidden when not checked) */
        .checkmark:after {
            content: "";
            position: absolute;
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

        .square {
            height: 20px;
            width: 20px;
            background-color: lightgray;
            text-indent: 20px;
        }

        .square2 {
            height: 20px;
            width: 20px;
            background-color: #C7DCA7;
            text-indent: 20px;
        }

        .square3 {
            height: 20px;
            width: 20px;
            background-color: #FEB2B4;
            text-indent: 20px;
        }

        div>.required::after {
            content: '*';
            color: red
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Merchant Management</a></li>
                                    <li class="breadcrumb-item"><a href="/merchant">Merchant </a></li>
                                    <li class="breadcrumb-item active">Create </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Merchant </h4>
                        </div>
                    </div>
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
                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-general-tab" data-bs-toggle="pill" data-bs-target="#pills-general" type="button" role="tab" aria-controls="pills-general"
                                    aria-selected="true">General</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-policy-tab" data-bs-toggle="pill" data-bs-target="#pills-policy" type="button" role="tab" aria-controls="pills-policy"
                                    aria-selected="false">Policy</button>
                            </li>
                        </ul>


                        <form action="/merchant/store" method="POST">
                            @csrf
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-general" role="tabpanel" aria-labelledby="pills-general-tab">
                                    @include('merchant.create.general')
                                    <a href="/merchant" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    <button type="button" id="generalNext" class="btn btn-primary float-right">Next to Policy</button>
                                </div>

                                <div class="tab-pane fade" id="pills-policy" role="tabpanel" aria-labelledby="pills-policy-tab">
                                    @include('merchant.create.policy')
                                    <button type="button" id="policyBack" class="btn btn-secondary float-left">Back to General</button>
                                    <button type="submit" class="btn btn-primary float-right">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Required datatable js --}}
    <script>
        $('#pills-general-tab, #policyBack').on('click', function(e) {
            $('#pills-general-tab, #pills-general').addClass('show active');
            $('#pills-policy-tab, #pills-policy').removeClass('active');
        });

        $('#pills-policy-tab, #generalNext').on('click', function(e) {
            $('#pills-policy-tab, #pills-policy').addClass('show active');
            $('#pills-general-tab, #pills-general').removeClass('active');
        });
        
        $('.cancellation').on('click', function(){
            var val = $(this).val()
            if(val == 1)
            {
                $('#cancellationFee').attr('readonly', false)
            }
            else
            {
                $('#cancellationFee').attr('readonly', true)
                $('#cancellationFee').val(0)
            }
        })

        $('.refundable').on('click', function(){
            var val = $(this).val()
            if(val == 1)
            {
                $('#refund').attr('readonly', false)
            }
            else
            {
                $('#refund').attr('readonly', true)
                $('#refund').val(0)
            }
        })
    </script>


@endsection
