@extends('layout')

@section('title', 'Dining')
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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dining Management</a></li>
                                <li class="breadcrumb-item active">Vouchers </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Vouchers </h4>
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

                        {{-- Voucher List --}}
                        <div class="card-body tw-my-5">
                            <!-- Placeholder for success alert -->
                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <form action="{{ route('restaurant.vouchers.store') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Voucher Name</label>
                                                    <input type="text" class="form-control" id="name" name="name" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="unique">Unique</label>
                                                    <input type="text" class="form-control" id="unique" name="unique" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="validity_from">Validity From</label>
                                                    <input type="date" class="form-control" id="validity_from" name="validity_from" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="validity_to">Validity To</label>
                                                    <input type="date" class="form-control" id="validity_to" name="validity_to" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="masaya_points">Masaya Points</label>
                                                    <input type="number" class="form-control" id="masaya_points" name="masaya_points" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="quantity">Quantity</label>
                                                    <input type="number" class="form-control" id="quantity" name="quantity" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="max_amount">Max Amount</label>
                                                    <input type="number" step="1" class="form-control" id="max_amount" name="max_amount">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="min_amount">Min Amount</label>
                                                    <input type="number" step="1" class="form-control" id="min_amount" name="min_amount">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="restaurant_id">Restaurant</label>
                                                    <select class="form-control" id="restaurant_id" name="restaurant_id">
                                                        @foreach($restaurants as $restaurant)
                                                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status</label>
                                                    <select class="form-control" id="status" name="status">
                                                        <option value="1">Active</option>
                                                        <option value="0">Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Add Voucher</button>
                                    </form>

                                    <hr />
                                    <div id="travelPackagetable_filter" class="dataTables_filter">
                                        <label>
                                            Search:
                                            <input type="search" class="form-control form-control-sm" placeholder=""
                                                aria-controls="travelPackagetable">
                                        </label>
                                    </div>

                                    <table id="voucherTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Unique</th>
                                                <th>Validity From</th>
                                                <th>Validity To</th>
                                                <th>Masaya Points</th>
                                                <th>Quantity</th>
                                                <th>Max Amount</th>
                                                <th>Min Amount</th>
                                                <th>Restaurant</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vouchers as $voucher)
                                            <tr>
                                                <td>{{ $voucher->name }}</td>
                                                <td>{{ $voucher->unique }}</td>
                                                <td>{{ $voucher->validity_from }}</td>
                                                <td>{{ $voucher->validity_to }}</td>
                                                <td>{{ $voucher->masaya_points }}</td>
                                                <td>{{ $voucher->quantity }}</td>
                                                <td>{{ $voucher->max_amount }}</td>
                                                <td>{{ $voucher->min_amount }}</td>
                                                <td>{{ $voucher->restaurant->name }}</td>
                                                <td>{!! $voucher->status ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>' !!}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        @if($voucher->status)
                                                        <form action="{{ route('restaurant.vouchers.deactivate', $voucher->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" onclick="return confirm('Are you sure you want to deactivate this voucher?')" style="cursor: pointer;">
                                                                <i class="fas fa-ban text-warning " title="Deactivate"></i>
                                                            </button>
                                                        </form>
                                                        @else
                                                        <form action="{{ route('restaurant.vouchers.activate', $voucher->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" onclick="return confirm('Are you sure you want to activate this voucher?')" style="cursor: pointer;">
                                                                <i class="fas fa-check text-success " title="Activate"></i>
                                                            </button>
                                                        </form>
                                                        @endif
                                
                                                        <form action="{{ route('restaurant.vouchers.edit', $voucher->id) }}"
                                                            method="GET" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" style="cursor: pointer;">
                                                                <i class="fas fa-edit text-primary"
                                                                    title="Edit"></i>
                                                            </button>
                                                        </form>
                                                        
                                                        <form action="{{ route('restaurant.vouchers.destroy', $voucher->id) }}"
                                                            method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                onclick="return confirm('Are you sure you want to delete this voucher?')"
                                                                style="cursor: pointer;">
                                                                <i class="fas fa-trash text-danger "
                                                                    title="Delete"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{-- {{ $vouchers->links() }}
                                    <div class="dataTables_info" id="travelPackagetable_info" role="status" aria-live="polite">
                                        Showing {{ $vouchers->firstItem() }} to {{ $vouchers->lastItem() }} of {{ $vouchers->total() }} entries </div>
                                    <div class="dataTables_paginate paging_simple_numbers" id="travelPackagetable_paginate">
                                        {{ $vouchers->links() }}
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