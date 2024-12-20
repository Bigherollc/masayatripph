@extends('layout')
@section('title', 'Voucher User Reviews')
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">{{$parentRoute}} Management</a></li>
                  <li class="breadcrumb-item active">Voucher User Reviews</li>
                </ol>
              </div>
            <h4 class="page-title">Voucher User Reviews</h4>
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

      @if (Auth::user()->isSuperAdmin())
        <div class="row">
          <div class="col-12">
              <div class="card">
                  <div class="card-header">
                      <h5>Filter by Voucher</h5>
                      <small>Select a voucher to filter users.</small>
                  </div>
                  <div class="card-body">
                      <form action="/voucherUserReview/{{$type}}" method="get">
                      @csrf
                      <div class="row mb-3">
                          <div class="col-9">
                              <select name="voucherId" id="voucherId" class="form-control">
                                  <option value="All">All</option>
                                  @foreach ($vouchers as $voucher)
                                      <option value="{{ $voucher['id'] }}" @if (Request::get('voucherId') == $voucher['id']) {{ "selected" }} @endif>{{ $voucher['voucherName'] }}</option>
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
                <h5>Voucher User Reviews</h5>
                <small>Below are the list of Voucher User Reviews.</small>
            </div>
            <div class="card-body">
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Voucher</th>
                        <th>User</th>
                        <th>Service</th>
                        <th>Facility</th>
                        <th>Value For Money</th>
                        <th>Safety Measures</th>
                        <th>Review</th>
                        <th>Status</th>
                        @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transactionUpdate == 1)
                        <th>Action</th>
                        @endif
                    </tr>
                  </thead>

                  <tbody>
                  @foreach ($reviews as $review)
                    <tr>
                      <td>{{ $review['id'] }}</td>
                      <td>{{ $review['voucher']['voucherName'] }}</td>
                      <td>{{ $review['user']['firstName'] . ' ' . $review['user']['lastName'] }}</td>
                      <td>{{ $review['service'] }}</td>
                      <td>{{ $review['facility'] }}</td>
                      <td>{{ $review['valueForMoney'] }}</td>
                      <td>{{ $review['safetyMeasures'] }}</td>
                      <td>{{ $review['review'] }}</td>
                      @if ($review['status'] == 0)
                        <td>Pending</td>
                      @else
                        <td>Approved</td>
                      @endif
                      {{-- @if (Auth::user()->isSuperAdmin()) --}}
                      @if (Auth::user()->userType->userPermission->isNotEmpty() && Auth::user()->userType->userPermission[0]->transactionUpdate == 1)
                        <td>
                          @if ($review['status'] == 0)
                            <div class="btn-group" role="group">
                              <a href="#" data-toggle="modal" data-target="#approveModal{{ $review['id'] }}" ype="button" class="mr-2"><i class="fas fa-check-square text-success font-16"></i></a>
                            </div>
                          @else
                            <div class="btn-group" role="group">
                              <a href="#" data-toggle="modal" data-target="#unapproveModal{{ $review['id'] }}" ype="button" class="mr-2"><i class="fas fa-times-circle text-danger font-16"></i></a>
                            </div>
                          @endif
                        </td>
                      @endif
                      {{-- @endif --}}
                    </tr>
                    @include('modals.approve', [
                        'id' => $review['id'],
                        'name' => $review['user']['firstName'] . ' ' . $review['user']['lastName'],
                        'type' => 'Voucher User Review',
                        'action' => '/voucherUserReview/approve/' . Crypt::encryptString($review['id']),
                    ])
                    @include('modals.unapprove', [
                      'id' => $review['id'],
                      'name' => $review['user']['firstName'] . ' ' . $review['user']['lastName'],
                      'type' => 'Voucher User Review',
                      'action' => '/voucherUserReview/unapprove/' . Crypt::encryptString($review['id']),
                    ])
                  @endforeach 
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
            @if (!Auth::user()->isSuperAdmin())
              searching: false,
            @endif
            buttons: ['csv','excel', 'copy']
        } );

        // $('.icp-auto').iconpicker()
    } );
</script>
@endsection