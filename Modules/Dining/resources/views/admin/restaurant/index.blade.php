@extends('layout')

@section('title', 'Dining')
@section('customPageCSS')

<link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
<link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
<link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dining Management</a></li>
                                <li class="breadcrumb-item active">Restaurant </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Restaurant </h4>
                    </div>
                </div>
            </div>
            <!-- Page Content -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>General Information</h5>
                            <small>Items with (<span style="color:red">*</span>) are required.</small>
                        </div>

                        {{-- Franchise List --}}
                        <div class="card-body tw-my-5">
                            <!-- Placeholder for success alert -->
                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <form action="{{ route('restaurant.store') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name" class="form-label required">Restaurant
                                                        Name</label>
                                                    <input type="text" class="form-control" id="name" name="name"
                                                        required>
                                                    @error('name') <small style="color:red">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="street_address" class="form-label required">Street
                                                        Address</label>
                                                    <input type="text" class="form-control" id="street_address"
                                                        name="street_address" required>
                                                    @error('street_address') <small style="color:red">{{ $message }}</small> 
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="city" class="form-label required">City</label>
                                                    <input type="text" class="form-control" id="city" name="city"
                                                        required>
                                                    @error('city') <small style="color:red">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="country_id" class="form-label required">Country</label>
                                                    <input type="text" class="form-control" id="country_id"
                                                        name="country_id" required>
                                                    @error('country_id') <small style="color:red">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="description"
                                                        class="form-label required">Description</label>
                                                    <textarea class="form-control" id="description"
                                                        name="description"></textarea>
                                                    @error('description') <small style="color:red">{{ $message
                                                        }}</small> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email" class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="email" name="email">
                                                    @error('email') <small style="color:red">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="is_active" class="form-label">Is Active</label>
                                                    <input type="checkbox" id="is_active" name="is_active">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="is_featured" class="form-label">Is Featured</label>
                                                    <input type="checkbox" id="is_featured" name="is_featured">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="longitude" class="form-label">Longitude</label>
                                                    <input type="text" class="form-control" id="longitude"
                                                        name="longitude">
                                                    @error('longitude') <small style="color:red">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="latitude" class="form-label">Latitude</label>
                                                    <input type="text" class="form-control" id="latitude"
                                                        name="latitude">
                                                    @error('latitude') <small style="color:red">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="contract_expiration" class="form-label">Contract
                                                        Expiration</label>
                                                    <input type="date" class="form-control" id="contract_expiration"
                                                        name="contract_expiration">
                                                    @error('contract_expiration') <small style="color:red">{{ $message
                                                        }}</small> @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="franchise_id" class="form-label">Franchise</label>
                                                    <select class="form-control" id="franchise_id" name="franchise_id">
                                                        <option value="">Select Franchise</option>
                                                        @foreach($franchises as $franchise)
                                                        <option value="{{ $franchise->id }}">{{ $franchise->name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    @error('franchise_id') <small style="color:red">{{ $message
                                                        }}</small> @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Add Restaurant</button>
                                    </form>
                                    <hr />
                                    <div id="travelPackagetable_filter" class="dataTables_filter">
                                        <label>
                                            Search:
                                            <input type="search" class="form-control form-control-sm" placeholder=""
                                                aria-controls="travelPackagetable">
                                        </label>
                                    </div>

                                    {{-- <table id="franchiseTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Alias</th>
                                                <th>Validity From</th>
                                                <th>Validity To</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($franchises as $franchise)
                                            <tr>
                                                <td>{{ $franchise->name }}</td>
                                                <td>{{ $franchise->alias }}</td>
                                                <td>{{ $franchise->validity_from }}</td>
                                                <td>{{ $franchise->validity_to }}</td>
                                                <td>
                                                    <form action="{{ route('franchise.destroy', $franchise->id) }}"
                                                        method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            onclick="return confirm('Are you sure you want to delete this franchise?')"
                                                            style="cursor: pointer;">
                                                            <i class="fas fa-trash text-danger font-16"
                                                                title="Delete"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table> --}}

                                    {{-- {{ $franchises->links() }}
                                    <div class="dataTables_info" id="travelPackagetable_info" role="status"
                                        aria-live="polite">Showing {{ $franchises->firstItem() }} to {{
                                        $franchises->lastItem() }}
                                        of {{ $franchises->total() }} entries</div>
                                    <div class="dataTables_paginate paging_simple_numbers"
                                        id="travelPackagetable_paginate">
                                        {{ $franchises->links() }}
                                    </div> --}}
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
            var tableActive = $('#diningTableActive').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });

            var tableUnactive = $('#diningTableUnactive').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
</script>
@endsection