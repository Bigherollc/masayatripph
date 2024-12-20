@extends('layout')

@section('title', 'User Profile')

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">User</a></li>
                                    <li class="breadcrumb-item active">Profile</li>
                                </ol>
                            </div>
                            <h4 class="page-title">User Profile</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                {{-- RESPONSE MESSAGE STARTS HERE --}}
                                @if(session('response')!== NULL )
                                    @if(session('response')['message']!="Error" && session('response')['message']!="User Error")
                                        <div class="alert alert-success mb-5" role="alert">
                                            <i data-feather="info" class="align-self-center menu-icon "></i> {{ session('response')['message'] }}
                                        </div>
                                    @elseif(session('response')['message']=="User Error")
                                    <div class="alert alert-danger" role="alert">
                                        <i data-feather="info" class="align-self-center menu-icon "></i> <span class="font-weight-bold">Can't submit, please check the following error(s) first:</span><br>
                                        <ul>
                                            @foreach(session('response')['errors'] as $error)
                                                <li> {{ $error }}</li>
                                            @endforeach
                                        </ul>    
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

                                <div class="float-right">
                                    <a href="/user/profile/edit/{{ Crypt::encryptString($user['id']) }}" class="btn btn-primary px-4 mt-0 mb-3"><i class="fa fa-edit mr-2"></i>Edit Profile</a>
                                    <!-- <a href="/importExcel" class="btn btn-primary px-4 mt-0 mb-3"><i class="fas fa-file-upload"></i> Batch Upload</a> --> 
                                </div>


                                <h4 class="header-title mt-0">User Profile</h4> 
                                <div class="table-responsive dash-social">
                                    <table class="table">
                                        <tr>
                                            <th>First Name</th>
                                            <td>{{ $user['firstName'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Name</th>
                                            <td>{{ $user['lastName'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td>{{ $user['email'] }}</td>
                                        </tr>
                                        <tr>
                                            <th>Mobile No.</th>
                                            <td>{{ $user['mobileNumber'] }}</td>
                                        </tr>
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
        
                var table = $('#usersTable').DataTable( {
                    dom: 'Bfrtip',
                    
                    buttons: ['csv','excel', 'copy',
                        
                    {
                      text: '<i class="fas fa-toggle-off"></i>&nbsp;&nbsp; Deactivate',
                        action: function () {
                          $('.userClass').remove()
                          var data = table.rows({selected:  true}).data();
                          var newarray=[];
                          var nameArray=[];
        
                          for (var i=0; i < data.length ;i++){
                              newarray.push(data[i][0]);
                              nameArray.push(data[i][1]);
                              $('#dataList').append(`<li class="userClass">`+data[i][1]+`</li>`)
                          }
                              
                          var sData = newarray.join()
                          $('#data').val(sData)
                          $('#deactivateModal').modal('show')
                        }
                    },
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
        <script>
          $('#btnDeactivateMany').on('click', function(){ 
            $('#deactivateModal').modal('hide')
            var sData = $('#data').val()
        
            $.ajax({
        
              type:'POST',
              url:'/user/deactivateMany', // change to deactivate categories url
              data:{id:sData},
              success:function(data){
                alert("Users Deactivated");
                location.reload()
                console.log(data.success);
              }
            });
          })
        </script>
@endsection