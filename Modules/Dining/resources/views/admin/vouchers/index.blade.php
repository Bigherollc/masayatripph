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

                        {{-- Franchise List --}}
                        <div class="card-body tw-my-5">
                            <!-- Placeholder for success alert -->
                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <form action="{{ route('franchise.store') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Franchise Name</label>
                                                    <input type="text" class="form-control" id="name" name="name"
                                                        required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="alias">Alias</label>
                                                    <input type="text" class="form-control" id="alias" name="alias"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="validity_from">Validity From</label>
                                                    <input type="date" class="form-control" id="validity_from"
                                                        name="validity_from" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="validity_to">Validity To</label>
                                                    <input type="date" class="form-control" id="validity_to"
                                                        name="validity_to" required>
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

                                    {{-- <table id="franchiseTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Alias</th>
                                                <th>Validity From</th>
                                                <th>Validity To</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vouchers as $voucher)
                                            <tr>
                                                <td>{{ $voucher->name }}</td>
                                                <td>{{ $voucher->alias }}</td>
                                                <td>{{ $voucher->validity_from }}</td>
                                                <td>{{ $voucher->validity_to }}</td>
                                                <td>{!! $voucher->is_active ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>' !!}</td>
                                                <td>
                                                    @if($voucher->is_active)
                                                    <form action="{{ route('voucher.deactivate', $voucher->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to deactivate this franchise?')" style="cursor: pointer;">
                                                            <i class="fas fa-ban text-warning font-16" title="Deactivate"></i>
                                                        </button>
                                                    </form>
                                                    @else
                                                    <form action="{{ route('voucher.activate', $franchise->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to activate this franchise?')" style="cursor: pointer;">
                                                            <i class="fas fa-check text-success font-16" title="Activate"></i>
                                                        </button>
                                                    </form>
                                                    @endif

                                                    <form action="{{ route('voucher.edit', $voucher->id) }}"
                                                        method="GET" style="display:inline;">
                                                        @csrf
                                                        <button type="submit" style="cursor: pointer;">
                                                            <i class="fas fa-edit text-primary font-16"
                                                                title="Edit"></i>
                                                        </button>
                                                    </form>
                                                    
                                                    <form action="{{ route('voucher.destroy', $voucher->id) }}"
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
                                    </table>
                                    {{ $voucher->links() }}
                                    <div class="dataTables_info" id="travelPackagetable_info" role="status" aria-live="polite">
                                        Showing {{ $voucher->firstItem() }} to {{ $voucher->lastItem() }} of {{ $voucher->total() }} entries </div>
                                    <div class="dataTables_paginate paging_simple_numbers" id="travelPackagetable_paginate">
                                        {{ $voucher->links() }}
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
