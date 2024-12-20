@extends('layout')

@section('title', 'Edit Discount Rate')

@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{asset('plugins/dropify/css/dropify.min.css')}} rel="stylesheet">
    {{-- Video Player CSS --}}
    <link rel="stylesheet" type="text/css" href={{asset('assets/css/plyr.css')}}>

    {{-- Video Player JS --}}
    <script src={{asset('assets/js/plyr.js')}}></script>
    <style>
          table {
            width: 60%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type="number"] {
            width: 40%;
            box-sizing: border-box;
        }
        .description-box {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            padding: 10px;
            border: 1px solid #dddddd;
            border-radius: 5px;
            box-sizing: border-box;
          
        }
        .description-box textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box;
            resize: vertical;
        }
        .center {
            height:20%;
            display:flex;
            align-items:center;
            justify-content:center;

        }
        .form-input {
            width:350px;
            padding:10px;
            /* background:#fff;
            box-shadow: -3px -3px 7px rgba(94, 104, 121, 0.377),
                        3px 3px 7px rgba(94, 104, 121, 0.377); */
            }
        .form-input img {
            width:60%;
            /* height: 20%; */
            display:none;
            margin-bottom:10px;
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
                                    <li class="breadcrumb-item active">Discount Rate Plans</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Discount Rate</h4>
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

                <div class="row">
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1 ">
                        <form autocomplete="off" action="/hotel/discount/update/{{Crypt::encryptString($discountRate['id'])}}" method="POST" enctype="multipart/form-data">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Edit Discount Rate Plan</h5>
                                    <small>Please fill in the fields below and press submit to update discount rate plan</small>
                                </div>
                                <div class="card-body">
                                @csrf
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="name">Name</label>
                                                <input type="text" name="name" id="name" class="form-control" value="{{ $discountRate['discountName'] }}" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="rate">Rate</label>
                                                <input type="number" name="rate" id="rate" class="form-control w-100" value="{{ $discountRate['rate'] }}" min="1" max="100" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="validFrom">Valid From</label>
                                                <input type="date" name="validFrom" id="validFrom" class="form-control" value="{{ $discountRate['validFrom'] }}" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="validUntil">Valid Until</label>
                                                <input type="date" name="validUntil" id="validUntil" class="form-control w-100" value="{{ $discountRate['validUntil'] }}" required>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="description">Description</label>
                                                <textarea name="description" id="description" cols="30" rows="5" class="form-control" required>{{ $discountRate['description'] }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-6 form-check form-switch">
                                            <div class="form-group mb-6">
                                                <label for="status">Status</label><br>
                                                <input class="form-check-input" type="checkbox" name="status" @if ($discountRate['status'] == 1) checked="" @endif>
                                                <label class="form-check-label" for="isEnabled">Enabled?</label>
                                            </div>
                                        </div>
                                    </div><!--end form row-->   
                                </div><!--end card-body--> 
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="{{ route('hotel.discount', ['hotelId' => Crypt::encryptString($discountRate['hotelId'])]) }}" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div><!--end card-->                                  
                        </form><!--end form-->
                    </div> <!--end col-->                               
                </div><!--end row--> 
            </div>
        </div>
    </div>
@endsection

