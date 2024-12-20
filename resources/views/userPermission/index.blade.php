@extends('layout')
@section('title', 'User Permissions')
@section('customPageCSS')

<!-- DataTables -->
<link href="{{ asset('plugins/datatables/select.dataTables.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('plugins/datatables/buttons.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet" type="text/css" />

{{-- Selectize Email Tags Plugin --}}
<link href="{{ asset('plugins/selectize/css/selectize.default.css') }}" rel="stylesheet" type="text/css" />

<style>
    th {
        vertical-align: middle !important;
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

@include('userPermission.create')

<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="container-fluid">
            <!-- Page-Title -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="page-title-box">
                        <div class="float-right">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">User Permission</a></li>
                            </ol>
                        </div>
                        <h4 class="page-title">User Permission </h4>
                    </div><!--end page-title-box-->
                </div><!--end col-->
            </div><!--end row-->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            {{-- RESPONSE MESSAGE STARTS HERE --}}
                            @if(session('response') !== NULL)
                            @if(session('response')['message'] != "Error")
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
                            @endif
                            {{-- ENDS HERE --}}

                            <div class="float-right">
                                <a href="#" class="btn btn-primary px-4 mt-0 mb-3" data-toggle="modal" data-target="#addUserPermissionModal"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add User Permission</a>
                            </div>

                            <h4 class="header-title mt-0">List of User Permissions</h4>

                            <div class="table-responsive dash-social">
                                <table id="hotelTable" class="table table-bordered nowrap" style="width:100%">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>User Type</th>
                                            <th>User Management</th>
                                            <th>Hotel Management</th>
                                            <th>Transactions</th>
                                            <th>Tours</th>
                                            <th>Dining</th>
                                            <th>Transportation</th>
                                            <th>Visa</th>
                                            <th>Voucher Management</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($userPermissions['userPermissions'] as $userPermission)
                                        <tr>
                                            <td>{{ $userPermission['id'] }}</td>
                                            <td>{{ $userPermission['user_type']['type'] }}</td>
                                            <td>
                                                @if($userPermission['userCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['userRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['userUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['userDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                @if($userPermission['hotelCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['hotelRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['hotelUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['hotelDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                @if($userPermission['transactionCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['transactionRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['transactionUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['transactionDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                @if($userPermission['travelCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['travelRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['travelUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['travelDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                @if($userPermission['diningCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['diningRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['diningUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['diningDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                @if($userPermission['transportationCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['transportationRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['transportationUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['transportationDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                @if($userPermission['visaCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['visaRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['visaUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['visaDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                @if($userPermission['voucherCreate']) <small class="label bg-blue">C</small> @endif
                                                @if($userPermission['voucherRead']) <small class="label bg-green">R</small> @endif
                                                @if($userPermission['voucherUpdate']) <small class="label bg-yellow">U</small> @endif
                                                @if($userPermission['voucherDelete']) <small class="label bg-red">D</small> @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#editUserPermissionModal{{ $userPermission['id'] }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                                                </div>

                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#deleteModal{{$userPermission['id']}}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete Permission"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach

                                        <!-- Modal Includes -->
                                    
                                    </tbody>
                                </table>
                            </div>
                            @foreach ($userPermissions['userPermissions'] as $userPermission)
                            @include('userPermission.edit')
                            @include('modals.delete', ['id' => $userPermission['id'], 'name' => 'this User Permission', 'type' => 'User Permission', 'action' => '/userPermission/delete/'.$userPermission['id']])
                            @endforeach

                        </div><!--end card-body-->
                    </div><!--end card-->
                </div> <!--end col-->
            </div><!--end row-->
        </div>
    </div>
</div>

@endsection

@section('customPageJS')
{{-- Required datatable js --}}
<script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/dataTables.select.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/buttons.print.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/buttons.html5.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/buttons.colVis.min.js') }}"></script>
<script src="{{ asset('plugins/datatables/jszip.min.js') }}"></script>

{{-- Responsive Datatable --}}
<script src="{{ asset('plugins/datatables/responsive.bootstrap4.min.js') }}"></script>

{{-- Selectize Email Tags Plugin --}}
<script src="{{ asset('plugins/selectize/js/standalone/selectize.min.js') }}"></script>

{{-- Datatable Script --}}
<script>
    $(document).ready(function() {
        var table = $('#hotelTable').DataTable({
            dom: 'Bfrtip',
            buttons: ['csv', 'excel', 'copy'],
            scrollX: true
        });
    });
</script>

@endsection
