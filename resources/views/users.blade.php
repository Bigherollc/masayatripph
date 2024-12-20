@extends('layout')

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">Users</a></li>
                                    <li class="breadcrumb-item active">List Registered Users</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Users</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="float-right">
                                    <a href="/users/create" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Create User</a>
                                    <!-- <a href="/importExcel" class="btn btn-primary px-4 mt-0 mb-3"><i class="fas fa-file-upload"></i> Batch Upload</a> --> 
                                </div>


                                <h4 class="header-title mt-0">List of Registered Users</h4> 
                                <div class="table-responsive dash-social">
                                    <table id="inviteTable" class="table">
                                        <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>  
                                            <th>Created At</th>    
                                            <th>Actions</th>
                                        </tr><!--end tr-->
                                        </thead>

                                        <tbody>
                                            @foreach($users as $user)
                                                <tr>
                                                    <td>{{ $user['id'] }}</td>
                                                    <td>{{ $user['name'] }}</td>
                                                    <td>{{ $user['email'] }}</td>
                                                    <td>{{ date('F j, Y g:i a ', strtotime($user['created_at'])) }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/users/view/{{ $user['id'] }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16"></i></a>
                                                           
                                                        </div>
                                                    </td>
                                                </tr><!--end tr-->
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

                var table = $('#inviteTable').DataTable( {
                    dom: 'Bfrtip',
                    
                    buttons: ['csv','excel', 'pdf',
                        
                        {
                        // Select All button
                        text: '<i class="far fa-check-square"></i>&nbsp;&nbsp; Select All',
                        action: function () {
                            table.rows( {search:'applied'} ).select();
                        }
                    },{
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