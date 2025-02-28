@extends('layout')

@section('title', 'Vouchers')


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
                                <li class="breadcrumb-item active">Voucher </li>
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
                                                <th>Expires At</th>
                                                <th>Type</th>
                                                <th>Value</th>
                                                <th>Min Amount</th>
                                                <th>Max Amount</th>
                                                <th>Usage Limit</th>
                                                
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vouchers as $voucher)
                                            <tr>
                                                <td>{{ $voucher->name }}</td>
                                                <td>{{ $voucher->expire_at }}</td>
                                                <td>{{ $voucher->type }}</td>
                                                <td>{{ $voucher->value }}</td>.
                                                <td>{{ $voucher->min_amount }}</td>
                                                <td>{{ $voucher->max_amount }}</td>
                                                <td>{{ $voucher->usage_limit }}</td>
                                                
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                     
                                    {{ $vouchers->links() }}
                                    <div class="dataTables_info" id="travelPackagetable_info" role="status" aria-live="polite">
                                        Showing {{ $vouchers->firstItem() }} to {{ $vouchers->lastItem() }} of {{ $vouchers->total() }} entries </div>
                                    <div class="dataTables_paginate paging_simple_numbers" id="travelPackagetable_paginate">
                                        {{ $vouchers->links() }}
                                    </div>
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