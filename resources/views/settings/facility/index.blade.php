@extends('layout')
@section('title', 'Facilities')
@section('customPageCSS')

        <!-- DataTables -->
        <link href={{asset('plugins/datatables/select.dataTables.min.css')}} rel="stylesheet" type="text/css" />
        {{-- <!-- <link href={{asset('plugins/datatables/buttons.dataTables.min.css')}} rel="stylesheet" type="text/css" /> --> --}}
        <link href={{asset('plugins/datatables/buttons.bootstrap4.min.css')}} rel="stylesheet" type="text/css" />
        <link href={{asset('plugins/datatables/dataTables.bootstrap4.min.css')}} rel="stylesheet" type="text/css" />

        {{-- Selectize Email Tags Plugin --}}
        <link href={{asset('plugins/selectize/css/selectize.default.css')}} rel="stylesheet" type="text/css" />
        {{-- <link rel='stylesheet' href={{asset('iconpicker/css/bootstrap.min.css')}}>
        <link rel='stylesheet' href={{asset('iconpicker/css/all.css')}}>
        <link rel='stylesheet' href={{asset('iconpicker/css/fontawesome-iconpicker.min.css')}}> --}}

        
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
                  <li class="breadcrumb-item"><a href="javascript:void(0);">Facilities</a></li>
                </ol>
              </div>
            <h4 class="page-title">Facilities</h4>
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

        {{-- Category --}}
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                  <h5>Facility Categories</h5>
                  <small>Below are the list of facility categories.</small>
              </div>
              <div class="card-body">
                <div class="float-right">
                    <a href="/facilityCategories/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Category</a>
                </div>
                <div class="table-responsive dash-social">
                  <table id="categoryTable" class="table">
                    <thead class="thead-light">
                      <tr>
                          <th>ID</th>
                          <th>Category</th>
                          <th>Actions</th>
                      </tr>
                    </thead>
  
                    <tbody>
                     @foreach ($categories as $category)
                         <tr>
                            <td>{{ $category['id'] }}</td>
                            <td><i class="{{ $category['icon'] }}"></i>  {{ $category['category'] }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="/facilityCategories/view/{{Crypt::encryptString($category['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                                </div>
                            </td>
                         </tr>
                     @endforeach 
                    </tbody>
                  </table>                    
                </div>                                         
              </div><!--end card-body--> 
            </div><!--end card--> 
          </div> <!--end col-->                               
        </div><!--end row--> 

        {{-- Facility --}}

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
                <h5>Facilities</h5>
                <small>Below are the list of facilities.</small>
            </div>
            <div class="card-body">
              <div class="float-right">
                  <a href="/facilities/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Add Facility</a>
              </div>
              <div class="table-responsive dash-social">
                <table id="hotelTable" class="table">
                  <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Category</th>
                        <th>Facility</th>
                        <th>Actions</th>
                    </tr>
                  </thead>

                  <tbody>
                   @foreach ($facilities as $facility)
                       <tr>
                          <td>{{ $facility['id'] }}</td>
                          <td>{{ $facility['category']['category'] }}</td>
                          <td>{{ $facility['facility'] }}</td>
                          <td>
                              <div class="btn-group" role="group">
                                  <a href="/facilities/view/{{Crypt::encryptString($facility['id'])}}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                              </div>
                              <div class="btn-group" role="group">
                                <a href="#" data-toggle="modal" data-target="#deleteModal{{ $facility['id'] }}" ype="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete"></i></a>
                            </div>
                          </td>
                       </tr>

                       @include('modals.delete', [
                            'id' => $facility['id'],
                            'name' => $facility['facility'],
                            'type' => 'Facility',
                            'action' => '/facilities/delete/' . Crypt::encryptString($facility['id']),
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
        var table = $('#hotelTable, #categoryTable').DataTable( {
            dom: 'Bfrtip',
            buttons: ['csv','excel', 'copy']
        } );

        // $('.icp-auto').iconpicker()
    } );
</script>
@endsection