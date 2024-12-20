@extends('layout')

@section('title', 'Merchant ')
@section('customPageCSS')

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Merchant Management</a></li>

                                    <li class="breadcrumb-item active">Merchant </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Merchant </h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Merchant</h5>
                                <small>Below are the list of merchant </small>
                            </div>
                            <div class="card-body">
                                <!-- Placeholder for success alert -->


                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error')
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @else
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error[0] }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                                {{-- ENDS HERE --}}

                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherCreate == 1)
                                <div class="float-right">
                                    <a href="/merchant/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add merchant</a>
                                </div>
                                @endif

                                <div class="table-responsive dash-social">
                                    <table id="merchantTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Merchant Name</th>
                                                <th>Merchant Type</th>
                                                <th>Contact Number</th>
                                                <th>Email</th>
                                                <th>Status</th>
                                                <th>Created At</th>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherUpdate == 1)
                                                <th width="10%">Actions</th>
                                                @endif
                                            </tr>

                                        </thead>

                                        <tbody>
                                            @foreach ($merchants as $merchant)
                                            <tr>
                                                <td>{{ $merchant['id'] }}</td>
                                                <td>{{ $merchant['merchantName'] }}</td>
                                                <td>{{ $merchant['merchant_type']['merchantType'] }}</td>
                                                <td>{{ $merchant['contactNo'] }}</td>
                                                <td>{{ $merchant['email'] }}</td>
                                                <td>
                                                    @if ($merchant['status'] === 1)
                                                        <span class="text-success">Active</span>
                                                    @else
                                                        <span class="text-danger">Deactivated</span>
                                                    @endif
                                                </td>
                                                <td>{{ date('F j, Y g:i a ', strtotime($merchant['created_at'])) }}</td>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherUpdate == 1)
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="/merchant/edit/{{Crypt::encryptString($merchant['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                    </div>
                                                    @if ($merchant['status'] === 1)
                                                        <div class="btn-group" role="group">
                                                            <a href="" data-toggle="modal" data-target="#deactivateModal{{ $merchant['id'] }}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16"
                                                                    title="Deactivate"></i></a>
                                                        </div>
                                                    @else
                                                        <div class="btn-group" role="group">
                                                            <a href="" data-toggle="modal" data-target="#activateModal{{ $merchant['id'] }}" type="button" class="mr-2"><i
                                                                    class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                        </div>
                                                    @endif
                                                </td>
                                                @endif
                                                @include('modals.activate', [
                                                    'id' => $merchant['id'],
                                                    'name' => $merchant['merchantName'],
                                                    'type' => 'Merchanat',
                                                    'action' => '/merchant/activate/' . Crypt::encryptString($merchant['id']),
                                                ])

                                                @include('modals.deactivate', [
                                                    'id' => $merchant['id'],
                                                    'name' => $merchant['merchantName'],
                                                    'type' => 'Merchant',
                                                    'action' => '/merchant/deactivate/' . Crypt::encryptString($merchant['id']),
                                                ])
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
        $(document).ready(function() {
            var table = $('#merchantTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
    </script>
@endsection
