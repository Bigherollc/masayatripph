@extends('layout')

@section('title', 'All Transport Bookings')
@section('customPageCSS')
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    <style>
        th { vertical-align: middle !important; }
        .badge-status { font-size: 0.75rem; padding: 0.35rem 0.65rem; }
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
                                    <table id="bookingsTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Booking #</th>
                                                <th>Customer</th>
                                                <th>Vehicle</th>
                                                <th>Service</th>
                                                <th>Date/Time</th>
                                                <th>Amount</th>
                                                <th>Payment</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($bookings as $booking)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $booking->booking_number }}</strong>
                                                        <br><small class="text-muted">{{ $booking->created_at->format('M d, Y H:i') }}</small>
                                                    </td>
                                                    <td>
                                                        {{ $booking->customer_name }}
                                                        <br><small>{{ $booking->customer_email }}</small>
                                                        <br><small>{{ $booking->customer_phone }}</small>
                                                    </td>
                                                    <td>
                                                        {{ $booking->vehicle->name ?? 'N/A' }}
                                                        @if($booking->vehicle)
                                                            <br><small class="text-muted">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $booking->service_type == 'pickup_drop' ? 'badge-primary' : 'badge-info' }}">
                                                            {{ $booking->service_type == 'pickup_drop' ? 'Pickup & Drop' : 'Car Hire' }}
                                                        </span>
                                                        @if($booking->service_type == 'car_hire')
                                                            <br><small>{{ ucfirst($booking->hire_type) }}: {{ $booking->hire_duration }} 
                                                                {{ $booking->hire_type == 'hourly' ? 'hrs' : ($booking->hire_type == 'daily' ? 'days' : '') }}</small>
                                                        @else
                                                            <br><small>{{ number_format($booking->distance_km, 1) }} km</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($booking->pickup_date)->format('M d, Y') }}
                                                        <br><small>{{ $booking->pickup_time }}</small>
                                                    </td>
                                                    <td>
                                                        <strong>₱{{ number_format($booking->total_amount, 2) }}</strong>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-status 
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
                                                        <span class="badge badge-status 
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
                                                            <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                                                                Update Status
                                                            </button>
                                                            <div class="dropdown-menu">
                                                                <form action="/transportVehicle/booking/{{ $booking->id }}/status" method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="confirmed">
                                                                    <button type="submit" class="dropdown-item">Confirm</button>
                                                                </form>
                                                                <form action="/transportVehicle/booking/{{ $booking->id }}/status" method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="in_progress">
                                                                    <button type="submit" class="dropdown-item">In Progress</button>
                                                                </form>
                                                                <form action="/transportVehicle/booking/{{ $booking->id }}/status" method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="completed">
                                                                    <button type="submit" class="dropdown-item">Complete</button>
                                                                </form>
                                                                <div class="dropdown-divider"></div>
                                                                <form action="/transportVehicle/booking/{{ $booking->id }}/status" method="POST" style="display:inline;">
                                                                    @csrf
                                                                    <input type="hidden" name="status" value="cancelled">
                                                                    <button type="submit" class="dropdown-item text-danger">Cancel</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-3">
                                    {{ $bookings->links() }}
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

    <script>
        $(document).ready(function() {
            $('#bookingsTable').DataTable({
                order: [[0, 'desc']],
                paging: false,
                info: false
            });
        });
    </script>
@endsection
