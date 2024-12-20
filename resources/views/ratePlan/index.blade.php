@extends('layout')

@section('title', 'Hotel - Rate Plans')

@section('customPageCSS')
    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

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
    </style>

@endsection

@section('content')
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel Management</a></li>
                                    <li class="breadcrumb-item"><a href="/hotel"></a>{{ $hotel['hotelName'] }}</li>
                                    <li class="breadcrumb-item active">Rate Plans</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Rate Plans</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                {{-- RESPONSE MESSAGE STARTS HERE --}}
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
                {{-- ENDS HERE --}}

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of {{ $hotel['hotelName'] }} Active Rate Plans</h5>
                                <small>Below are the list of active rate plans under  {{ $hotel['hotelName'] }}.</small>
                            </div>
                            <div class="card-body">
                                
                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelCreate == 1)
                                <div class="float-right">
                                    <a href="/hotel/ratePlan/create/{{Crypt::encryptString($hotel['id'])}}" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Rate Plan</a>
                                </div>
                                @endif
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Plan Name</th>
                                                <th>Valid From</th>
                                                <th>Expires At</th>
                                                <th>Inclusions</th>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && (Auth::user()->userType->userPermission[0]->hotelUpdate == 1 || Auth::user()->userType->userPermission[0]->hotelDelete == 1))
                                                <th width="10%">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($ratePlans['ratePlans'] as $ratePlan)
                                            <tr>
                                                <td hidden>{{ $ratePlan['id'] }}</td>
                                                <td>{{ $ratePlan['planName'] }}</td>
                                                <td>{{ date('M d, Y', strtotime($ratePlan['validFrom'])) }}</td>
                                                <td>{{ date('M d, Y', strtotime($ratePlan['validUntil'])) }}</td>
                                                <td>
                                                    <ul>
                                                        @foreach ($ratePlan['inclusion'] as $inclusion)
                                                            <li>{{ $inclusion['amenity']['amenity'] }}</li>
                                                        @endforeach
                                                    </ul>
                                                </td>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && (Auth::user()->userType->userPermission[0]->hotelUpdate == 1 || Auth::user()->userType->userPermission[0]->hotelDelete == 1))
                                                <td>
                                                    @if (Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                                                        <div class="btn-group" role="group">
                                                            <a href="/hotel/ratePlan/view/{{Crypt::encryptString($ratePlan['id'])}}/{{Crypt::encryptString($hotel['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                        </div>
                                                    @endif
                                                    @if(empty($ratePlan['room']) && Auth::user()->userType->userPermission[0]->hotelDelete == 1)
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $ratePlan['id'] }}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                                        </div>
                                                    @endif
                                                </td>
                                                @endif
                                                @include('modals.deleteRatePlan', [
                                                    'id' => $ratePlan['id'],
                                                    'name' => $ratePlan['planName'],
                                                    'type' => 'Rate Plan',
                                                    'action' => '/hotel/ratePlan/delete/' . Crypt::encryptString($ratePlan['id']),
                                                ])
                                                @include('modals.deleteRatePlan', [
                                                    'id' => $ratePlan['id'],
                                                    'name' => $ratePlan['planName'],
                                                    'type' => 'Rate Plan',
                                                    'action' => '/hotel/ratePlan/delete/' . Crypt::encryptString($ratePlan['id']),
                                                ])
                                            </tr><!--end tr-->
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div><!--end card-body-->
                        </div><!--end card-->
                    </div> <!--end col-->
                </div><!--end row-->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of {{ $hotel['hotelName'] }} Obsolete Rate Plans</h5>
                                <small>Below are the list of obsolete rate plans under  {{ $hotel['hotelName'] }}.</small>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive dash-social">
                                    <table id="ratePlanTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Plan Name</th>
                                                <th>Valid From</th>
                                                <th>Expires At</th>
                                                <th>Inclusions</th> 
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && (Auth::user()->userType->userPermission[0]->hotelUpdate == 1 || Auth::user()->userType->userPermission[0]->hotelDelete == 1))
                                                <th width="10%">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($obsoleteRatePlans['ratePlans'] as $ratePlan)
                                            <tr>
                                                <td hidden>{{ $ratePlan['id'] }}</td>
                                                <td>{{ $ratePlan['planName'] }}</td>
                                                <td>{{ date('M d, Y', strtotime($ratePlan['validFrom'])) }}</td>
                                                <td>{{ date('M d, Y', strtotime($ratePlan['validUntil'])) }}</td>
                                                <td>
                                                    <ul>
                                                        @foreach ($ratePlan['inclusion'] as $inclusion)
                                                            <li>{{ $inclusion['amenity']['amenity'] }}</li>
                                                        @endforeach
                                                    </ul>
                                                </td>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && (Auth::user()->userType->userPermission[0]->hotelUpdate == 1 || Auth::user()->userType->userPermission[0]->hotelDelete == 1))
                                                <td>
                                                    @if (Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                                                    <div class="btn-group" role="group">
                                                        <a href="/hotel/ratePlan/view/{{Crypt::encryptString($ratePlan['id'])}}/{{Crypt::encryptString($hotel['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                    </div>
                                                    @endif
                                                    @if(empty($ratePlan['room']) && Auth::user()->userType->userPermission[0]->hotelDelete == 1)
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $ratePlan['id'] }}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                                        </div>
                                                    @endif
                                                </td>
                                                @endif
                                                @include('modals.deleteRatePlan', [
                                                    'id' => $ratePlan['id'],
                                                    'name' => $ratePlan['planName'],
                                                    'type' => 'Rate Plan',
                                                    'action' => '/hotel/ratePlan/delete/' . Crypt::encryptString($ratePlan['id']),
                                                ])
                                                @include('modals.deleteRatePlan', [
                                                    'id' => $ratePlan['id'],
                                                    'name' => $ratePlan['planName'],
                                                    'type' => 'Rate Plan',
                                                    'action' => '/hotel/ratePlan/delete/' . Crypt::encryptString($ratePlan['id']),
                                                ])
                                            </tr><!--end tr-->
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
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
<script src={{ asset('plugins/datatables/jquery.dataTables.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.select.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.print.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.html5.min.js') }}></script>
<script src={{ asset('plugins/datatables/dataTables.buttons.min.js') }}></script>
<script src={{ asset('plugins/datatables/buttons.colVis.min.js') }}></script>
<script src={{ asset('plugins/datatables/jszip.min.js') }}></script>

{{-- Responsive Datatable --}}
<script src={{ asset('plugins/datatables/responsive.bootstrap4.min.js') }}></script>
<script>
    $(document).ready(function(){
        var table = $('#hotelTable, #ratePlanTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
</script>
@endsection
