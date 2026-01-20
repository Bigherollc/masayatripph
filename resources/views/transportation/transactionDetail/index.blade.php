@extends('layout')

@section('title', 'All Transport Bookings')
@section('customPageCSS')
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    <style>
        th {
            vertical-align: middle !important;
        }

        .badge-status {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
        }
    </style>
@endsection

@section('content')
    <div class="page-wrapper">
        <div class="page-content-tab">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box">
                            <div class="float-right">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="/transportVehicle">Transport Vehicles</a></li>
                                    <li class="breadcrumb-item active">All Bookings</li>
                                </ol>
                            </div>
                            <h4 class="page-title">All Transport Bookings</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="header-title mt-0">Filter Transactions</h4>
                                <small class="mt-3">Please click filter button to view results.</small>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="/transaction/transportation">
                                    <div class="row">
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label for="filterBy">Filter By</label>
                                                <select name="filterBy" id="filterBy" class="form-control">
                                                    <option value="" hidden>Select Filter</option>
                                                    <option value="all"
                                                        @if (Request::get('filterBy') == 'all') {{ 'selected' }} @endif>All
                                                    </option>
                                                    <option value="bookingDate"
                                                        @if (Request::get('filterBy') == 'bookingDate') {{ 'selected' }} @endif>Booking
                                                        Date
                                                    </option>
                                                    <option value="travelDate"
                                                        @if (Request::get('filterBy') == 'travelDate') {{ 'selected' }} @endif>
                                                        Travel Date
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group w-100">
                                                <label for="dates">Select Date</label>
                                                <input type="text" name="dates" id="dates" class="form-control"
                                                    value="{{ $dateRange }}">
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group w-100">
                                                <label for="status">Filter By</label>
                                                <select name="status" id="status" class="form-control">
                                                    <option value="">All</option>
                                                    <option value="paid"
                                                        @if (Request::get('status') == 'paid') {{ 'selected' }} @endif>Paid
                                                    </option>
                                                    <option value="unpaid"
                                                        @if (Request::get('status') == 'unpaid') {{ 'selected' }} @endif>Unpaid
                                                    </option>
                                                    <option value="pending"
                                                        @if (Request::get('status') == 'pending') {{ 'selected' }} @endif>Pending
                                                    </option>
                                                    <option value="in_progress"
                                                        @if (Request::get('status') == 'in_progress') {{ 'selected' }} @endif>In
                                                        Progress</option>
                                                    <option value="confirmed"
                                                        @if (Request::get('status') == 'confirmed') {{ 'selected' }} @endif>
                                                        Confirmed</option>
                                                    <option value="completed"
                                                        @if (Request::get('status') == 'completed') {{ 'selected' }} @endif>
                                                        Completed</option>
                                                    <option value="cancelled"
                                                        @if (Request::get('status') == 'cancelled') {{ 'selected' }} @endif>
                                                        Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <button type="submit" class="btn btn-primary mt-4" style="width: 100%">
                                                Filter
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5>Transport Wizard Bookings</h5>
                                <small>All bookings made through the transport wizard</small>
                            </div>
                            <div class="card-body">
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error')
                                        <div class="alert alert-success mb-3" role="alert">
                                            {{ session('response')['message'] }}
                                        </div>
                                    @else
                                        <div class="alert alert-danger mb-3" role="alert">
                                            <ul class="mb-0">
                                                @foreach (session('response')['errors'] as $error)
                                                    <li>{{ is_array($error) ? $error[0] : $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif

                                <div class="table-responsive">
                                    <div class="d-flex justify-content-end mb-3">
                                        <!-- Export Transaction Button -->
                                        <a href="/transportVehicle/export" class="btn btn-secondary px-4">
                                            <i class="mdi mdi-export mr-2"></i>Export Transaction
                                        </a>
                                    </div>
                                    <table id="bookingsTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Booking DATE</th>
                                                <th>BOOKING NUMBER</th>
                                                <th>CUSTOMER DETAILS</th>
                                                <th>VEHICLE</th>
                                                <th>SERVICE</th>
                                                <th>DESIRED DATE & TIME</th>
                                                <th>UNIT PRICE </th>
                                                <th>CURRENCY OR PTS </th>
                                                <th>TOTAL PRICE </th>
                                                <th>PAYMENT</th>
                                                <th>STATUS</th>
                                                <th>ACTION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($bookings as $booking)
                                                <tr>
                                                    <td>
                                                        {{ $booking->created_at->format('m/d/y') }}
                                                    </td>
                                                    <td>
                                                        <strong>{{ $booking->booking_number }}</strong>
                                                    </td>
                                                    <td>
                                                        {{ $booking->customer_name }}
                                                        <br><small>{{ $booking->customer_email }}</small>
                                                        <br><small>{{ $booking->customer_phone }}</small>
                                                    </td>
                                                    <td>
                                                        {{ $booking->vehicle->name ?? 'N/A' }}
                                                        @if ($booking->vehicle)
                                                            <br><small class="text-muted">{{ $booking->vehicle->brand }}
                                                                {{ $booking->vehicle->model }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge {{ $booking->service_type == 'pickup_drop' ? 'badge-primary' : 'badge-info' }}">
                                                            {{ $booking->service_type == 'pickup_drop' ? 'Pickup & Drop' : 'Car Hire' }}
                                                        </span>
                                                        @if ($booking->service_type == 'car_hire')
                                                            <br><small>{{ ucfirst($booking->hire_type) }}:
                                                                {{ $booking->hire_duration }}
                                                                {{ $booking->hire_type == 'hourly' ? 'hrs' : ($booking->hire_type == 'daily' ? 'days' : '') }}</small>
                                                        @else
                                                            <br><small>{{ number_format($booking->distance_km, 1) }}
                                                                km</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}
                                                        <br><small>{{ $booking->pickup_time }}</small>
                                                    </td>
                                                    <td>{{ $booking->base_fare }}</td>
                                                    <td>
                                                        {{ $booking->currency == 'POINTS' ? 'PTS' : $booking->currency }}
                                                    </td>
                                                    <td>
                                                        <strong>{{ number_format($booking->total_amount, 2) }}</strong>
                                                        {{-- @if ($booking->currency == 'POINTS')
                                                            <strong>{{ number_format($booking->total_amount, 2) }}
                                                                pts</strong>
                                                        @elseif ($booking->currency != 'POINTS' && $booking->currency != null)
                                                            @foreach ($currencies as $currency)
                                                                @if ($currency->code == $booking->currency)
                                                                    <strong>{{ $currency->symbol }}
                                                                        {{ number_format($booking->total_amount, 2) }}</strong>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <strong>{{ number_format($booking->total_amount, 2) }}</strong>
                                                        @endif --}}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-status 
                                                            @switch($booking->payment_status)
                                                                @case('paid') badge-success @break
                                                                @case('pending') badge-warning @break
                                                                @case('failed') badge-danger @break
                                                                @case('refunded') badge-secondary @break
                                                            @endswitch">
                                                            {{ ucfirst($booking->payment_status) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge badge-status 
                                                            @switch($booking->status)
                                                                @case('confirmed') badge-success @break
                                                                @case('pending') badge-warning @break
                                                                @case('in_progress') badge-info @break
                                                                @case('completed') badge-primary @break
                                                                @case('cancelled') badge-danger @break
                                                            @endswitch">
                                                            {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn btn-sm btn-secondary dropdown-toggle"
                                                                type="button" data-toggle="dropdown">
                                                                Update Status
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <form
                                                                    action="/transportVehicle/booking/{{ $booking->id }}/status"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="confirmed">
                                                                    <button type="submit"
                                                                        class="dropdown-item">Confirm</button>
                                                                </form>
                                                                <form
                                                                    action="/transportVehicle/booking/{{ $booking->id }}/status"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status"
                                                                        value="in_progress">
                                                                    <button type="submit" class="dropdown-item">In
                                                                        Progress</button>
                                                                </form>
                                                                <form
                                                                    action="/transportVehicle/booking/{{ $booking->id }}/status"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status"
                                                                        value="completed">
                                                                    <button type="submit"
                                                                        class="dropdown-item">Complete</button>
                                                                </form>
                                                                <div class="dropdown-divider"></div>
                                                                <form
                                                                    action="/transportVehicle/booking/{{ $booking->id }}/status"
                                                                    method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status"
                                                                        value="cancelled">
                                                                    <button type="submit"
                                                                        class="dropdown-item text-danger">Cancel</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted">Showing {{ $bookings->firstItem() }} to
                                            {{ $bookings->lastItem() }} of
                                            {{ $bookings->total() }} results</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <label for="perPage" class="mb-0 text-muted"
                                                style="white-space: nowrap;">Per page:</label>
                                            <select id="perPage" class="form-control form-control-sm"
                                                style="width: auto;" onchange="changePerPage(this.value)">
                                                <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5
                                                </option>
                                                <option value="10"
                                                    {{ request('perPage', 10) == 10 ? 'selected' : '' }}>10</option>
                                                <option value="20" {{ request('perPage') == 20 ? 'selected' : '' }}>20
                                                </option>
                                                <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50
                                                </option>
                                                <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>
                                                    100</option>
                                            </select>
                                        </div>
                                        {{ $bookings->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                                    </div>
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
    <script src={{ asset('plugins/datatables/jquery.dataTables.min.js') }}></script>
    <script src={{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#bookingsTable').DataTable({
                order: [
                    [0, 'desc']
                ],
                paging: false,
                info: false
            });

            var table = $('#diningTransactionTable').DataTable({
                dom: 'Brt',
                buttons: ['csv', 'excel', 'pdf'],
                paging: false,
                searching: false,
                responsive: true,
                order: [
                    [0, 'desc']
                ],
                info: false
            });

            $('input[name="dates"]').daterangepicker();

        });

        function changePerPage(value) {
            const url = new URL(window.location.href);
            url.searchParams.set('perPage', value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }
    </script>
@endsection
