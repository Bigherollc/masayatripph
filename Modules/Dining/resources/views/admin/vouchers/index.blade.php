@extends(Auth::guard('partner') ? 'dining::layouts.partner-layout' : 'layout')

@section('title', 'Dining')
@section('customPageCSS')

@php
    use Illuminate\Support\Facades\Route;
@endphp

<link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
<link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
<link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
{{-- CDN Styles --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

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

    #voucherTable_paginate nav > div:nth-child(2) {
        display: none;
    }
</style>

@endsection

@section('content')
@php
    // Define route helpers based on guard
    $isAdmin = Auth::guard('admin')->check();
    $isPartner = Auth::guard('partner')->check();
    
    // Helper function to safely get voucher routes with parameters
    $getVoucherIndexUrl = function($params = []) use ($isAdmin, $isPartner) {
        try {
            if ($isAdmin && Route::has('admin.dining.vouchers.index')) {
                return route('admin.dining.vouchers.index', $params);
            } elseif ($isPartner && Route::has('partner.vouchers.index')) {
                return route('partner.vouchers.index', $params);
            }
        } catch (Exception $e) {
            // Log error if needed
        }
        return '#';
    };
    
    // Store actual route URLs for simple cases with safety checks
    $voucherIndexRoute = '#';
    $voucherStoreRoute = '#';
    $voucherBulkActionRoute = '#';
    
    try {
        if ($isAdmin) {
            $voucherIndexRoute = Route::has('admin.dining.vouchers.index') ? route('admin.dining.vouchers.index') : '#';
            $voucherStoreRoute = Route::has('admin.dining.vouchers.store') ? route('admin.dining.vouchers.store') : '#';
            $voucherBulkActionRoute = Route::has('admin.dining.vouchers.bulk-action') ? route('admin.dining.vouchers.bulk-action') : '#';
        } elseif ($isPartner) {
            $voucherIndexRoute = Route::has('partner.vouchers.index') ? route('partner.vouchers.index') : '#';
            $voucherStoreRoute = Route::has('partner.vouchers.store') ? route('partner.vouchers.store') : '#';
            $voucherBulkActionRoute = Route::has('partner.vouchers.bulk-action') ? route('partner.vouchers.bulk-action') : '#';
        }
    } catch (Exception $e) {
        // Fallback to # if routes fail
    }
    
    // Helper function to get voucher action routes safely
    $getVoucherRoute = function($action, $id = null) use ($isAdmin, $isPartner) {
        try {
            if ($isAdmin) {
                $routeName = "admin.dining.vouchers.{$action}";
                if (Route::has($routeName)) {
                    return $id ? route($routeName, $id) : route($routeName);
                }
            } elseif ($isPartner) {
                $routeName = "partner.vouchers.{$action}";
                if (Route::has($routeName)) {
                    return $id ? route($routeName, $id) : route($routeName);
                }
            }
        } catch (Exception $e) {
            // Log error if needed
        }
        return '#';
    };
@endphp

<div class="page-wrapper">
    <!-- Page Content-->
    <div class="page-content-tab">
        <div class="{{ Auth::guard('partner') ? 'container' : 'container-fluid' }}">
            <!-- Page-Title -->
            @if(!Auth::guard('partner'))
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
            @endif

            <!-- Page Content -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>General Information</h5>
                            <small>Items with (<span style="color:red">*</span>) are required.</small>
                            <div class="float-right">
                                <a href="{{ 
                                    $isAdmin && Route::has('admin.dining.vouchers.export') 
                                        ? route('admin.dining.vouchers.export') 
                                        : ($isPartner && Route::has('partner.vouchers.export') 
                                            ? route('partner.vouchers.export') 
                                            : '#')
                                }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-download"></i> Export Redeemed Vouchers
                                </a>
                            </div>
                        </div>

                        {{-- Voucher List --}}
                        <div class="card-body tw-my-5">
                            <!-- Placeholder for success alert -->
                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <form action="{{ $voucherStoreRoute }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="restaurant_id">Restaurant</label>
                                                    <select class="form-control" id="restaurant_id" name="restaurant_id">
                                                        @if($restaurants && count($restaurants) > 0)
                                                            @foreach($restaurants as $restaurant)
                                                                @if($restaurant)
                                                                    <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Voucher Name</label>
                                                    <input type="text" class="form-control" id="name" name="name" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="unique">Voucher Code</label>
                                                    <input type="text" class="form-control" id="unique" name="unique" value="{{$generated_voucher}}" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="validity_from">Validity From</label>
                                                    <input type="date" class="form-control" id="validity_from" name="validity_from" required>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="validity_to">Validity To</label>
                                                    <input type="date" class="form-control" id="validity_to" name="validity_to" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status</label>
                                                    <select class="form-control" id="status" name="status">
                                                        <option value="1">Active</option>
                                                        <option value="0">Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="discount_type">Discount Type</label>
                                                    <select class="form-control" id="discount_type" name="discount_type" required>
                                                        <option value="percentage">Percentage</option>
                                                        <option value="fixed">Fixed</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="discount_value">Discount Value</label>
                                                    <input type="number" step="0.01" class="form-control" id="discount_value" name="discount_value">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="selling_price">Selling Price</label>
                                                    <input type="number" step="0.01" class="form-control" id="selling_price" name="selling_price">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="masaya_points">Masaya Points</label>
                                                    <input type="number" class="form-control" id="masaya_points" name="masaya_points" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="usage_limit_coupon">Usage Limit (Coupon)</label>
                                                    <input type="number" class="form-control" id="usage_limit_coupon" name="usage_limit_coupon">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="usage_limit_person">Usage Limit (Person)</label>
                                                    <input type="number" class="form-control" id="usage_limit_person" name="usage_limit_person">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary mb-4">Add Voucher</button>
                                    </form>

                                    <hr />
                                    
                                    <div class="row my-4">
                                        <div class="col-md-3">
                                            <form action="{{ $voucherBulkActionRoute }}" method="POST" id="bulkActionForm">
                                                @csrf
                                                <div class="input-group">
                                                    <select name="bulk_action" id="bulk_action" class="form-control">
                                                        <option value="" disabled selected>Bulk Actions</option>
                                                        <option value="activate">Activate</option>
                                                        <option value="deactivate">Deactivate</option>
                                                    </select>
                                                    <button type="submit" class="btn btn-primary ml-2" id="bulk-apply">Apply</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="col-md-4">
                                            <form action="{{ $voucherIndexRoute }}" method="GET" id="searchForm">
                                                <div class="input-group">
                                                    <select name="searchColumn" id="searchColumn" class="form-control" style="max-width: 200px;">
                                                        <option value="name" {{ request('searchColumn') == 'name' ? 'selected' : '' }}>Voucher Name</option>
                                                        <option value="unique" {{ request('searchColumn') == 'unique' ? 'selected' : '' }}>Unique Identifier</option>
                                                        <option value="restaurant" {{ request('searchColumn') == 'restaurant' ? 'selected' : '' }}>Restaurant Name</option>
                                                        <option value="selling_price" {{ request('searchColumn') == 'selling_price' ? 'selected' : '' }}>Selling Price</option>
                                                    </select>
                                                    <input type="text" name="search" id="search" class="form-control" placeholder="Search..." value="{{ request('search') }}">
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-primary">Search</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        {{-- <div class="col-md-3">
                                            <label for="selling_price">Import CSV</label>
                                            <form action="{{ route('admin.dining.vouchers.import') }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                <div class="input-group">
                                                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                                                    <button type="submit" class="btn btn-primary">Submit</button>
                                                </div>
                                            </form>
                                        </div> --}}
                                    </div>

                                    <table id="voucherTable" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)">
                                                </th>
                                                <th>
                                                    <a href="{{ $getVoucherIndexUrl(['sort' => 'name', 'direction' => $sortField === 'name' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}">
                                                        Name
                                                        <i class="fas fa-sort-{{ $sortField === 'name' && $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                                    </a>
                                                </th>
                                                <th>Unique Identifier</th>
                                                <th>
                                                    <a href="{{ $getVoucherIndexUrl(['sort' => 'validity_from', 'direction' => $sortField === 'validity_from' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}">
                                                        Validity
                                                        <i class="fas fa-sort-{{ $sortField === 'validity_from' && $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                                    </a>
                                                </th>
                                                <th>Masaya Points</th>
                                                <th>
                                                    <a href="{{ $getVoucherIndexUrl(['sort' => 'restaurant', 'direction' => $sortField === 'restaurant' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}">
                                                        Restaurant
                                                        <i class="fas fa-sort-{{ $sortField === 'restaurant' && $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                                    </a>
                                                </th>
                                                <th>Discount Type & Value</th>
                                                <th>Redeemed</th>
                                                <th>Usage Limit (Coupon)</th>
                                                <th>Usage Limit (Person)</th>
                                                <th>Selling Price</th>
                                                <th>
                                                    <a href="{{ $getVoucherIndexUrl(['sort' => 'status', 'direction' => $sortField === 'status' && $sortDirection === 'asc' ? 'desc' : 'asc']) }}" style="white-space: nowrap;">
                                                        Status
                                                        <i class="fas fa-sort-{{ $sortField === 'status' && $sortDirection === 'asc' ? 'up' : 'down' }}"></i>
                                                    </a>
                                                </th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($vouchers as $voucher)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="voucher_ids[]" value="{{ $voucher->id }}" class="voucher-checkbox">
                                                </td>
                                                <td>{{ $voucher->name }}</td>
                                                <td>{{ $voucher->unique }}</td>
                                                <td><b>{{ \Carbon\Carbon::parse($voucher->validity_from)->format('d M Y') }} </b> to <b> {{ \Carbon\Carbon::parse($voucher->validity_to)->format('d M Y') }} </b></td>
                                                <td>{{ $voucher->masaya_points }}</td>
                                                <td>{{ $voucher->restaurant->name }}</td>
                                                <td>{{ ucfirst($voucher->discount_type) }} ~ {{ $voucher->discount_value }}</td>
                                                <td>{{ $voucher->userVouchers->sum('usage_count') }}</td>
                                                <td>{{ $voucher->usage_limit_coupon }}</td>
                                                <td>{{ $voucher->usage_limit_person }}</td>
                                                <td>{{ $voucher->selling_price }}</td>
                                                <td>{!! $voucher->status ? '<span style="color:green;">Active</span>' : '<span style="color:red;">Inactive</span>' !!}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        @if($voucher->status)
                                                        <form action="{{ $getVoucherRoute('deactivate', $voucher->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" onclick="return confirm('Are you sure you want to deactivate this voucher?')" style="cursor: pointer;">
                                                                <i class="fas fa-ban text-warning " title="Deactivate"></i>
                                                            </button>
                                                        </form>
                                                        @else
                                                        <form action="{{ $getVoucherRoute('activate', $voucher->id) }}" method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" onclick="return confirm('Are you sure you want to activate this voucher?')" style="cursor: pointer;">
                                                                <i class="fas fa-check text-success " title="Activate"></i>
                                                            </button>
                                                        </form>
                                                        @endif

                                                        <form action="{{ $getVoucherRoute('edit', $voucher->id) }}" method="GET" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" style="cursor: pointer;" class="ml-2">
                                                                <i class="fas fa-edit text-primary"
                                                                    title="Edit"></i>
                                                            </button>
                                                        </form>

                                                        <form action="{{ $getVoucherRoute('destroy', $voucher->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="ml-2"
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
                                    <div class="dataTables_info mb-3 ml-3" id="voucherTable_info" role="status" aria-live="polite">
                                        @if($vouchers && is_object($vouchers) && method_exists($vouchers, 'firstItem'))
                                            Showing {{ $vouchers->firstItem() }} to {{ $vouchers->lastItem() }} of {{ $vouchers->total() }} entries
                                        @else
                                            No entries found
                                        @endif
                                    </div>
                                    <div class="d-flex justify-content-end align-items-center mb-2">
                                        <div class="mr-3">
                                            <form id="perPageForm" action="{{ $voucherIndexRoute }}" method="GET">
                                                <label for="perPage">Items per page:</label>
                                                <select id="perPage" name="perPage" class="form-control" style="width: auto; display: inline-block;" onchange="document.getElementById('perPageForm').submit();">
                                                    <option value="10" {{ old('perPage', $perPage) == 10 ? 'selected' : '' }}>10</option>
                                                    <option value="25" {{ old('perPage', $perPage) == 25 ? 'selected' : '' }}>25</option>
                                                    <option value="50" {{ old('perPage', $perPage) == 50 ? 'selected' : '' }}>50</option>
                                                    <option value="100" {{ old('perPage', $perPage) == 100 ? 'selected' : '' }}>100</option>
                                                </select>
                                            </form>
                                        </div>
                                        <div class="dataTables_paginate paging_simple_numbers" id="voucherTable_paginate">
                                            @if($vouchers && is_object($vouchers) && method_exists($vouchers, 'appends'))
                                                {{ $vouchers->appends(['perPage' => $perPage])->links() }}
                                            @endif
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
</div>
@endsection

