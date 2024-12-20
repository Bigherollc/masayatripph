@extends('layout')

@section('title', 'Merchant Type')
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

        input[type="checkbox"] {
          pointer-events:none;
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

                                    <li class="breadcrumb-item active">Merchant Type</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Merchant Type</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Merchant Types</h5>
                                <small>Below are the list of Merchant Types</small>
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
                                    <a href="/merchantType/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Merchant Type</a>
                                </div>
                                @endif

                                <div class="table-responsive dash-social">
                                    <table id="merchantTypeTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Merchant Type</th>
                                                <th>Tours</th>
                                                <th>Dining</th>
                                                <th>Transportation</th>
                                                <th>VIsa</th>
                                                <th>Created At</th>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherUpdate == 1)
                                                <th width="10%">Actions</th>
                                                @endif
                                            </tr>

                                        </thead>

                                        <tbody>
                                            @foreach ($merchantTypes as $merchantType)
                                            <tr>
                                                <td>{{ $merchantType['id'] }}</td>
                                                <td>{{ $merchantType['merchantType'] }}</td>
                                                <td>
                                                    <input type="checkbox" @if ($merchantType['isForTours'] == 1)
                                                        checked                                                        
                                                    @endif>
                                                </td>
                                                <td>
                                                    <input type="checkbox" @if ($merchantType['isForDining'] == 1)
                                                        checked                                                        
                                                    @endif>
                                                </td>
                                                <td>
                                                    <input type="checkbox" @if ($merchantType['isForTransportation'] == 1)
                                                        checked                                                        
                                                    @endif>
                                                </td>
                                                <td>
                                                    <input type="checkbox" @if ($merchantType['isForVisa'] == 1)
                                                        checked                                                        
                                                    @endif>
                                                </td>
                                                <td>{{ date('F j, Y g:i a ', strtotime($merchantType['created_at'])) }}</td>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->voucherUpdate == 1)
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="/merchantType/edit/{{Crypt::encryptString($merchantType['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                    </div>
                                                </td>
                                                @endif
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
    {{-- <script>
        $(document).ready(function() {
            $('.update-checkbox').on('change', function() {
                var merchantTypeId = $(this).data('id');
                var field = $(this).data('field');
                var isChecked = $(this).is(':checked') ? 1 : 0;

                $.ajax({
                    url: '{{ route('merchantTypes.updateStatus') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: merchantTypeId,
                        field: field,
                        value: isChecked
                    },
                    success: function(response) {
                        $('#alert-placeholder').html(`
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> The status has been updated.
                            </div>
                        `);

                        setTimeout(function() {
                            $('.alert').alert('close');
                        }, 3000);
                    },
                    error: function(xhr) {
                        console.log('Error updating status');
                    }
                });

            });
        });
    </script> --}}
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
            var table = $('#merchantTypeTable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
    </script>
@endsection
