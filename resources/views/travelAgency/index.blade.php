@extends('layout')

@section('title', 'Travel Agency')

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
    @include('travelAgency.create')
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Travel Agency</a></li>
                                </ol>
                            </div>
                            <h4 class="page-title">Travel Agency</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">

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

                                <div class="float-right">
                                    <a href="#" class="btn btn-primary px-4 mt-0 mb-3" data-toggle="modal" data-target="#addHotelModal"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Travel Agency</a>
                                </div>

                                <h4 class="header-title mt-0">List of Travel Agencies</h4>
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Travel Agency</th>
                                                <th>Contact Person</th>
                                                <th>Contact No.</th>
                                                <th>Email</th>
                                                <th>Address</th>
                                                <th>City</th>
                                                <th>Country</th>
                                                <th>Status</th>
                                                <th>Created At</th>
                                                <th width="10%">Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($travelAgencies['travelAgencies'] as $travelAgency)
                                                <tr>
                                                    <td>{{ $travelAgency['id'] }}</td>
                                                    <td>{{ $travelAgency['travelAgency'] }}</td>
                                                    <td>{{ $travelAgency['contactPerson'] }}</td>
                                                    <td>{{ $travelAgency['contactNumber'] }}</td>
                                                    <td>{{ $travelAgency['email'] }}</td>
                                                    <td>{{ $travelAgency['address'] }}</td>
                                                    <td>{{ $travelAgency['city'] }}</td>
                                                    <td>{{ $travelAgency['country'] }}</td>
                                                    <td>
                                                        @if ($travelAgency['status'] == 1)
                                                            <span style="color: green">Active</span>
                                                        @else
                                                            <span style="color: red">Deactivated</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ date('F j, Y g:i a ', strtotime($travelAgency['created_at'])) }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/travelAgency/view/{{ Crypt::encryptString($travelAgency['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                        </div>
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $travelAgency['id'] }}" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                                        </div>
                                                    </td>
                                                </tr><!--end tr-->

                                                @include('modals.delete', [
                                                    'id' => $travelAgency['id'],
                                                    'name' => $travelAgency['travelAgency'],
                                                    'type' => 'Travel Agency',
                                                    'action' => '/travelAgency/delete/' . Crypt::encryptString($travelAgency['id']),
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
