@extends('layout')

@section('title', 'Hotels')

@section('customPageCSS')

    <!-- DataTables -->
    <link href={{ asset('plugins/datatables/select.dataTables.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/buttons.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />
    <link href={{ asset('plugins/datatables/dataTables.bootstrap4.min.css') }} rel="stylesheet" type="text/css" />

    {{-- Selectize Email Tags Plugin --}}
    <link href={{ asset('plugins/selectize/css/selectize.default.css') }} rel="stylesheet" type="text/css" />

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
    {{-- @include('hotel.create') --}}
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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Restaurant Management</a></li>
                                    <li class="breadcrumb-item active">List of Restaurants</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Restaurant</h4>
                        </div>
                    </div>
                </div>


                {{-- RESPONSE MESSAGE STARTS HERE --}}
                @if (session('response') !== null)
                    @if (session('response')['message'] != 'Error')
                        <div class="alert alert-success mb-5" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i>
                            {{ session('response')['message'] }}
                        </div>
                    @else
                        <div class="alert alert-danger" role="alert">
                            <i data-feather="info" class="align-self-center menu-icon "></i> <span
                                class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                            <ul>
                                @foreach (session('response')['errors'] as $error)
                                    <li> {{ $error[0] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endif


                <div class="alert alert-success mb-5" role="alert" id="success" hidden>
                    <i data-feather="info" class="align-self-center menu-icon "></i>
                </div>

                <div class="alert alert-danger" role="alert" hidden id="error">
                    <i data-feather="info" class="align-self-center menu-icon "></i> <span
                        class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                    <ul id="errorMessages">
                    </ul>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Active Restaurants</h5>
                                <small>Below are the list of active restaurants.</small>
                            </div>
                            <div class="card-body">

                                @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelCreate == 1)
                                <div class="float-right">
                                    <a href="/dining/restaurant/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Restaurant</a>
                                </div>
                                @endif
                                
                                <div class="table-responsive dash-social">
                                    <table id="hotelTable" class="table" style="width: 100%">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>City</th>
                                                <th>Country</th>
                                                <th>Email</th>
                                                <th>Franchise</th>
                                                <th width="15%">Actions</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            {{-- @foreach ($hotels as $hotel)
                                                @if ($hotel['status'] == 1 && $hotel['contractExpiration'] > date('Y-m-d'))
                                                <tr>
                                                    <td>{{ $hotel['id'] }}</td>
                                                    <td>@if (!empty($hotel['property_type'])) {{ $hotel['property_type']['propertyType'] }} @endif</td>
                                                    <td>{{ $hotel['hotelName'] }}</td>
                                                    <td>{{ $hotel['contactNumber'] }}</td>
                                                    <td>{{ $hotel['city'] }}</td>
                                                    <td>
                                                        @if ($hotel['isFeatured'] == 1)
                                                            <span style="color: green"> Featured</span>
                                                        @else
                                                            <span style="color: red">Not Featured</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/hotel/ratePlan/{{ Crypt::encryptString($hotel['id']) }}"
                                                                type="button" class="mr-2"><i class="fa fa-home text-info font-16"></i></a>
                                                        </div>

                                                        @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->hotelUpdate == 1)
                                                            <div class="btn-group" role="group">
                                                                <a href="/hotel/view/{{ Crypt::encryptString($hotel['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit"></i></a>
                                                            </div>
                                                            @if ($hotel['status'] == '1')
                                                                <div class="btn-group" role="group">
                                                                    <a href="#" data-toggle="modal" data-target="#deactivateModal{{ $hotel['id'] }}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate"></i></a>
                                                                </div>
                                                            @else
                                                                <div class="btn-group" role="group">
                                                                    <a href="#" data-toggle="modal" data-target="#activateModal{{ $hotel['id'] }}" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate"></i></a>
                                                                </div>
                                                            @endif
                                                            @if ($hotel['isFeatured'] == '1')
                                                                <div class="btn-group" role="group">
                                                                    <a href="#" data-toggle="modal" data-target="#removeFeature{{ $hotel['id'] }}" type="button" class="mr-2"><i class="fas fa-times text-danger font-16" title="Remove from Featured"></i></a>
                                                                </div>
                                                            @else
                                                                <div class="btn-group" role="group">
                                                                    <a href="#" data-toggle="modal" data-target="#addFeature{{ $hotel['id'] }}" type="button" class="mr-2"><i class="fas fa-thumbtack text-default font-16" title="Feature"></i></a>
                                                                </div>
                                                            @endif
                                                        @endif 
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{ $hotel['id'] }}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                
                                                @include('modals.activate', [
                                                    'id' => $hotel['id'],
                                                    'name' => $hotel['hotelName'],
                                                    'type' => 'Hotel',
                                                    'action' =>
                                                    '/hotel/activate/' . Crypt::encryptString($hotel['id']),
                                                ])

                                                @include('modals.deactivate', [
                                                    'id' => $hotel['id'],
                                                    'name' => $hotel['hotelName'],
                                                    'type' => 'Hotels',
                                                    'action' =>
                                                    '/hotel/deactivate/' . Crypt::encryptString($hotel['id']),
                                                ])

                                                @include('modals.remove', [
                                                    'id' => $hotel['id'],
                                                    'name' => $hotel['hotelName'],
                                                    'type' => 'Hotel',
                                                    'action' =>
                                                    '/hotel/removeFeature/' . Crypt::encryptString($hotel['id']),
                                                ])

                                                @include('modals.add', [
                                                    'id' => $hotel['id'],
                                                    'name' => $hotel['hotelName'],
                                                    'type' => 'Hotels',
                                                    'action' =>
                                                    '/hotel/addFeature/' . Crypt::encryptString($hotel['id']),
                                                ])

                                                @include('modals.deactivateMany', [
                                                    'type' => 'Hotels',
                                                ])

                                                @include('modals.featureHotels', [
                                                    'type' => 'Hotels',
                                                ])

                                                @include('modals.delete', [
                                                    'id' => $hotel['id'],
                                                    'name' => $hotel['hotelName'],
                                                    'type' => 'Hotel',
                                                    'action' =>
                                                    '/hotel/delete/' . Crypt::encryptString($hotel['id']),
                                                ])
                                                @endif
                                            @endforeach --}}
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

    {{-- Selectize Email Tags Plugin --}}
    <script src={{ asset('plugins/selectize/js/standalone/selectize.min.js') }}></script>

    {{-- Datatable Script --}}
    {{-- <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                }
            });
            $('#expiredHotelTable').DataTable(
                {
                    dom: 'Bfrtip',
                    buttons: ['csv', 'excel', 'pdf']
                }
            );
            var table = $('#hotelTable').DataTable({
                dom: 'Bfrtip',

                buttons: ['csv', 'excel', 'pdf',
                    {
                        text: '<i class="fas fa-toggle-off"></i>&nbsp;&nbsp; Deactivate',
                        action: function() {
                            $('.hotelClass').remove()
                            var data = table.rows({
                                selected: true
                            }).data();
                            var newarray = [];

                            for (var i = 0; i < data.length; i++) {
                                newarray.push(data[i][0]);
                                $('#dataList').append(`<li class="hotelClass">` + data[i][2] +
                                    `</li>`)
                            }

                            var sData = newarray.join();
                            $('#data').val(sData)
                            $('#deactivateModal').modal('show')
                        }
                    },
                    {
                        // Select All button
                        text: '<i class="far fa-check-square"></i>&nbsp;&nbsp; Select All',
                        action: function() {
                            table.rows({
                                search: 'applied'
                            }).select();
                        }
                    },
                    {
                        // Deselect All button
                        text: '<i class="far fa-minus-square"></i>&nbsp;&nbsp; Deselect All',
                        action: function() {
                            table.rows().deselect();
                        }
                    },
                    {
                        text: '<i class="fas fa-thumbtack"></i>&nbsp;&nbsp; Feature',
                        action: function() {
                            $('.hotelClass').remove()
                            var data = table.rows({
                                selected: true
                            }).data();
                            var newarray = [];

                            for (var i = 0; i < data.length; i++) {
                                newarray.push(data[i][0]);
                                $('#dataListFeatures').append(`<li class="hotelClass">` + data[i][2] +
                                    `</li>`)
                            }

                            var sData = newarray.join();
                            $('#data').val(sData)
                            $('#featureModal').modal('show')
                        }
                    },
                ],
                select: {
                    style: 'multi'
                },

                initComplete: function() {
                    this.api().columns('.select-filter').every(function() {
                        var column = this;
                        var select = $('<br/><select><option value=""></option></select>')
                            .appendTo($(column.header()))
                            .on('change', function() {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );

                                column
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });
                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d +
                                '</option>')
                        });
                    });
                },
            });
        });
    </script>

    <script>
        $('#btnDeactivateMany').on('click', function() {
            $('#deactivateModal').modal('hide')
            var sData = $('#data').val()

            $.ajax({

                type: 'POST',
                url: 'hotel/deactivateMany', // change to deactivate hotels url
                data: {
                    id: sData
                },
                success: function(data) {
                    alert("Hotels Deactivated");
                    location.reload()
                    console.log(data);
                }
            });
        })

        $('#brnFeatureHotels').on('click', function() {
            $('.alert').attr('hidden', true)
            $('#featureModal').modal('hide')
            var sData = $('#data').val()

            $.ajax({

                type: 'POST',
                url: 'hotel/feature', // change to deactivate hotels url
                data: {
                    id: sData.split(',')
                },
                success: function(data) {
                    // alert(data);
                    if(data.message == 'Error')
                    {
                        $('#error').attr('hidden', false)
                        $('#errorMessages').append(
                            `<li>`+data.errors.featuredHotel[0]+`</li>`
                        )
                    }
                    else
                    {
                        $('#success').attr('hidden', false)
                        $('#success').append(data.message)
                    }
                    location.reload()
                    console.log(data);
                }
            });
        })
    </script> --}}
@endsection
