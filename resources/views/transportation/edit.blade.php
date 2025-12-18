@extends('layout')

@section('title', 'Edit Transportation ')

@section('customPageCSS')
    @trixassets
    <link rel='stylesheet' href={{ asset('plugins/bootstrap.min.css') }}>
    <link rel='stylesheet' href={{ asset('plugins/bootstrap.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/bootstrap.min.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/all.css') }}>
    <link rel='stylesheet' href={{ asset('iconpicker/css/fontawesome-iconpicker.min.css') }}>
    <style>
        .fade:not(.show) {
            opacity: 100;
        }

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

        .form-input {
            width: 350px;
            padding: 10px;
        }

        .form-input img {
            width: 60%;
            margin-bottom: 10px;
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Transportation Management</a>
                                    </li>
                                    <li class="breadcrumb-item"><a href="">Transportation Categories</a></li>
                                    <li class="breadcrumb-item active">Edit </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Transportation </h4>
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
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                @endif

                <div class="row mb-2">
                    <div class="col-12">
                        <div class="mb-0 float-left">
                            <a href="/transportation" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span>
                                    Back to
                                    Transportation Vouchers</span></a>
                        </div>
                        <div class="mb-0 float-right">
                            <button type="button" id="submit" class="btn btn-primary m-1" disabled> <span> Submit
                                </span> <i class="fa fa-arrow-right"></i></button>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-general-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-general" type="button" role="tab"
                                    aria-controls="pills-general" aria-selected="true">General</button>
                            </li>
                            {{-- <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-schedules-tab" data-bs-toggle="pill" data-bs-target="#pills-schedules" type="button" role="tab" aria-controls="pills-schedules"
                                    aria-selected="false">Time Slots</button>
                            </li> --}}
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-demographics-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-demographics" type="button" role="tab"
                                    aria-controls="pills-demographics" aria-selected="false">Demographics</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-inclusions-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-inclusions" type="button" role="tab"
                                    aria-controls="pills-inclusions" aria-selected="false">Inclusions and Exclusion</button>
                            </li>
                        </ul>

                        <form autocomplete="off" action="/transportation/update/{{ $transportation['id'] }}" method="POST"
                            enctype="multipart/form-data" id="updateTransportation">
                            @csrf
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-general" role="tabpanel"
                                    aria-labelledby="pills-general-tab">
                                    @include('transportation.edit.general')
                                    <button type="button" id="generalNext" class="btn btn-primary float-right">Next to
                                        Demographics</button>
                                </div>

                                {{-- <div class="tab-pane fade" id="pills-schedules" role="tabpanel" aria-labelledby="pills-schedules-tab">
                                    @include('transportation.edit.schedules')
                                    <button type="button" id="schedulesBack" class="btn btn-secondary float-left">Back to General</button>
                                    <button type="button" id="schedulesNext" class="btn btn-primary float-right">Next to Demographics</button>
                                </div> --}}

                                <div class="tab-pane fade" id="pills-demographics" role="tabpanel"
                                    aria-labelledby="pills-demographics-tab">
                                    @include('transportation.edit.demographics')
                                    <button type="button" id="demographicsBack" class="btn btn-secondary float-left">Back
                                        to General</button>
                                    <button type="button" id="demographicsNext" class="btn btn-primary float-right">Next to
                                        Transportation</button>
                                </div>
                                <div class="tab-pane fade" id="pills-inclusions" role="tabpanel"
                                    aria-labelledby="pills-inclusions-tab">
                                    @include('transportation.edit.inclusions')
                                    <button type="button" id="inclusionBack" class="btn btn-secondary">Back to
                                        Transportation</button>
                                    <button type="submit" type="submit" class="btn btn-primary float-right"
                                        id="inclusionsNext" disabled>Save</button>
                                </div>
                                <input type="hidden" name="voucherCategoryId" id="voucherCategoryId"
                                    value="{{ $voucherCategoryId }}">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    <script src={{ asset('iconpicker/js/bootstrap.min.js') }}></script>
    <script src={{ asset('iconpicker/js/fontawesome-iconpicker.js') }}></script>
    <script>
        $('#pills-general-tab').on('click', function(e) {
            $('#pills-general-tab, #pills-general').addClass('show active');
            $('#pills-demographics-tab, #pills-demographics, #pills-transportation-tab, #pills-transportation, #pills-inclusions-tab, #pills-inclusions')
                .removeClass('active');
        });

        $('#generalNext, #demographicsBack').on('click', function(e) {
            $('#pills-demographics-tab, #pills-demographics').addClass('show active');
            $('#pills-general-tab, #pills-general, #pills-transportation-tab, #pills-transportation, #pills-inclusions-tab, #pills-inclusions')
                .removeClass('active');
        });

        $('#pills-demographics-tab, #inclusionBack').on('click', function(e) {
            $('#pills-demographics-tab, #pills-demographics').addClass('show active');
            $('#pills-general-tab, #pills-general, #pills-transportation-tab, #pills-transportation, #pills-inclusions-tab, #pills-inclusions')
                .removeClass('active');
        });

        $('#pills-inclusions-tab, #demographicsNext').on('click', function(e) {
            $('#pills-inclusions-tab, #pills-inclusions').addClass('show active');
            $('#pills-general-tab, #pills-general, #pills-demographics-tab, #pills-demographics, #pills-transportation-tab, #pills-transportation')
                .removeClass('active');
        });

        $(document).ready(function() {
            carRental();
            $('.icp-auto').iconpicker();
            document.getElementsByTagName('trix-editor')[0].value = "{!! !empty($transportation['voucher']) ? $transportation['voucher']['description'] : '' !!}"
        })

        $('.icp-auto').on('click', function() {
            $('popover').show()
        })


        $('#transportationCategoryId').on('change', function() {
            carRental();
        })

        function carRental() {
            var category = $("#transportationCategoryId option:selected").text();
            if (category == 'Car Rental') {
                $('.car-rental').css('display', 'block')
                $('.inp-rental').attr('required', true)
            } else {
                $('.car-rental').css('display', 'none')
                $('.inp-rental').attr('required', false)
            }
        }

        function showPreview(event) {
            $('.newElement').remove();
            var count = parseInt("<?php echo $transportation->voucher->voucherImage->count(); ?>")
            var noOfImages = event.target.files.length;
            var total = count + noOfImages
            for (i = count; i < total; i++) {
                $('#tablePreviews').append(`
                <tr id="row` + i + `" class="newElement">
                    <td class="text-center">
                        <input type="radio" value="` + i + `" name="primaryImage" class="primary-image required-field">
                    </td>
                    <td>
                        <div class="form-input col-md-4">
                            <div class="preview">
                                <img id="imagePreview` + i + `">
                            </div>    
                        </div>
                    </td>
                     <td class="action">
                        <a href="#newImages" class="btn btn-danger" id="deleteImage` + i + `" onclick="deleteRow(` +
                    i + `)"><i class="fa fa-trash"></i> Delete</a>
                    </td>
                </tr>
                <input type="hidden" name="toDelete[]" id="toDelete` + i + `" class="newElement" value="0">
                `)
                $('#note').html("Tick radio button if you want to set an image as primary image.")
                var preview = document.getElementById("imagePreview" + i);
                preview.style.display = "none";
            }
            for (i = 0; i < event.target.files.length; i++) {
                var idCtr = count + i;
                var src = URL.createObjectURL(event.target.files[i]);
                var preview = document.getElementById("imagePreview" + idCtr);
                preview.src = src;
                preview.style.display = "block";
            }
        }

        function deleteRow(index) {
            $('#row' + index).remove()
            $('#toDelete' + index).val(1)
        }

        $('#saveInclusion').on('click', function() {
            $.ajax({
                type: 'POST',
                url: '/voucherInclusions/storeThroughAjax',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "voucherCategoryId": $('#voucherCategoryId').val(),
                    "icon": $('#icon').val(),
                    "inclusion": $('#inclusion').val(),
                },
                success: function(data) {
                    console.log(data)
                    if (data.message == 'Error') {
                        if (data.errors['inclusion'] != null) {
                            alert(data.errors['inclusion'])
                        } else {
                            alert('An error has been encountered.')
                        }
                    } else {
                        var str = `<div class="col-4 mb-2">
                            <label class="container">
                                <input type="checkbox" name="inclusions[]" id="check` + data['inclusion']['id'] +
                            `" value="` + data['inclusion']['id'] + `" class="input-sm inclusions" checked>
                                <span class="checkmark"><i class="` + data['inclusion']['icon'] + `"></i> ` + data[
                                'inclusion']['inclusion'] + `</span>
                            </label>
                        </div>`;
                        $('#inclusionDiv').append(str)
                    }

                },
                error: function(request, status, error) {
                    alert(error);
                }
            });
        })

        $('#saveExclusion').on('click', function() {
            $.ajax({
                type: 'POST',
                url: '/voucherExclusions/storeThroughAjax',
                data: {
                    "_token": "{{ csrf_token() }}",
                    "voucherCategoryId": $('#voucherCategoryId').val(),
                    "icon": $('#iconExclusion').val(),
                    "exclusion": $('#exclusion').val(),
                },
                success: function(data) {
                    console.log(data)
                    if (data.message == 'Error') {
                        if (data.errors['exclusion'] != null) {
                            alert(data.errors['exclusion'])
                        } else {
                            alert('An error has been encountered.')
                        }
                    } else {
                        var str = `<div class="col-4 mb-2">
                            <label class="container">
                                <input type="checkbox" name="exclusions[]" id="check` + data['exclusion']['id'] +
                            `" value="` + data['exclusion']['id'] + `" class="input-sm exclusions" checked>
                                <span class="checkmark"><i class="` + data['exclusion']['icon'] + `"></i> ` + data[
                                'exclusion']['exclusion'] + `</span>
                            </label>
                        </div>`;
                        $('#exclusionDiv').append(str)
                    }

                },
                error: function(request, status, error) {
                    alert(error);
                }
            });
        })

        $(document).ready(function() {
            var required = document.getElementsByClassName('required-field')
            $('#submit').attr('disabled', false)
            $('#inclusionsNext').attr('disabled', false)
            for (var x = 0; x < required.length; x++) {
                if (required[x].value == '') {
                    $('#submit').attr('disabled', true)
                    $('#inclusionsNext').attr('disabled', true)
                }
            }
        })

        $('.required-field, .form-control, .trix-content').on('change', function() {
            var required = document.getElementsByClassName('required-field')
            $('#submit').attr('disabled', false)
            $('#inclusionsNext').attr('disabled', false)
            for (var x = 0; x < required.length; x++) {
                if (required[x].value == '') {
                    $('#submit').attr('disabled', true)
                    $('#inclusionsNext').attr('disabled', true)
                }
            }
        })

        $('#submit, #inclusionsNext').on('click', function(event) {
            event.preventDefault();
            var primary = document.getElementsByClassName('primary-image')
            var hasPrimary = 0;

            for (var x = 0; x < primary.length; x++) {
                if (primary[x].checked) {
                    hasPrimary = 1
                }
            }


            if (primary.length == 0) {
                alert('Please upload at least 1 image')
            } else if (hasPrimary == 0) {
                alert('Select one primary image')
            } else {
                document.getElementById('updateTransportation').submit()
            }
        })
    </script>
@endsection
