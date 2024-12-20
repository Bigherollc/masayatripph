@extends('layout')

@section('title', 'Create Masaya Member')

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Users</a></li>
                                    <li class="breadcrumb-item"><a href="active">Create Masaya Member</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Masaya Member</h4>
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

                        <form action="/customers/store/3" method="POST" enctype="multipart/form-data">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Create Masaya Member</h5>
                                    <small>Please fill in the fields below and press submit to create masaya member.</small>
                                </div>
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="name">First Name</label>
                                                <input type="text" name="firstName" id="firstName" class="form-control" size="50" value="{{old('firstName')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="name">Last Name</label>
                                                <input type="text" name="lastName" id="lastName" class="form-control" size="50" value="{{old('lastName')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">Email</label>
                                                <input type="text" name="email" id="email" class="form-control" size="50" value="{{old('email')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">Mobile Number</label>
                                                <input type="text" name="mobileNumber" id="mobileNumber" class="form-control" size="50" pattern="{11}[0-9]" minlength="11" maxlength="11" value="{{old('mobileNumber')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">City</label>
                                                <input type="text" name="city" id="city" class="form-control" size="50" value="{{old('city')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">Country</label>
                                                {{-- <input type="text" name="country" id="country" class="form-control" size="50"  value="{{old('country')}}"> --}}
                                                <select name="country" id="country" class="form-control" required>
                                                    @foreach ($countries['countries'] as $country)
                                                        <option value="{{ $country['name'] }}" @if($country['name']== old('country')) {{ "selected" }} @endif>{{ $country['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">Birthday</label>
                                                <input type="date" name="birthday" id="birthday" class="form-control" size="50" value="{{old('birthday')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="email">Passport Number: </label>
                                                <input type="text" name="passport" id="passport" class="form-control" size="50" value="{{old('passport')}}">
                                            </div><!--end form-group-->
                                        </div>
                                    </div>
                                </div><!--end card-body-->
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/customers/list/3" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
                                    </div>
                                    <div class="btn-toolbar form-group mb-0 float-right">
                                        <button type="submit" class="btn btn-success m-1"><span>Submit </span><i class="fa fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </div><!--end card--> 
                        </form>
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