@push('js')
{{-- CDN Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>
@endpush

@push('js')
<script type="text/javascript">
    let masayaPointsValue = JSON.parse('{!! json_encode($masaya_points) !!}');

    $('#restaurant_id').select2({
        placeholder: "Select a Restaurant",
        allowClear: false
    });

    document.addEventListener('DOMContentLoaded', function () {
        const bulkActionForm = document.getElementById('bulkActionForm');
        const bulkActionButton = document.getElementById('bulk-apply');
        const bulkActionDropdown = document.getElementById('bulk_action');
        const checkboxes = document.querySelectorAll('.voucher-checkbox');
        const selectAllCheckbox = document.getElementById('selectAll');
        const hiddenInput = document.createElement('input');

        // Create a hidden input field for voucher IDs
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'voucher_ids';
        bulkActionForm.appendChild(hiddenInput);

        // Function to update the hidden input field with selected voucher IDs
        function updateHiddenInput() {
            const selectedIds = Array.from(checkboxes)
                .filter(checkbox => checkbox.checked)
                .map(checkbox => checkbox.value);
            hiddenInput.value = selectedIds.join(','); // Join IDs into a comma-separated string
            toggleBulkActionButton();
        }

        // Function to toggle the bulk action button
        function toggleBulkActionButton() {
            const anyChecked = Array.from(checkboxes).some(checkbox => checkbox.checked);
            const validActionSelected = bulkActionDropdown.value !== '';
            bulkActionButton.disabled = !(anyChecked && validActionSelected);
        }

        // Add event listeners to all checkboxes
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateHiddenInput);
        });

        // Add event listener to the "Select All" checkbox
        selectAllCheckbox.addEventListener('change', function () {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAllCheckbox.checked;
            });
            updateHiddenInput();
        });

        // Add event listener to the bulk action dropdown
        bulkActionDropdown.addEventListener('change', toggleBulkActionButton);

        // Initial check to set the button state and hidden input value
        updateHiddenInput();
    });

    document.getElementById('selling_price').addEventListener('input', function() {
        sellingPrice = this.value;
        let masayaPoints = Math.round(sellingPrice / masayaPointsValue);
        document.getElementById('masaya_points').value = masayaPoints;
    });

    function updateVoucherStatus(url, method, confirmationMessage = null) {
        if (confirmationMessage && !confirm(confirmationMessage)) {
            return; // Exit if the user cancels the confirmation dialog
        }

        // Create a form dynamically
        const form = document.createElement('form');
        form.action = url;
        form.method = 'POST';

        // Add CSRF token for Laravel
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add method override for PATCH/DELETE
        if (method !== 'POST') {
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = method;
            form.appendChild(methodInput);
        }

        // Append the form to the body and submit it
        document.body.appendChild(form);
        form.submit();
    }

    function redirectTo(url) {
        window.location.href = url;
    }

    function toggleSelectAll(source) {
        const checkboxes = document.querySelectorAll('.voucher-checkbox');
        checkboxes.forEach(checkbox => {
            checkbox.checked = source.checked;
        });
    }

</script>
@endpush
