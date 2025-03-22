@extends('layout')

@section('title', 'Edit Voucher Inclusion')

@section('customPageCSS')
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Voucher Management</a></li>
                                    <li class="breadcrumb-item"><a href="">Voucher Inclusions</a></li>
                                    <li class="breadcrumb-item active">Edit</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Voucher Inclusion</h4>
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


                <form autocomplete="off" action="/voucherInclusions/update/{{Crypt::encryptString($voucherInclusion['id'])}}" method="POST">
                    <div class="row">
                        <div class="col-sm-12 ">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Edit Voucher Inclusion</h5>
                                    <small>Please fill in the fields below and press submit to edit Voucher Inclusion.</small>
                                </div>
                                <div class="card-body-main">
                                    @csrf
                                    <div class="row py-3">
                                        <div class="col-md-12">
                                            <label for="categoryId" class="form-label">Category</label>
                                            <select name="voucherCategoryId" class="form-control" aria-label="Default select example" required>
                                                @foreach ($voucherCategories as $voucherCategory)
                                                    @if ($voucherInclusion['voucherCategoryId'] == $voucherCategory['id'])
                                                        <option value="{{ $voucherCategory['id'] }}" selected>{{ $voucherCategory['category'] }}</option>
                                                    @else
                                                        <option value="{{ $voucherCategory['id'] }}">{{ $voucherCategory['category'] }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group mb-6">
                                                <label for="inclusion">Voucher Inclusion</label>
                                                <input type="text" name="inclusion" id="inclusion" class="form-control" value="{{$voucherInclusion['inclusion']}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="icon" class="form-label">Icon</label>
                                            <input type="text" name="icon" class="form-control icp icp-auto" id="icon" value="{{$voucherInclusion['icon']}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/voucherInclusions" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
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
{{--    <script src={{ asset('iconpicker/js/jquery-2.2.1.min.js') }}></script>--}}
{{--    <script src={{ asset('iconpicker/js/bootstrap.min.js') }}></script>--}}
{{--    <script src={{ asset('iconpicker/js/fontawesome-iconpicker.js') }}></script>--}}
{{--    <script>--}}
{{--        $(document).ready(function() {--}}
{{--            $('.icp-auto').iconpicker()--}}
{{--        });--}}


{{--        $('.icp-auto').on('click', function() {--}}
{{--            $('popover').show()--}}
{{--        })--}}
{{--    </script>--}}
@endsection
