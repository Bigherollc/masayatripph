@extends('layout')
@section('title', 'Hotel User Reviews')
@section('customPageCSS')

        <!-- DataTables -->
        <link href={{asset('plugins/datatables/select.dataTables.min.css')}} rel="stylesheet" type="text/css" />
        {{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
        <link href={{asset('plugins/datatables/buttons.bootstrap4.min.css')}} rel="stylesheet" type="text/css" />
        <link href={{asset('plugins/datatables/dataTables.bootstrap4.min.css')}} rel="stylesheet" type="text/css" />

        {{-- Selectize Email Tags Plugin --}}
        <link href={{asset('plugins/selectize/css/selectize.default.css')}} rel="stylesheet" type="text/css" />


        <style>
            th{ vertical-align: middle !important;}
            .dt-button{
                color: #fff;
                background-color:#506ee4;
                border-color:#506ee4;
                font-weight:400;
                text-align:center;
                vertical-align: middle;
                display: inline-block;
                padding:0.375rem 0.75rem;
                font-size: 0.845rem;
                border-radius:0.25rem;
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
{{-- @include('settings.facility.create') --}}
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">Hotel User Reviews</a></li>
                </ol>
              </div>
            <h4 class="page-title">Hotel User Reviews</h4>
          </div><!--end page-title-box-->
        </div><!--end col-->
      </div>
        {{-- RESPONSE MESSAGE STARTS HERE --}}
        @if(session('response')!== NULL )
            @if(session('response')['message']!="Error")
                <div class="alert alert-success mb-5" role="alert">
                    <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message'] }}
                </div>
            @else
                <div class="alert alert-danger" role="alert">
                    <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                    <ul>
                        @foreach(session('response')['errors'] as $error)
                            <li> {{ $error[0] }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endif
        {{-- ENDS HERE --}}

      @if (Auth::guard('admin')->user()->hasRole('Super Admin'))
        <div class="row">
          <div class="col-12">
              <div class="card">
                  <div class="card-header">
                      <h5>Filter by Hotel</h5>
                      <small>Select a hotel to filter users.</small>
                  </div>
                  <div class="card-body">
                      <form action="/hotelUserReview" method="get">
                      @csrf
                      <div class="row mb-3">
                          <div class="col-9">
                              <select name="hotelId" id="hotelId" class="form-control">
                                  <option value="All">All</option>
                                  @foreach ($hotels as $hotel)
                                      <option value="{{ $hotel['id'] }}" @if (Request::get('hotelId') == $hotel['id']) {{ "selected" }} @endif>{{ $hotel['hotelName'] }}</option>
                                  @endforeach
                              </select>
                          </div>
                          <div class="col-3">
                              <button type="submit" class="btn btn-primary">Filter</button>
                          </div>
                      </div>
                  </form>
                  </div>
              </div>
          </div>
        </div>
      @endif

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
                <h5>Hotel User Reviews</h5>
                <small>Below are the list of Hotel User Reviews.</small>
            </div>
            <div class="card-body">
              @if (Auth::guard('admin')->user()->hasPermissionTo('hotel management create'))
                <div class="float-right">
                    <a href="/hotelUserReview/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Hotel User Review</a>
                </div>
              @endif
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Hotel</th>
                        <th>User</th>
                        <th>Review</th>
                        <th>Cleanliness</th>
                        <th>Facilities</th>
                        <th>Value For Money</th>
                        <th>Service</th>
                        <th>Location</th>
                        <th>Status</th>
                        @if (Auth::guard('admin')->user()->hasPermissionTo('hotel transactions update'))
                        <th>Actions</th>
                        @endif
                    </tr>
                  </thead>

                  <tbody>
                  @if (count($hotelUserReviews) === 0)
                    <tr>
                      <td colspan="11" class="text-center">No user reviews found.</td>
                    </tr>
                  @else
                    @foreach ($hotelUserReviews as $hotelUserReview)
                      @if (!Auth::guard('admin')->user()->hasRole('Super Admin'))
                        @if ($hotelUserReview['hotelId'])
                          <tr>
                            <td>{{ $hotelUserReview['id'] }}</td>
                            <td>{{ $hotelUserReview['hotel']['hotelName'] ?? 'N/A' }}</td>
                            <td>
                              {{ $hotelUserReview['user']['firstName'] ?? 'N/A' }} {{ $hotelUserReview['user']['lastName'] ?? '' }}
                            </td>
                            <td>{{ $hotelUserReview['review'] }}</td>
                            <td>{{ $hotelUserReview['cleanliness'] }}</td>
                            <td>{{ $hotelUserReview['facilities'] }}</td>
                            <td>{{ $hotelUserReview['valueForMoney'] }}</td>
                            <td>{{ $hotelUserReview['service'] }}</td>
                            <td>{{ $hotelUserReview['location'] }}</td>
                            @if ($hotelUserReview['status'] == 0)
                              <td>Pending</td>
                            @else
                              <td>Approved</td>
                            @endif

                            @if (Auth::guard('admin')->user()->hasPermissionTo('hotel transactions update'))
                              <td>
                                @if ($hotelUserReview['status'] == 0)
                                  <div class="btn-group" role="group">
                                    <a href="#" data-toggle="modal" data-target="#approveModal{{ $hotelUserReview['id'] }}" type="button" class="mr-2"><i class="fas fa-check-square text-success font-16"></i></a>
                                  </div>
                                @else
                                  <div class="btn-group" role="group">
                                    <a href="#" data-toggle="modal" data-target="#unapproveModal{{ $hotelUserReview['id'] }}" type="button" class="mr-2"><i class="fas fa-times-circle text-danger font-16"></i></a>
                                  </div>
                                @endif
                              </td>
                            @endif
                          </tr>

                          @include('modals.approve', [
                            'id' => $hotelUserReview['id'],
                            'name' => ($hotelUserReview['user']['firstName'] ?? 'N/A') . ' ' . ($hotelUserReview['user']['lastName'] ?? ''),
                            'type' => 'Hotel User Review',
                            'action' => '/hotelUserReview/approve/' . Crypt::encryptString($hotelUserReview['id']),
                          ])
                          @include('modals.unapprove', [
                            'id' => $hotelUserReview['id'],
                            'name' => ($hotelUserReview['user']['firstName'] ?? 'N/A') . ' ' . ($hotelUserReview['user']['lastName'] ?? ''),
                            'type' => 'Hotel User Review',
                            'action' => '/hotelUserReview/unapprove/' . Crypt::encryptString($hotelUserReview['id']),
                          ])
                          @include('modals.approveMany', [
                            'type' => 'Hotel User Reviews',
                          ])
                          @include('modals.unapproveMany', [
                            'type' => 'Hotel User Reviews',
                          ])
                        @endif
                      @else
                        <tr>
                          <td>{{ $hotelUserReview['id'] }}</td>
                          <td>{{ $hotelUserReview['hotel']['hotelName'] ?? 'N/A' }}</td>
                          <td>
                            {{ $hotelUserReview['user']['firstName'] ?? 'N/A' }} {{ $hotelUserReview['user']['lastName'] ?? '' }}
                          </td>
                          <td>{{ $hotelUserReview['review'] }}</td>
                          <td>{{ $hotelUserReview['cleanliness'] }}</td>
                          <td>{{ $hotelUserReview['facilities'] }}</td>
                          <td>{{ $hotelUserReview['valueForMoney'] }}</td>
                          <td>{{ $hotelUserReview['service'] }}</td>
                          <td>{{ $hotelUserReview['location'] }}</td>
                          @if ($hotelUserReview['status'] == 0)
                            <td>Pending</td>
                          @else
                            <td>Approved</td>
                          @endif
                          @if (Auth::guard('admin')->user()->hasRole('Super Admin') && Auth::guard('admin')->user()->hasPermissionTo('hotel transactions update'))
                            <td>
                              <div class="btn-group" role="group">
                                  <a href="/hotelUserReview/view/{{Crypt::encryptString($hotelUserReview['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                              </div>
                              @if ($hotelUserReview['status'] == 0)
                                <div class="btn-group" role="group">
                                  <a href="#" data-toggle="modal" data-target="#approveModal{{ $hotelUserReview['id'] }}" type="button" class="mr-2"><i class="fas fa-check-square text-success font-16"></i></a>
                                </div>
                              @else
                                <div class="btn-group" role="group">
                                  <a href="#" data-toggle="modal" data-target="#unapproveModal{{ $hotelUserReview['id'] }}" type="button" class="mr-2"><i class="fas fa-times-circle text-danger font-16"></i></a>
                                </div>
                              @endif
                            </td>
                          @endif
                        </tr>

                        @include('modals.approve', [
                            'id' => $hotelUserReview['id'],
                            'name' => ($hotelUserReview['user']['firstName'] ?? 'N/A') . ' ' . ($hotelUserReview['user']['lastName'] ?? ''),
                            'type' => 'Hotel User Review',
                            'action' => '/hotelUserReview/approve/' . Crypt::encryptString($hotelUserReview['id']),
                        ])
                        @include('modals.unapprove', [
                            'id' => $hotelUserReview['id'],
                            'name' => ($hotelUserReview['user']['firstName'] ?? 'N/A') . ' ' . ($hotelUserReview['user']['lastName'] ?? ''),
                            'type' => 'Hotel User Review',
                            'action' => '/hotelUserReview/unapprove/' . Crypt::encryptString($hotelUserReview['id']),
                        ])
                        @include('modals.approveMany', [
                          'type' => 'Hotel User Reviews',
                        ])
                        @include('modals.unapproveMany', [
                          'type' => 'Hotel User Reviews',
                        ])
                      @endif
                    @endforeach
                  @endif
                  </tbody>
                </table>
              </div>
            </div><!--end card-body-->
          </div><!--end card-->
        </div> <!--end col-->
      </div><!--end row-->
    </div>
  </div>
</div>
@endsection

@section('customPageJS')
{{-- Required datatable js --}}
{{-- <script src={{ asset('iconpicker/js/jquery-2.2.1.min.js') }}></script>
<script src={{ asset('iconpicker/js/bootstrap.min.js') }}></script>
<script src={{ asset('iconpicker/js/fontawesome-iconpicker.js') }}></script> --}}
<script src={{asset('plugins/datatables/jquery.dataTables.min.js')}}></script>
<script src={{asset('plugins/datatables/dataTables.select.min.js')}}></script>
<script src={{asset('plugins/datatables/dataTables.bootstrap4.min.js')}}></script>
<script src={{asset('plugins/datatables/buttons.bootstrap4.min.js')}}></script>
<script src={{asset('plugins/datatables/buttons.print.min.js')}}></script>
<script src={{asset('plugins/datatables/buttons.html5.min.js')}}></script>
<script src={{asset('plugins/datatables/dataTables.buttons.min.js')}}></script>
<script src={{asset('plugins/datatables/buttons.colVis.min.js')}}></script>
<script src={{asset('plugins/datatables/jszip.min.js')}}></script>

{{-- Responsive Datatable --}}
<script src={{asset('plugins/datatables/responsive.bootstrap4.min.js')}}></script>

{{-- Selectize Email Tags Plugin --}}
<script src={{asset('plugins/selectize/js/standalone/selectize.min.js')}}></script>

{{-- Datatable Script --}}
<script>
    $(document).ready(function() {
        var table = $('#hotelTable').DataTable( {
            dom: 'Bfrtip',
            @if (!Auth::guard('admin')->user()->hasRole('Super Admin'))
              searching: false,
            @endif
            buttons: ['csv','excel', 'copy', {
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
                // Approve Multiple
                text: '<i class="fas fa-check-circle"></i>&nbsp;&nbsp; Approve',
                action: function() {
                  $('#dataListApprove').empty();
                  var data = table.rows({
                      selected: true
                  }).data();
                  var newarray = [];

                  for (var i = 0; i < data.length; i++) {
                      newarray.push(data[i][0]);
                      $('#dataListApprove').append(`<li class="hotelClass">` + data[i][2] +
                          `</li>`)
                  }

                  var sData = newarray.join();
                  $('#data').val(sData)
                  $('#approveModal').modal('show')
                }
              },
              {
                // Unapprove Multiple
                text: '<i class="fas fa-times-circle"></i>&nbsp;&nbsp; Unapprove  ',
                action: function() {
                  $('#dataListUnapprove').empty();
                  var data = table.rows({
                      selected: true
                  }).data();
                  var newarray = [];

                  for (var i = 0; i < data.length; i++) {
                      newarray.push(data[i][0]);
                      $('#dataListUnapprove').append(`<li class="hotelClass">` + data[i][2] +
                          `</li>`)
                  }

                  var sData = newarray.join();
                  $('#data').val(sData)
                  $('#unapproveModal').modal('show')
                }
              },
            ],
            select: {
              style: 'multi'
            },
        });

        // $('.icp-auto').iconpicker()
    } );
</script>
<script>
  $('#btnApproveMany').on('click', function() {
    $('#approveModal').modal('hide')
    var sData = $('#data').val()

    $.ajax({
      type: 'GET',
      url: 'hotelUserReview/approveMany', // change to approve hotel user reviews url
      data: {
          id: sData
      },
      success: function(data) {
          alert("Hotel User Reviews Approved");
          location.reload()
          console.log(data);
      }
    });
  })
  $('#btnUnapproveMany').on('click', function() {
    $('#unapproveModal').modal('hide')
    var sData = $('#data').val()

    $.ajax({
      type: 'GET',
      url: 'hotelUserReview/unapproveMany', // change to unapprove hotel user reviews url
      data: {
          id: sData
      },
      success: function(data) {
          alert("Hotel User Reviews Unapproved");
          location.reload()
          console.log(data);
      }
    });
  })
</script>
@endsection
