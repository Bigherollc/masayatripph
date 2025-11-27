@extends('layout')
@section('title', 'Edit Hotel Attendee')

@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{asset('plugins/dropify/css/dropify.min.css')}} rel="stylesheet">
    {{-- Video Player CSS --}}
    <link rel="stylesheet" type="text/css" href={{asset('assets/css/plyr.css')}}>

    {{-- Video Player JS --}}
    <script src={{asset('assets/js/plyr.js')}}></script>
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
                                    <li class="breadcrumb-item"><a href="/hotelAdmin">Users</a></li>
                                    <li class="breadcrumb-item"><a href="active">Edit Hotel Attendee User</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Edit Hotel Attendee User</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1 ">
                        <div class="card p-4">
                            <div class="card-body">
                                <p class="mt-0 h6">Edit Hotel Attendee User </p>
                                   
                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if(session('response')!== NULL )
                                    @if(session('response')['message']!="Error")
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message'] }}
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
                                @else
                                    <div class="alert alert-warning mb-5" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon "></i> Please fill in the fields below and press submit to create hotel attendee user
                                    </div>
                                @endif
                                {{-- ENDS HERE --}}

                                <form action="/hotelAttendee/update" method="POST" enctype="multipart/form-data" autocomplete="off">
                                @csrf
                                    <div class="row">
                                        <input type="hidden" name="id" id="id" value="{{ $user['id'] }}" class="form-control" size="50">
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="name">First Name</label>
                                                <input type="text" name="firstName" id="firstName" class="form-control" size="50" value="{{ $user['firstName'] }}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="name">Last Name</label>
                                                <input type="text" name="lastName" id="lastName" class="form-control" size="50" value="{{ $user['lastName'] }}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">Email</label>
                                                <input type="text" name="email" id="email" class="form-control" size="50" value="{{ $user['email'] }}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">Mobile Number</label>
                                                <input type="text" name="mobileNumber" id="mobileNumber" class="form-control" size="50" pattern="{11}[0-9]" minlength="11" maxlength="11" value="{{ $user['mobileNumber'] }}">
                                            </div><!--end form-group-->
                                        </div>
                                        @if (Auth::user()->userRole[0]->roleId == 1)
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="email">Hotel</label>
                                                <select name="hotel" id="hotel" class="form-control">
                                                    <option value="" disabled hidden selected>Select Hotel</option>
                                                    @foreach ($hotels as $hotel)
                                                        <option value="{{ $hotel['id'] }}" {{ ($user['user_role'][0]['hotelId']  == $hotel['id'] ? "selected":"") }}>{{ $hotel['hotelName'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div><!--end form-group-->
                                        </div>
                                        @else
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="email">Hotel</label>
                                                <input type="text" class="form-control" name="hotelName" id="hotelName" value="{{ $hotelName }}" disabled>
                                                <input type="hidden" name="hotel" value="{{ Auth::user()->userRole[0]->hotelId }}">
                                            </div><!--end form-group-->
                                        </div>
                                        @endif
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                            <button type="submit" class="btn btn-success m-1"><span>Save</span> <i class="far fa-edit ml-3"></i></button>
                                    </div><!--end form-group-->                                        
                                </form><!--end form-->
                                
                            </div><!--end card-body--> 
                        </div><!--end card--> 
                    </div> <!--end col-->                               
                </div><!--end row--> 

            </div>
        </div>
    </div>
@endsection

@section('customPageJS')
    {{-- Upload Plugin Scripts --}}
    <script src={{asset('plugins/dropify/js/dropify.min.js')}}></script>
@endsection 