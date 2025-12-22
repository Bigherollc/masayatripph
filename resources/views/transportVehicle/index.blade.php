@extends('layout')

@section('title', 'Transport Vehicles')
@section('customPageCSS')
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    <style>
        th { vertical-align: middle !important; }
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
        .badge-vehicle-type {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
        }
        .vehicle-thumb {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Transport Management</a></li>
                                    <li class="breadcrumb-item active">Vehicles</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Transport Vehicles</h4>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Google Maps API Key Settings</h5>
                            </div>
                            <div class="card-body">
                                <form action="/transportVehicle/updateGoogleMapsKey" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Google Maps API Key</label>
                                                <input type="text" name="google_maps_api_key" class="form-control" 
                                                    value="{{ $googleMapsApiKey }}" placeholder="Enter your Google Maps API Key">
                                                <small class="text-muted">Required for location services in the transport wizard.</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="submit" class="btn btn-primary btn-block">Update API Key</button>
                                            </div>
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
                                <h5>List of Transport Vehicles</h5>
                                <small>Manage vehicles available for pickup/drop and car hire services</small>
                            </div>
                            <div class="card-body">
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error')
                                        <div class="alert alert-success mb-3" role="alert">
                                            <i data-feather="check-circle" class="align-self-center menu-icon"></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @else
                                        <div class="alert alert-danger mb-3" role="alert">
                                            <i data-feather="alert-circle" class="align-self-center menu-icon"></i>
                                            <strong>Error:</strong>
                                            <ul class="mb-0">
                                                @foreach (session('response')['errors'] as $error)
                                                    <li>{{ is_array($error) ? $error[0] : $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif

                                <div class="float-right mb-3">
                                    <a href="/transportVehicle/bookings" class="btn btn-info px-4">
                                        <i class="mdi mdi-calendar-check mr-2"></i>All Bookings
                                    </a>
                                    <a href="/transportVehicle/create" class="btn btn-primary px-4">
                                        <i class="mdi mdi-plus-circle-outline mr-2"></i>Add Vehicle
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table id="vehiclesTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Name</th>
                                                <th>Type</th>
                                                <th>Capacity</th>
                                                <th>Location</th>
                                                <th>Service Radius</th>
                                                <th>Services</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($vehicles as $vehicle)
                                                <tr>
                                                    <td>
                                                        @if ($vehicle->images->where('is_primary', true)->first())
                                                            <img src="{{ asset('storage/' . $vehicle->images->where('is_primary', true)->first()->image_path) }}" 
                                                                class="vehicle-thumb" alt="{{ $vehicle->name }}">
                                                        @elseif ($vehicle->images->first())
                                                            <img src="{{ asset('storage/' . $vehicle->images->first()->image_path) }}" 
                                                                class="vehicle-thumb" alt="{{ $vehicle->name }}">
                                                        @else
                                                            <div class="vehicle-thumb bg-light d-flex align-items-center justify-content-center">
                                                                <i class="mdi mdi-car text-muted" style="font-size: 24px;"></i>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $vehicle->name }}</strong>
                                                        @if ($vehicle->brand || $vehicle->model)
                                                            <br><small class="text-muted">{{ $vehicle->brand }} {{ $vehicle->model }}</small>
                                                        @endif
                                                        @if ($vehicle->plate_number)
                                                            <br><small class="text-info">{{ $vehicle->plate_number }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-vehicle-type 
                                                            @switch($vehicle->vehicle_type)
                                                                @case('sedan') badge-primary @break
                                                                @case('suv') badge-info @break
                                                                @case('van') badge-warning @break
                                                                @case('luxury') badge-dark @break
                                                                @case('minibus') badge-secondary @break
                                                            @endswitch">
                                                            {{ ucfirst($vehicle->vehicle_type) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <i class="mdi mdi-account-multiple"></i> {{ $vehicle->passenger_capacity }}
                                                        <br>
                                                        <i class="mdi mdi-bag-checked"></i> {{ $vehicle->luggage_capacity }}
                                                    </td>
                                                    <td>
                                                        <small>{{ Str::limit($vehicle->parked_address, 30) }}</small>
                                                    </td>
                                                    <td>{{ $vehicle->service_radius_km }} km</td>
                                                    <td>
                                                        @if ($vehicle->available_for_pickup_drop)
                                                            <span class="badge badge-success mb-1">Pickup/Drop</span>
                                                        @endif
                                                        @if ($vehicle->available_for_car_hire)
                                                            <span class="badge badge-info">Car Hire</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($vehicle->is_active)
                                                            <span class="badge badge-success">Active</span>
                                                        @else
                                                            <span class="badge badge-danger">Inactive</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="/transportVehicle/edit/{{ $vehicle->id }}" class="btn btn-sm btn-primary" title="Edit">
                                                            <i class="mdi mdi-pencil"></i>
                                                        </a>
                                                        <a href="/transportVehicle/toggle/{{ $vehicle->id }}" class="btn btn-sm {{ $vehicle->is_active ? 'btn-warning' : 'btn-success' }}" 
                                                            title="{{ $vehicle->is_active ? 'Deactivate' : 'Activate' }}">
                                                            <i class="mdi {{ $vehicle->is_active ? 'mdi-pause' : 'mdi-play' }}"></i>
                                                        </a>
                                                        <a href="/transportVehicle/vehicle-bookings/{{ $vehicle->id }}" class="btn btn-sm btn-info" title="View Bookings">
                                                            <i class="mdi mdi-calendar"></i>
                                                        </a>
                                                    </td>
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
    <script src={{ asset('plugins/datatables/jquery.dataTables.min.js') }}></script>
    <script src={{ asset('plugins/datatables/dataTables.bootstrap4.min.js') }}></script>
    <script src={{ asset('plugins/datatables/dataTables.buttons.min.js') }}></script>
    <script src={{ asset('plugins/datatables/buttons.bootstrap4.min.js') }}></script>

    <script>
        $(document).ready(function() {
            $('#vehiclesTable').DataTable({
                order: [[1, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [0, 8] }
                ]
            });
        });
    </script>
@endsection
