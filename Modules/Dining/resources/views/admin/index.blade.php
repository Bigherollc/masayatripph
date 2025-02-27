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

                                <li class="breadcrumb-item active">Dining </li>
                            </ol>
                        </div>
                        <h4 class="page-title">Dining </h4>
                    </div>
                </div>
            </div>
            <!-- Page Content -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>List of Restaurant </h5>
                            <small>Below are the list of registered restaurants </small>
                        </div>
                        <div class="card-body">
                            <!-- Placeholder for success alert -->





                            <div class="float-right">
                            </div>

                            <div class="table-responsive dash-social">
                                <div class="modal fade" id="activateModal1" tabindex="-1"
                                    aria-labelledby="loginModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h4 class="modal-title">
                                                    Activate Travel Package Voucher
                                                </h4>

                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">×</span>
                                                </button>
                                            </div>

                                            <form autocomplete="off"
                                                action="/voucher/activateDeactivateVoucher/eyJpdiI6ImRKcWpTRVNxRFdBY1Y0aVhZWm95eFE9PSIsInZhbHVlIjoiWS90WmlGZFBEc3FkSHRROW9lcFdUZz09IiwibWFjIjoiNzYyYWExYzY5NDIwY2UzOWZkNDZkZjY3ZTI2Y2NmZTIxMDNhYzc2ODA3OGViZmVlNDVjZjkyYTI3ZDdjOTQ0ZSIsInRhZyI6IiJ9">
                                            </form>
                                            <div class="modal-body">
                                                <p>Are you sure you want to activate Masaya Travel Voucher ?</p>

                                                <div class="row justify-content-between">
                                                    <div class="col-md-4">
                                                        <a href="#" data-dismiss="modal" class="btn btn-sm btn-primary"
                                                            style="width:100px;">Cancel</a>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <button type="submit" class="btn btn-sm btn-success float-right"
                                                            style="width:100px;">Yes</button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                
                                <div id="travelPackagetable_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer">
                                    <div class="dt-buttons">
                                        <button class="dt-button buttons-csv buttons-html5" tabindex="0"
                                            aria-controls="travelPackagetable" type="button">
                                            <span>CSV</span>
                                        </button>
                                        <button class="dt-button buttons-excel buttons-html5" tabindex="0"
                                            aria-controls="travelPackagetable" type="button">
                                            <span>Excel</span>
                                        </button>
                                    </div>
                                    <div id="travelPackagetable_filter" class="dataTables_filter">
                                        <label>Search:<input type="search" class="form-control form-control-sm"
                                                placeholder="" aria-controls="travelPackagetable"></label>
                                    </div>

                                    <div class="dataTables_info" id="travelPackagetable_info" role="status"
                                        aria-live="polite">Showing 1 to 9 of 9 entries</div>
                                    <div class="dataTables_paginate paging_simple_numbers"
                                        id="travelPackagetable_paginate">
                                        <ul class="pagination">
                                            <li class="paginate_button page-item previous disabled"
                                                id="travelPackagetable_previous"><a href="#"
                                                    aria-controls="travelPackagetable" data-dt-idx="0" tabindex="0"
                                                    class="page-link">Previous</a></li>
                                            <li class="paginate_button page-item active"><a href="#"
                                                    aria-controls="travelPackagetable" data-dt-idx="1" tabindex="0"
                                                    class="page-link">1</a></li>
                                            <li class="paginate_button page-item next disabled"
                                                id="travelPackagetable_next"><a href="#"
                                                    aria-controls="travelPackagetable" data-dt-idx="2" tabindex="0"
                                                    class="page-link">Next</a></li>
                                        </ul>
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