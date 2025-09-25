@extends('layout')

@section('title', 'Restaurant Management')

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

    #restaurantTable_paginate nav > div:nth-child(2) {
        display: none;
    }

     /* Container for the toggle */
        .switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
        }

        /* Hide the default checkbox */
        .switch input {
        opacity: 0;
        width: 0;
        height: 0;
        }

        /* The slider */
        .slider-round {
        position: absolute;
        cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 34px;
        }

        /* The circle inside */
        .slider-round::before {
        content: "";
        position: absolute;
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        border-radius: 50%;
        transition: 0.4s;
        }

        /* Checked state */
        .switch input:checked + .slider-round {
        background-color: #2196F3;
        }

        .switch input:checked + .slider-round::before {
        transform: translateX(26px);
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
                                <li class="breadcrumb-item active">Restaurants</li>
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
                <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't
                    submit, please check the following error(s) first:</span><br>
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
                <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't
                    submit, please check the following error(s) first:</span><br>
                <ul id="errorMessages">
                </ul>
            </div>

            @php
                $isPartnerUser = Auth::guard('partner')->check();
                $url = $isPartnerUser ? 'partner' : 'admin.dining';
            @endphp

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Restaurants</h5>
                            <small>Below are the list of restaurants.</small>
                        </div>
                        <div class="card-body">
                            <div class="float-left">
                                <form action="{{route($url . '.restaurant.index')}}" method="GET" class="form-inline float-left">
                                    <div class="form-group mb-3">
                                        <input
                                            type="search"
                                            name="search"
                                            class="form-control mr-2"
                                            style="width: 300px;"
                                            placeholder="Search"
                                            value="{{ request('search') }}">
                                        <button type="submit" class="btn btn-primary">Search</button>
                                    </div>
                                </form>

                            </div>
                            @if (
                                (Auth::guard('admin')->check() && Auth::guard('admin')->user()->hasPermissionTo('restaurant create')) || Auth::guard('partner')->check()
                            )
                                <div class="float-right">
                                    <a href="{{ route($url . '.restaurant.create') }}" class="btn btn-primary px-4 mt-0 mb-3"><i
                                        class="mdi mdi-plus-circle-outline mr-2"></i>Add Restaurant</a>
                                </div>
                            @endif

                            <div class="table-responsive dash-social">
                                <table id="restaurantTable" class="table" style="width: 100%">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Country</th>
                                            <th>Status</th>
                                            <th>Featured</th>
                                            <th width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($restaurants as $restaurant)
                                        <tr>
                                            <td>{{ $restaurant->id }}</td>
                                            <td>{{ $restaurant->name }}</td>
                                            <td>{{ $restaurant->street_address }}</td>
                                            <td>{{ $restaurant->city }}</td>
                                            <td>{{ $restaurant->country->name }}</td>
                                            <td>
                                                <span style="color: {{ $restaurant->is_active ? 'green' : 'red' }}">
                                                    {{ $restaurant->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox"
                                                        class="featured-toggle"
                                                        data-id="{{ $restaurant->id }}"
                                                        {{ $restaurant->isFeatured ? 'checked' : '' }}>
                                                    <span class="slider-round"></span>
                                                </label>
                                            </td>

                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route($url . '.restaurant.edit', $restaurant->id) }}"
                                                        type="button" class="mr-2">
                                                        <i class="fas fa-edit text-primary font-16" title="Edit"></i>
                                                    </a>
                                                    @if($restaurant->is_active)<form action="{{ route($url . '.restaurant.deactivate', $restaurant->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to deactivate this restaurant?')" style="cursor: pointer;">
                                                            <i class="fas fa-ban text-warning font-16" title="Deactivate"></i>
                                                        </button>
                                                    </form>
                                                    @else
                                                    <form action="{{ route($url . '.restaurant.activate', $restaurant->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" onclick="return confirm('Are you sure you want to activate this restaurant?')" style="cursor: pointer;">
                                                            <i class="fas fa-check text-success font-16" title="Activate"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                    <form action="{{ route($url . '.restaurant.destroy', $restaurant->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="ml-2" type="submit" onclick="return confirm('Are you sure you want to delete this restaurant?')" style="cursor: pointer;">
                                                            <i class="fas fa-trash text-danger font-16" title="Delete"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td>
                                                <p>No record found.</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                <div class="dataTables_info  mb-3 ml-3" id="restaurantTable_info" role="status" aria-live="polite">
                                    Showing {{ $restaurants->firstItem() }} to {{ $restaurants->lastItem() }} of {{ $restaurants->total() }} entries
                                </div>
                                <div class="d-flex justify-content-start align-items-center">
                                    <div class="mr-3">
                                        <form id="perPageForm" action="{{ route($url . '.restaurant.index') }}" method="GET">
                                            <label for="perPage" class="mr-2">Items per page:</label>
                                            <select id="perPage" name="perPage" class="form-control" style="width: auto; display: inline-block;" onchange="document.getElementById('perPageForm').submit();">
                                                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                                <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                                                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                                                <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                                            </select>
                                        </form>
                                    </div>
                                    <div class="dataTables_paginate paging_simple_numbers" id="restaurantTable_paginate">
                                        {{ $restaurants->links() }}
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

{{-- toggle feature js --}}
<script>
    $(document).ready(function() {
        // Featured toggle functionality
        $('.featured-toggle').on('change', function() {
            var restaurantId = $(this).data('id');
            var isFeatured = $(this).is(':checked') ? 1 : 0;
            var toggle = $(this);

            // Disable the toggle during request
            toggle.prop('disabled', true);

            $.ajax({
                url: '{{ route("admin.dining.restaurant.is_featured", ":id") }}'.replace(':id', restaurantId),
                type: 'PATCH',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'is_featured': isFeatured
                },
                success: function(response) {
                    if (response.success) {
                        $('#success').html('<i data-feather="info" class="align-self-center menu-icon"></i> ' + response.message);
                        $('#success').attr('hidden', false);

                        setTimeout(function() {
                            $('#success').attr('hidden', true);
                        }, 3000);
                    } else {
                        toggle.prop('checked', !isFeatured);
                        showError('Failed to update featured status');
                    }
                },
                error: function(xhr, status, error) {
                    toggle.prop('checked', !isFeatured);
                    showError('Error updating featured status: ' + error);
                },
                complete: function() {
                    toggle.prop('disabled', false);
                }
            });
        });

        function showError(message) {
            $('#errorMessages').html('<li>' + message + '</li>');
            $('#error').attr('hidden', false);

            setTimeout(function() {
                $('#error').attr('hidden', true);
                $('#errorMessages').empty();
            }, 5000);
        }
    });
</script>



@endsection
