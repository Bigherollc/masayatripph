@extends('layout')

@section('title', 'Upcoming Tour Voucher Sales')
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Travel Management</a></li>
                                    <li class="breadcrumb-item active">Upcoming Voucher Sales </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Upcoming Voucher Sales </h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Upcoming / Paid Travel Package Vouchers </h5>
                                <small>Below are the list of upcoming / paid travel package vouchers. </small>
                            </div>
                            <div class="card-body">
                                <!-- Placeholder for success alert -->


                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if (session('response') !== null)
                                    @if (session('response')['message'] != 'Error')
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i>
                                            {{ session('response')['message'] }}
                                        </div>
                                    @else
                                        <div class="alert alert-danger" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s)
                                                first:</span><br>
                                            <ul>
                                                @foreach (session('response')['errors'] as $error)
                                                    <li> {{ $error[0] }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                @endif
                                {{-- ENDS HERE --}}

                                <div class="table-responsive dash-social">
                                    <table id="travelPackagetable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Voucher No</th>
                                                <th>Voucher Name</th>
                                                <th>Guest Name</th>
                                                <th>Valid Until</th>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transactionUpdate == 1)
                                                <th width="10%">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>

                                        <tbody>
                                        @foreach ($vouchers ?? [] as $voucher)
                                            <tr>
                                                <td hidden>{{ $voucher['id'] ?? '' }}</td>
                                                <td>{{ $voucher['voucherNo'] ?? '' }}</td>
                                                <td>{{ optional($voucher['travel_package']['voucher'] ?? null)->voucherName ?? '' }}</td>
                                                <td>
                                                    {{ optional($voucher['transaction_deal']['transaction']['guest_information'][0] ?? null)->firstName ?? '' }}
                                                    {{ optional($voucher['transaction_deal']['transaction']['guest_information'][0] ?? null)->lastName ?? '' }}
                                                </td>
                                                <td>
                                                    @if (!empty($voucher['travel_package']['voucher']['validUntil'] ?? ''))
                                                        {{ date('F j, Y', strtotime($voucher['travel_package']['voucher']['validUntil'])) }}
                                                    @endif
                                                </td>

                                                @if (optional(Auth::user()->userType->userPermission ?? null)->isNotEmpty() &&
                                                    optional(Auth::user()->userType->userPermission[0] ?? null)->transactionUpdate == 1)
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#completeModal{{ $voucher['id'] ?? '' }}" type="button" class="mr-2">
                                                                <i class="fas fa-check text-primary font-16" title="Mark as Complete"></i>
                                                            </a>
                                                        </div>
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#cancelModal{{ $voucher['id'] ?? '' }}" type="button" class="mr-2">
                                                                <i class="fas fa-times text-danger font-16" title="Cancel"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>

                                            @include('modals.complete', [
                                                'id' => $voucher['id'] ?? '',
                                                'name' => $voucher['voucherNo'] ?? '',
                                                'type' => 'Voucher',
                                                'action' => '/travelPackageSales/markAsComplete/' . Crypt::encryptString($voucher['id'] ?? '')
                                            ])

                                            @include('modals.cancel', [
                                                'id' => $voucher['id'] ?? '',
                                                'name' => $voucher['voucherNo'] ?? '',
                                                'type' => 'Voucher',
                                                'action' => '/travelPackageSales/cancel/' . Crypt::encryptString($voucher['id'] ?? '')
                                            ])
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
            var table = $('#travelPackagetable').DataTable({
                dom: 'Bfrtip',
                buttons: ['csv', 'excel', 'pdf']
            });
        })
    </script>
    <script>
        function myFunction(id) {
        // Get the text field
        var copyText = document.getElementById("myInput"+id);

        // Select the text field
        copyText.select();
        copyText.setSelectionRange(0, 99999); // For mobile devices

        // Copy the text inside the text field
        navigator.clipboard.writeText(copyText.value);

        // Alert the copied text
        alert("Link Copied!");
        }
    </script>
@endsection
