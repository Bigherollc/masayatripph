@extends('layout')

@section('title', 'Create Dining Admin User')

@section('customPageCSS')
    {{-- Upload File Plugin CSS --}}
    <link href={{asset('plugins/dropify/css/dropify.min.css')}} rel="stylesheet">
    {{-- Video Player CSS --}}
    <link rel="stylesheet" type="text/css" href={{asset('assets/css/plyr.css')}}>

    {{-- Video Player JS --}}
    <script src={{asset('assets/js/plyr.js')}}></script>
    <style>
        .label.bg-blue {
        background-color: #007bff;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-green {
        background-color: #28a745;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-yellow {
        background-color: #ffc107;
        color: black;
        padding: 2px 5px;
        border-radius: 3px;
    }

    .label.bg-red {
        background-color: #dc3545;
        color: white;
        padding: 2px 5px;
        border-radius: 3px;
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
                                    <li class="breadcrumb-item"><a href="/diningAdmin/list/4">Users</a></li>
                                    <li class="breadcrumb-item"><a href="active">Create Dining Admin User</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Create Dining Admin User</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                
                @if(session('response')!== NULL)
                    @if(session('response')['message']!="Error")
                        <div class="alert alert-success mb-5 flex" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon" style="display: initial"></i> {{ session('response')['message']}}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon" style="display: initial"></i>
                            <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span>
                            <br>
                            <ol>
                                @foreach(session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ol>
                        </div>
                    @endif
                @endif

                <div class="row">
                    <div class="col-sm-12 col-md-10 offset-md-1 offset-lg-1 ">
                        <form action="/diningAdmin/store/4" method="POST" enctype="multipart/form-data">
                            <div class="card p-2">
                                <div class="card-header">
                                    <h5>Create Dining Admin User</h5>
                                    <small>Please fill in the fields below and press submit to create dining admin user</small>
                                </div>
                                <div class="card-body">
                                    @csrf
                                    <div class="row">
                                        <div class="col-12">
                                            <table class="table table-bordered" id="userTypeTable">
                                                <small>For reference, please see user permissions.</small>
                                                <tr>
                                                    <th>User Type</th>
                                                    <th>User Management</th>
                                                    <th>Dining Management</th>
                                                    <th>Voucher Management</th>
                                                    <th>Transactions</th>
                                                </tr>
                                                @foreach ($userTypes['userTypes'] as $userType)
                                                    <tr>
                                                        @foreach ($userType['user_permission'] as $permission)
                                                            <td>{{ $userType['type'] }}</td>
                                                            <td>
                                                                @if($permission['userCreate']) <small class="label bg-blue">C</small> @endif
                                                                @if($permission['userRead']) <small class="label bg-green">R</small> @endif
                                                                @if($permission['userUpdate']) <small class="label bg-yellow">U</small> @endif
                                                                @if($permission['userDelete']) <small class="label bg-red">D</small> @endif
                                                            </td>
                                                            <td>
                                                                @if($permission['diningCreate']) <small class="label bg-blue">C</small> @endif
                                                                @if($permission['diningRead']) <small class="label bg-green">R</small> @endif
                                                                @if($permission['diningUpdate']) <small class="label bg-yellow">U</small> @endif
                                                                @if($permission['diningDelete']) <small class="label bg-red">D</small> @endif
                                                            </td>
                                                            <td>
                                                                @if($permission['voucherCreate']) <small class="label bg-blue">C</small> @endif
                                                                @if($permission['voucherRead']) <small class="label bg-green">R</small> @endif
                                                                @if($permission['voucherUpdate']) <small class="label bg-yellow">U</small> @endif
                                                                @if($permission['voucherDelete']) <small class="label bg-red">D</small> @endif
                                                            </td>
                                                            <td>
                                                                @if($permission['transactionCreate']) <small class="label bg-blue">C</small> @endif
                                                                @if($permission['transactionRead']) <small class="label bg-green">R</small> @endif
                                                                @if($permission['transactionUpdate']) <small class="label bg-yellow">U</small> @endif
                                                                @if($permission['transactionDelete']) <small class="label bg-red">D</small> @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </table>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="email">User Type</label>
                                                <select name="userTypeId" id="userTypeId" name="userTypeId" class="form-control" required>
                                                    <option value="" disabled>Select User Type</option>
                                                    @foreach ($userTypes['userTypes'] as $userType)
                                                        @if ($userType['user_permission']) 
                                                            <option value="{{ $userType['id'] }}">{{ $userType['type'] }}</option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div><!--end form-group-->
                                        </div>
                                        @if (Auth::user()->isSuperAdmin())    
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="restaurantId">Restaurant</label>
                                                <select name="restaurantId" id="restaurantId" class="form-control" required>
                                                    <option value="" disabled>Select Restaurant</option>
                                                    @foreach ($restaurants as $restaurant)
                                                        <option value="{{ $restaurant['id'] }}">{{ $restaurant['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div><!--end form-group-->
                                        </div>
                                        @else
                                        <input type="hidden" name="restaurantId" value="{{ Auth::user()->diningDetails()->restaurantId }}">
                                        @endif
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
                                                <label for="password">Password</label>
                                                <input type="password" name="password" id="password" class="form-control" size="50" value="{{old('password')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-6">
                                                <label for="confirm_password">Confirm Password</label>
                                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" size="50" value="{{old('confirm_password')}}">
                                            </div><!--end form-group-->
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mb-6">
                                                <label for="designation">Designation / Position</label>
                                                <input type="text" name="designation" id="designation" class="form-control" size="50" value="{{old('designation')}}">
                                            </div><!--end form-group-->
                                        </div>
                                    </div><!--end form-group-->
                                </div><!--end card-body--> 
                                <div class="card-footer">
                                    <div class="btn-toolbar form-group mb-0 float-left">
                                        <a href="/diningAdmin/list/4" class="btn btn-primary m-1"> <i class="fa fa-arrow-left"></i><span> Back</span></a>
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

@section('customPageJS')
    {{-- Upload Plugin Scripts --}}
    <script src={{asset('plugins/dropify/js/dropify.min.js')}}></script>
@endsection 