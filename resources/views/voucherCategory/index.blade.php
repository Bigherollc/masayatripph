@extends('layout')
@section('title', 'Voucher Category')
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
        <!-- Page Content-->
        <div class="page-content-tab">
            <div class="container-fluid">
                <!-- Page-Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Voucher Management</a></li>
                                    <li class="breadcrumb-item active">Voucher Categories</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Voucher Categories</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Voucher Categories</h5>
                                <small>Below are the list of voucher Categories </small>
                            </div>
                            <div class="card-body">

                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherCreate == 1)
                                <div class="float-right">
                                    <a href="/voucherCategory/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Voucher Category</a>
                                </div>
                                @endif

                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Category</th>
                                                <th>Description</th>
                                                <th>Status</th>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherUpdate == 1)
                                                <th>Actions</th>
                                                @endif
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($voucherCategories as $voucherCategory)
                                            <tr>
                                                <td>{{ $voucherCategory['category'] }}</td>
                                                <td>{{ $voucherCategory['description'] }}</td>
                                                <td>
                                                    @if ($voucherCategory['status'] === 1)
                                                        <span class="text-success">Active</span>
                                                    @else
                                                        <span class="text-danger">Deactivated</span>
                                                    @endif
                                                </td>
                                                
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherUpdate == 1)
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="/voucherCategory/edit/{{Crypt::encryptString($voucherCategory['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                    </div>
                                                    @if ($voucherCategory['status'] === 1)
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deactivateModal{{ $voucherCategory['id'] }}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16"
                                                                    title="Deactivate"></i></a>
                                                        </div>
                                                    @else
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#activateModal{{ $voucherCategory['id'] }}" type="button" class="mr-2"><i
                                                                    class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                        </div>
                                                    @endif
                                                    
                                                </td>
                                                @endif
                                                {{-- @foreach ($hotels['hotels'] as $hotel)
                                                      <tr>
                                                          <td>{{ $hotel['hotelName'] }}</td>
                                                          <td>
                                                              <div class="btn-group" role="group">
                                                                  <a href="/voucherCategory/list/{{ Crypt::encryptString($hotel['id']) }}" type="button" class="mr-2"><i
                                                                          class="fas fa-eye text-primary font-16"></i></a>
                                                              </div>
                                                          </td>
                                                      </tr><!--end tr-->
                                                  @endforeach --}}
                                                @include('modals.activate', [
                                                    'id' => $voucherCategory['id'],
                                                    'name' => $voucherCategory['category'],
                                                    'type' => 'Voucher Category',
                                                    'action' => '/voucherCategory/activate/' . Crypt::encryptString($voucherCategory['id']),
                                                ])

                                                @include('modals.deactivate', [
                                                    'id' => $voucherCategory['id'],
                                                    'name' => $voucherCategory['category'],
                                                    'type' => 'Voucher Category',
                                                    'action' => '/voucherCategory/deactivate/' . Crypt::encryptString($voucherCategory['id']),
                                                ])
                                            </tr>    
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
            var table = $('#hotelTable').DataTable({
                dom: 'Bfrtip',

                buttons: ['csv', 'excel', 'copy']
            });
        });
    </script>
@endsection
