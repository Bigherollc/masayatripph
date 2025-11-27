@extends('layout')

@section('title', 'Voucher Sales')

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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">Voucher Management</a></li>
                  @if(Auth::user()->isSuperAdmin())
                  <li class="breadcrumb-item"><a href="/voucherSales">Voucher Sales</a></li>
                  @endif
                  <li class="breadcrumb-item active">{{ $hotel['hotelName'] }}</li>
                </ol>
              </div>
            <h4 class="page-title">{{ $hotel['hotelName'] }} Voucher Sales</h4>
          </div><!--end page-title-box-->
        </div><!--end col-->
      </div>

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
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

              <h4 class="header-title mt-0">{{ $hotel['hotelName'] }} Voucher Sales</h4> 
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                        <th hidden>ID</th>
                        <th>Reference No.</th>
                        <th>Customer</th>
                        <th>Voucher</th>
                        <th>Purchase Date</th>
                        @if (Auth::user()->isHotelAttendee())
                        <th>Action</th>
                        @else
                        <th>Status</th>
                        <th>Claimed By</th>
                        <th>Claimed At</th>
                        @endif
                    </tr>
                  </thead>

                  <tbody>
                      @foreach ($voucherSales as $sales)
                        <tr>
                          <td hidden>#</td>
                          <td>{{ $sales['invoice']['referenceNo'] }}</td>
                          <td>{{ $sales['customer']['mobileNumber'] }}</td>
                          <td>{{ $sales['voucher']['voucherName'] }}</td>
                          <td>{{ date('M j, Y', strtotime($sales['purchaseDate'])) }}</td>
                          @if (Auth::user()->isHotelAttendee())
                          <td>
                            <div class="btn-group" role="group">
                              <a href="#" data-toggle="modal" data-target="#claimVoucherModal{{$sales['id']}}" type="button" class="mr-2 btn btn-success"><i class="fas fa-check font-16"></i> Mark as Claimed</a>
                            </div>
                          </td>
                          @else
                          <td>{!! $sales['claimStatusId'] == $claimedStatusId ? "<span style='color: green'>Claimed</span>":"<span style='color: red'>Not Yet Claimed</span>" !!}</td>
                          <td>{{ $sales['user']!=null  ? $sales['user']['firstName'].' '.$sales['user']['lastName']:'--' }}</td>
                          <td>{{ $sales['claimedDate']!=null ? date('M j, Y', strtotime($sales['claimedDate'])):'--' }}</td>
                          @endif
                        </tr><!--end tr-->
                        @include('modals.claim')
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
        $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        }
        });

        var table = $('#hotelTable').DataTable( {
            dom: 'Bfrtip',
            
            buttons: ['csv','excel', 'copy',
            {
                // Select All button
                text: '<i class="far fa-check-square"></i>&nbsp;&nbsp; Select All',
                action: function () {
                    table.rows( {search:'applied'} ).select();
                }
            },
            {
                // Deselect All button
                text: '<i class="far fa-minus-square"></i>&nbsp;&nbsp; Deselect All',
                action: function () {
                    table.rows().deselect();
                }
            }
            ],  
            select: {
                style: 'multi'
            },
            
            initComplete: function () {
                this.api().columns('.select-filter').every( function () {
                    var column = this;
                    var select = $('<br/><select><option value=""></option></select>')
                        .appendTo( $(column.header()) )
                        .on( 'change', function () {
                            var val = $.fn.dataTable.util.escapeRegex(
                                $(this).val()
                            );
    
                            column
                                .search( val ? '^'+val+'$' : '', true, false )
                                .draw();
                        } );
                    column.data().unique().sort().each( function ( d, j ) {
                        select.append( '<option value="'+d+'">'+d+'</option>' )
                    } );
                } );
            },
        } );
    } );
</script>
@endsection