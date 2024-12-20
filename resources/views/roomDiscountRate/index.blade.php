@extends('layout')
@section('title', 'Discount Rate Plans')
@section('customPageCSS')

    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    {{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    {{-- Selectize Email Tags Plugin --}}
    <link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />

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
                            <h4 class="page-title">Discount Rate Plans</h4>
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of {{ $hotel['hotelName'] }} Discount Rate Plans</h5>
                                <small>Below are the list of discount rate plans in {{ $hotel['hotelName'] }}.</small>
                            </div>
                            <div class="card-body">
                
                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelCreate == 1)
                                <div class="float-right">
                                    <a href="/hotel/discount/create/{{ Crypt::encryptString($hotel['id'])}}" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Discount Rate Plan</a>
                                </div>
                                @endif
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table table-bordered" style="width: 100%">
                                        <thead class="thead-light">
                                            <tr>
                                                <th >ID</th>
                                                <th >Name</th>
                                                <th >Rate (%)</th>
                                                <th >Valid From</th>
                                                <th >Valid Until</th>
                                                <th >Status</th>
                                                <th >Created At</th>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && (Auth::user()->userType->userPermission[0]->hotelUpdate == 1 || Auth::user()->userType->userPermission[0]->hotelDelete == 1))
                                                <th width="10%" >Actions</th>
                                                @endif
                                            </tr>
                                        </thead>
                
                                        <tbody>
                                            @foreach ($discountRates['discountRates'] as $discount)
                                                <tr>
                                                    <td>{{ $discount['id'] }}</td>
                                                    <td>{{ $discount['discountName'] }}</td>
                                                    <td>{{ $discount['rate'] }} %</td>
                                                    <td>{{ date('F j, Y', strtotime($discount['validFrom'])) }}</td>
                                                    <td>{{ date('F j, Y', strtotime($discount['validUntil'])) }}</td>
                
                                                    <td>
                                                        @if ($discount['status'] == 1)
                                                            <span style="color: green">Active</span>
                                                        @else
                                                            <span style="color: red">Deactivated</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ date('F j, Y g:i a ', strtotime($discount['created_at'])) }}</td>
                                                    @if (Auth::user()->userType->userPermission->isNotEmpty() && (Auth::user()->userType->userPermission[0]->hotelUpdate == 1 || Auth::user()->userType->userPermission[0]->hotelDelete == 1))
                                                    <td>
                                                        @if (Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                                                            <div class="btn-group" role="group">
                                                                <a href="/hotel/discount/view/{{ Crypt::encryptString($discount['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                            </div>
                                                            @if ($discount['status'] == '1')
                                                                <div class="btn-group" role="group">
                                                                    <a href="#" data-toggle="modal" data-target="#deactivateModal{{ $discount['id'] }}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate"></i></a>
                                                                </div>
                                                            @else
                                                                <div class="btn-group" role="group">
                                                                    <a href="#" data-toggle="modal" data-target="#activateModal{{ $discount['id'] }}" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                                </div>
                                                            @endif
                                                        @endif
                                                        
                                                        @if (Auth::user()->userType->userPermission[0]->hotelDelete == 1)
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $discount['id'] }}" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                                        </div>
                                                        @endif
                                                    </td>
                                                    @endif
                                                </tr><!--end tr-->
                                                @include('modals.activate', [
                                                    'id' => $discount['id'],
                                                    'name' => $discount['discountName'],
                                                    'type' => 'Discount Rate Plan',
                                                    'action' => '/hotel/discount/activate/' . Crypt::encryptString($discount['id']),
                                                ])
                
                                                @include('modals.deactivate', [
                                                    'id' => $discount['id'],
                                                    'name' => $discount['discountName'],
                                                    'type' => 'Discount Rate Plan',
                                                    'action' => '/hotel/discount/deactivate/' . Crypt::encryptString($discount['id']),
                                                ])
                
                                                @include('modals.deactivateMany', [
                                                    'type' => 'Discount Rate Plan',
                                                ])
                
                                                @include('modals.delete', [
                                                    'id' => $discount['id'],
                                                    'name' => $discount['discountName'],
                                                    'type' => 'Discount Rate Plan',
                                                    'action' => '/hotel/discount/delete/' . Crypt::encryptString($discount['id']),
                                                ])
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

    {{-- Selectize Email Tags Plugin --}}
    <script src={{ asset('plugins/selectize/js/standalone/selectize.min.js') }}></script>
    {{-- Datatable Script --}}
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });

            var table = $('#hotelTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
                    
            });
        });
    </script>
@endsection

