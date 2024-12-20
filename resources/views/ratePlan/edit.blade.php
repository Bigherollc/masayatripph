@extends('layout')

@section('title', 'Edit Rate Plan')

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
        .container:hover input ~ .checkmark {
            background-color: #2ddab5;
        }

        .container:hover input:disabled ~ .checkmark {
            background-color: lightgray;
        }

        .container:hover input:checked ~ .checkmark {
            background-color: #2ddab5;
        }

        /* When the checkbox is checked, add a blue background */
        .container input:checked ~ .checkmark {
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
        .container input:checked ~ .checkmark:after {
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
        ul{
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a>{{ $hotel['hotelName'] }}</li>
                                    <li class="breadcrumb-item active">Rate Plans</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Rate Plan</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                @if(session('response')!== NULL )
                    @if(session('response')['message']!="Error")
                    <div class="alert alert-success mb-5" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message']}}
                    </div>
                    @else
                    <div class="alert alert-danger" role="alert">
                        <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                        <ul>
                            @foreach(session('response')['errors'] as $error)                                
                                <li> {{ $error[0] }}</li>
                            @endforeach
                        </ul>    
                    </div>
                    @endif
                @endif
                <form autocomplete="off" action="/hotel/ratePlan/update/{{Crypt::encryptString($ratePlan['id'])}}" method="POST" enctype="multipart/form-data">

                    <div class="row">
                        <div class="col-sm-6 col-md-6">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Edit Rate Plan</h5>
                                    <small>Please fill in the fields below and press submit to update rate plan.</small>
                                </div>
                                <div class="card-body-main">
                                @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="planName">Rate Plan</label>
                                                <input type="text" name="planName" id="planName" class="form-control" value="{{ $ratePlan['planName'] }}" required>
                                            </div><!--end form-group-->
                                        </div>

                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="validFrom">Valid From</label>
                                                <input type="date" name="validFrom" id="validFrom" class="form-control" value="{{ $ratePlan['validFrom'] }}" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="validUntil">Valid Until</label>
                                                <input type="date" name="validUntil" id="validUntil" class="form-control w-100" value="{{ $ratePlan['validUntil']}}" required>
                                            </div>
                                        </div>
                                        {{-- <div class="col-12">
                                            <div class="row">
                                                @for ($i = 0; $i < count($amenities); $i++)
                                                <div class="col-6">
                                                    <label class="container">
                                                        <input type="checkbox" name="inclusions[]" id="check{{ $amenities[$i]['id'] }}" value="{{ $amenities[$i]['id'] }}" class="input-sm inclusions" @if ($amenities[$i]['isChecked']==1) {{ "checked" }} @endif>
                                                        <span class="checkmark"><i class="{{$amenities[$i]['icon']}}"></i> {{ $amenities[$i]['amenity'] }}</span>
                                                    </label>
                                                </div>
                                                @endfor
                                            </div>
                                        </div> --}}
                                    </div><!--end form row-->   
                                </div><!--end card-body--> 
                            </div><!--end card--> 
                        </div> <!--end col-->
                        <div class="col-sm-6 col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>Inclusion</h6>
                                </div>
                                <div class="card-body">
                                    <div class="col-12">
                                        <h5>Add Unique Selling Point</h5>
                                        <div class="row mb-3">
                                            <div class="col-4 mb-6">
                                                <label for="icon" class="form-label">Icon</label>
                                                <input type="text" name="icon" class="form-control icp icp-auto" id="icon">
                                            </div>
                                            <div class="col-5 mb-6">
                                                <label for="amenity" class="form-label">Inclusion</label>
                                                <input type="text" name="amenity" class="form-control" id="amenity">
                                            </div>
                                            <div class="col-3 mb-6 mt-4">
                                                <a href="#" class="btn btn-sm btn-success" id="saveAmenity">Save and Select</a>
                                            </div>
                                        </div>
                                        <div class="row" id="amenitiesDiv">
                                            @for ($i = 0; $i < count($amenities); $i++)
                                            <div class="col-6 mb-2">
                                                <label class="container">
                                                    <input type="checkbox" name="inclusions[]" id="check{{ $amenities[$i]['id'] }}" value="{{ $amenities[$i]['id'] }}" class="input-sm inclusions" @if ($amenities[$i]['isChecked']==1) {{ "checked" }} @endif>
                                                    <span class="checkmark"><i class="{{$amenities[$i]['icon']}}"></i> {{ $amenities[$i]['amenity'] }}</span>
                                                </label>
                                            </div>
                                            @endfor
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/hotel/ratePlan/{{ Crypt::encryptString($hotel['id']) }}" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>                              
                    </div><!--end row-->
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
    <script>
        $(document).ready(function() {
            $('.icp-auto').iconpicker()
        });


        $('.icp-auto').on('click', function() {
            $('popover').show()
        })
        
        $('#saveAmenity').on('click', function(){
            $.ajax({
            type: 'POST',
            url: '/amenities/storeThroughAjax',
            data: {
                "_token": "{{ csrf_token() }}",
                "icon": $('#icon').val(),
                "amenity": $('#amenity').val(),
            },
            success: function(data) {
                console.log(data)
                if(data.message == 'Error')
                {
                    if(data.errors['amenity']!=null)
                    {
                        alert(data.errors['amenity'])
                    }
                    else
                    {
                        alert('An error has been encountered.')
                    }
                }
                else
                {
                    var str = `<div class="col-6 mb-2">
                            <label class="container">
                                <input type="checkbox" name="inclusions[]" id="check`+data['amenity']['id']+`" value="`+data['amenity']['id']+`" class="input-sm inclusions" checked>
                                <span class="checkmark"><i class="`+data['amenity']['icon']+`"></i> `+data['amenity']['amenity']+`</span>
                            </label>
                        </div>`;
                    $('#amenitiesDiv').append(str)
                }
                
            },
            error: function (request, status, error) {
                alert(error);
            }
            });
        })
    </script>
@endsection

