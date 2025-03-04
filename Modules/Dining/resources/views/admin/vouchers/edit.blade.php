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
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Voucher Management</a></li>
                                <li class="breadcrumb-item active">Voucher</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Voucher</h4>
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

                        {{-- Voucher Form --}}
                        <div class="card-body tw-my-5">
                            <!-- Placeholder for success alert -->
                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <form action="{{ route('restaurant.vouchers.update', $voucher->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Voucher Name</label>
                                                    <input type="text" class="form-control" id="name" name="name"
                                                        value="{{ $voucher->name }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="unique">Unique</label>
                                                    <input type="text" class="form-control" id="unique" name="unique"
                                                        value="{{ $voucher->unique }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="validity_from">Validity From</label>
                                                    <input type="date" class="form-control" id="validity_from"
                                                        name="validity_from"
                                                        value="{{ date('Y-m-d', strtotime($voucher->validity_from)) }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="validity_to">Validity To</label>
                                                    <input type="date" class="form-control" id="validity_to"
                                                        name="validity_to"
                                                        value="{{ date('Y-m-d', strtotime($voucher->validity_to)) }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="masaya_points">Masaya Points</label>
                                                    <input type="number" class="form-control" id="masaya_points"
                                                        name="masaya_points" value="{{ $voucher->masaya_points }}"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="quantity">Quantity</label>
                                                    <input type="number" class="form-control" id="quantity"
                                                        name="quantity" value="{{ $voucher->quantity }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="max_amount">Max Amount</label>
                                                    <input type="number" step="0.01" class="form-control" id="max_amount"
                                                        name="max_amount" value="{{ $voucher->max_amount }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="min_amount">Min Amount</label>
                                                    <input type="number" step="0.01" class="form-control" id="min_amount"
                                                        name="min_amount" value="{{ $voucher->min_amount }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="restaurant_id">Restaurant</label>
                                                    <select class="form-control" id="restaurant_id" name="restaurant_id">
                                                        @foreach($restaurants as $restaurant)
                                                            <option value="{{ $restaurant->id }}" {{ $voucher->restaurant_id == $restaurant->id ? 'selected' : '' }}>
                                                                {{ $restaurant->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status</label>
                                                    <select class="form-control" id="status" name="status">
                                                        <option value="1" {{ $voucher->status == 1 ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ $voucher->status == 0 ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Update Voucher</button>
                                    </form>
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