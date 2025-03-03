@extends('layout')

@section('title', 'Dining Vouchers')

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

                        {{-- Coupon List --}}
                        <div class="card-body tw-my-5">
                            <!-- Placeholder for success alert -->
                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <hr />
                                    {{-- <div id="travelPackagetable_filter" class="dataTables_filter">
                                        <label>
                                            Search:
                                            <input type="search" class="form-control form-control-sm" placeholder=""
                                                aria-controls="travelPackagetable">
                                        </label>
                                    </div> --}}

                                    <table id="couponTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Discount %</th>
                                                <th>Type</th>
                                                <th>Coupon Value</th>
                                                <th>Status</th>
                                                <th>Description</th>
                                                <th>Created By</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($coupons as $coupon)
                                            <tr>
                                                <td>{{ $coupon->name }}</td>
                                                <td>{{ $coupon->value }}</td>
                                                <td>{{ $coupon->type }}</td>
                                                <td>{{ $coupon->coupon_code }}</td>
                                                <td>
                                                    <span class="text-uppercase badge {{ $coupon->status == 'active' ? 'badge-primary' : 'badge-danger' }}">{{ $coupon->status }}</span>
                                                </td>
                                                <td>{{ $coupon->description }}</td>
                                                <td>
                                                    @php
                                                        $user = \App\Models\User::find($coupon->created_by);
                                                    @endphp
                                                    {{ $user->firstName . ' ' . $user->lastName }}
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    {{ $coupons->links() }}
                                    <div class="dataTables_info" id="travelPackagetable_info" role="status"
                                        aria-live="polite">
                                        Showing {{ $coupons->firstItem() }} to {{ $coupons->lastItem() }} of {{
                                        $coupons->total() }} entries </div>
                                    <div class="dataTables_paginate paging_simple_numbers"
                                        id="travelPackagetable_paginate">
                                        {{ $coupons->links() }}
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