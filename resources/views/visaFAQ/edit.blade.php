@extends('layout')

@section('title', 'Edit Visa FAQ ')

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
                                    <li class="breadcrumb-item"><a href="">Visa FAQ </a></li>
                                    <li class="breadcrumb-item active">Edit </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Visa FAQ </h4>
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
                <form autocomplete="off" action="/visaFAQ/update/{{$question['id']}}" method="POST">
                    <div class="row">
                        <div class="col-sm-12 ">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Edit Visa FAQ </h5>
                                    <small>Please fill in the fields below and press submit to edit visa FAQ.</small>
                                </div>
                                <div class="card-body-main">
                                    @csrf
                                    <div class="row py-3">
                                        <div class="col-md-12">
                                            <div class="form-group mb-6">
                                                <label for="question">Question</label>
                                                <textarea name="question" class="form-control" id="question" cols="30" rows="3" required>{{ $question['question'] }}</textarea>
                                                {{-- <small style="color:red">error</small> --}}
                                            </div>
                                        </div>

                                        <div class="col-md-12 ">
                                            <label for="answer">Answer</label>
                                            <textarea name="answer" class="form-control" id="answer" cols="30" rows="3" required>{{ $question['answer'] }}</textarea>
                                            {{-- <trix-editor input="answer"></trix-editor>
                                            <small style="color:red">error</small> --}}
                                            {{-- @trix(\App\Models\TermsAndConditions::class, 'content')
                                            @error('termsAndConditions')
                                                <small style="color:red">{{ $message }}</small>
                                            @enderror --}}
                                        </div>
                                        <div class="col-md-12 mt-3">
                                            <label for="status">Status</label><br>
                                            <input type="checkbox" name="status" @if ($question['status'] == 1) checked="" @endif>
                                            <label class="form-check-label" for="isEnabled">Activated?</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/visaFAQ" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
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
