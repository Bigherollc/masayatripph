@extends('layout')

@section('title', 'Travel Package')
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
                                    <li class="breadcrumb-item active">Travel Package </li>
                                </ol>
                            </div>
                            <h4 class="page-title">Travel Package </h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of {{ ucfirst($category) }} {{ ucfirst($subCategory) }} - {{ strtoupper($touristType) }}  Travel Packages </h5>
                                <small>Below are the list of  {{ ucfirst($category) }} {{ ucfirst($subCategory) }} - {{ strtoupper($touristType) }} travel packages </small>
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

                                <div class="float-right">
                                    @if ($category != null && Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->travelCreate == 1)
                                    <a href="/travelPackage/{{$category}}/{{$subCategory}}/{{$touristType}}/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Travel Package </a>
                                    @endif
                                </div>

                                <div class="table-responsive dash-social">
                                    <table id="travelPackagetable" class="table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                @if ($category == null)
                                                <th>Category</th>
                                                @endif
                                                <th>Travel Name</th>
                                                <th>Merchant</th>
                                                <th>Quantity</th>
                                                <th>No. of Pax</th>
                                                <th>Valid From</th>
                                                <th>Valid Until</th>
                                                <th>City</th>
                                                <th>Country</th>
                                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->travelUpdate == 1)
                                                <th width="10%">Actions</th>
                                                @endif
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($travelPackages as $travelPackage)
                                                <tr>
                                                    <td>{{ $travelPackage['id'] }}</td>
                                                    @if ($category == null)
                                                    <td>{{ ucfirst($travelPackage['tourCategory']) }} {{ ucfirst($travelPackage['tourSubCategory']) }} - {{ strtoupper($travelPackage['touristCategory']) }}</td>
                                                    @endif
                                                    <td>{{ $travelPackage['voucher']['voucherName'] }}</td>
                                                    <td>{{ $travelPackage['merchant']['merchantName'] }}</td>
                                                    <td>{{ $travelPackage['voucher']['quantity'] }}</td>
                                                    <td>{{ $travelPackage['voucher']['noOfPax'] }}</td>
                                                    <td>{{ date('M d, Y', strtotime($travelPackage['voucher']['validFrom'])) }}</td>
                                                    <td>{{ date('M d, Y', strtotime($travelPackage['voucher']['validUntil'])) }}</td>
                                                    <td>{{ $travelPackage['voucher']['city'] }}</td>
                                                    <td>{{ $travelPackage['voucher']['country'] }}</td>
                                                    @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->travelUpdate == 1)
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/travelPackage/{{$travelPackage['tourCategory']}}/{{$travelPackage['tourSubCategory']}}/{{$travelPackage['touristCategory']}}/edit/{{Crypt::encryptString($travelPackage['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                        </div>
                                                        @if($category == 'customized')
                                                            <div class="btn-group" role="group">
                                                                <a href="#" data-toggle="modal" data-target="#showLink{{$travelPackage['id']}}" type="button" class="mr-2"><i class="fas fa-eye text-default font-16" title="Show Link"></i></a>
                                                            </div>
                                                            @include('modals.showLink', [
                                                                'id' => $travelPackage['id'],
                                                                'name' => $travelPackage['voucher']['voucherName'],
                                                                'type' => 'Travel Package',
                                                            ])
                                                        @endif
                                                        @if ($travelPackage['voucher']['status'] === 1)
                                                            <div class="btn-group" role="group">
                                                                <a href="" data-toggle="modal" data-target="#deactivateModal{{ $travelPackage['voucher']['id'] }}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16"
                                                                        title="Deactivate"></i></a>
                                                            </div>
                                                        @else
                                                            <div class="btn-group" role="group">
                                                                <a href="" data-toggle="modal" data-target="#activateModal{{ $travelPackage['voucher']['id'] }}" type="button" class="mr-2"><i
                                                                        class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                            </div>
                                                        @endif
                                                    </td>
                                                    @endif
                                                </tr>
                                                @include('modals.activate', [
                                                    'id' => $travelPackage['voucher']['id'],
                                                    'name' => $travelPackage['voucher']['voucherName'],
                                                    'type' => 'Travel Package Voucher',
                                                    'action' => '/voucher/activateDeactivateVoucher/' . Crypt::encryptString($travelPackage['voucher']['id']),
                                                ])

                                                @include('modals.deactivate', [
                                                    'id' => $travelPackage['voucher']['id'],
                                                    'name' => $travelPackage['voucher']['voucherName'],
                                                    'type' => 'Travel Package Voucher',
                                                    'action' => '/voucher/activateDeactivateVoucher/' . Crypt::encryptString($travelPackage['voucher']['id']),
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
