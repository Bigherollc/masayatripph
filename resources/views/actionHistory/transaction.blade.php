@extends('layout')
@section('title', 'Transaction Action History')
@section('customPageCSS')

    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    {{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    {{-- Selectize Email Tags Plugin --}}
    <link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Transaction Action History</a>
                                    </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Transaction Action History</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Filter Transaction Action History</h5>
                                <small>Please click the filter button to view the results.</small>
                            </div>
                            <div class="card-body">
                                <form action="/actionHistory/transaction" method="GET">
                                    @csrf
                                    <div class="row">
                                        {{-- <div class="col-6">
                                <div class="form-group mt-2">
                                    <label for="hotel">Hotel</label>
                                    <select name="hotel" id="hotel" class="form-control">
                                        <option value="" hidden>Select Hotel</option>
                                        <option value="all" @if (Request::get('hotel') == 'all') {{ 'selected' }} @endif>All</option>
                                        @foreach ($hotels['hotels'] as $hotel)
                                            <option value="{{ Crypt::encryptString($hotel['id']) }}"
                                                @if (Request::get('hotel') && Request::get('hotel') != 'all')
                                                    @if (Crypt::decryptString(Request::get('hotel')) == $hotel['id'])
                                                        {{ "selected" }} 
                                                    @endif
                                                @endif>
                                                {{ $hotel['hotelName'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                                        <div class="col-12">
                                            <div class="form-group mt-2">
                                                <label for="user">User</label>
                                                <select name="user" id="user" class="form-control">
                                                    <option value="" hidden>Select User</option>
                                                    <option value="all"
                                                        @if (Request::get('user') == 'all') {{ 'selected' }} @endif>All
                                                    </option>
                                                    @foreach ($users['users'] as $user)
                                                        <option value="{{ Crypt::encryptString($user['id']) }}"
                                                            @if (Request::get('user') && Request::get('user') != 'all') @if (Crypt::decryptString(Request::get('user')) == $user['id'])
                                                        {{ 'selected' }} @endif
                                                            @endif>
                                                            {{ $user['firstName'] }} {{ $user['lastName'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group mt-2">
                                                <input type="checkbox" name="search" id="search">
                                                <label for="dates">Search By Creation Date</label><br>
                                                <label for="dates">Creation Date</label>
                                                <input type="text" name="dates" id="dates" class="form-control"
                                                    value="{{ $dateRange }}" disabled>
                                            </div>
                                        </div>
                                        <div class="col-2 offset-10">
                                            <button type="submit" class="btn btn-primary mt-4"
                                                style="width: 100%">Filter</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Transaction Action History</h5>
                                <small>Below are the list of transaction action histories.</small>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>User</th>
                                                <th>Transaction</th>
                                                <th>Action</th>
                                                <th>Description</th>
                                                <th>Created At</th>
                                                <th>Updated At</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($actionHistories['actionHistories'] as $history)
                                                <tr>
                                                    <td>{{ $history['user']['firstName'] ?? '' }}
                                                        {{ $history['user']['lastName'] ?? '' }} </td>
                                                    <td>{{ $history['transaction']['transactionNumber'] ?? '' }}</td>
                                                    <td>{{ $history['action'] ?? '' }}</td>
                                                    <td>{{ $history['description'] ?? '' }}</td>
                                                    <td>{{ date('F j, Y g:i a ', strtotime($history['created_at'])) ?? '' }}
                                                    </td>
                                                    <td>{{ date('F j, Y g:i a ', strtotime($history['updated_at'])) ?? '' }}
                                                    </td>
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

    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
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
        $('input[name="dates"]').daterangepicker();

        $('#search').on('click', function() {
            var check = document.getElementById('search').checked
            $('#dates').attr('disabled', !check)
        })
    </script>
@endsection
