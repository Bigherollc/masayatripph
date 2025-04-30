@extends('layout')

@section('title', 'Hotel Admin Users')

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
                                    <li class="breadcrumb-item"><a href="javascript:void(0);">User Management</a></li>
                                    <li class="breadcrumb-item active">List of Hotel Admin Users</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Hotel Admin Users</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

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
                @if (Auth::user()->isSuperAdmin())
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Filter by Hotel</h5>
                                <small>Select a hotel to filter users.</small>
                            </div>
                            <div class="card-body">
                                <form action="/hotelAdmin/list/2" method="get">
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
                                <h5>List of Hotel Admin Users</h5>
                                @if (Auth::user()->isSuperAdmin())
                                <small>Below are the list of hotel admin users.</small>
                                @else
                                <small>Below are the list of hotel admin users for {{ Auth::user()->hotelDetails()->hotel->hotelName }}. </small>
                                @endif
                            </div>
                            <div class="card-body">
                                @if(Auth::user()->userType->userPermission[0]->userCreate==1)
                                <div class="float-right">
                                    <a href="/hotelAdmin/create/2" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Create Hotel Admin User</a>
                                </div>
                                @endif
                                <div class="table-responsive dash-social">
                                    <table id="usersTable" class="table">
                                        <thead class="thead-light">
                                        <tr>
                                            <th>ID</th>
                                            @if (Auth::user()->isSuperAdmin())
                                            <th>Hotel</th>
                                            @endif
                                            <th>Name</th>
                                            <th>Designation</th>
                                            <th>Email</th>  
                                            <th>Mobile No</th>  
                                            {{-- @if (Auth::user()->userRole[0]->roleId == 1)
                                            <th>Hotel</th>
                                            @endif --}}
                                            <th>Status</th>
                                            <th>Created At</th>  
                                            @if(Auth::user()->userType->userPermission[0]->userUpdate==1 || Auth::user()->userType->userPermission[0]->userDelete==1 )  
                                            <th>Actions</th>
                                            @endif
                                        </tr><!--end tr-->
                                        </thead>
                                        <tbody>
                                            @foreach($users as $user)
                                                <tr>
                                                    <td>{{$user['id']}}</td>
                                                    @if (Auth::user()->isSuperAdmin())
                                                    <td>{{ optional(optional($user->hotelUser[0] ?? null)->hotel)->hotelName ?? '' }}</td>
                                                    @endif
                                                    <td>{{$user['firstName']}} {{$user['lastName']}}</td>
                                                    <td>{{optional(optional($user->hotelUser[0] ?? null)->hotel)->designation ?? ''}}</td>
                                                    <td>{{$user['email']}}</td>
                                                    <td>{{$user['mobileNumber']}}</td>
                                                    {{-- @if (Auth::user()->userRole[0]->roleId == 1)
                                                    <td>{{$user['hotel']['hotelName']}}</td>
                                                    @endif --}}
                                                    <td>
                                                        @if ($user['status'] == 1)
                                                          <span style="color: green">Activated</span>
                                                        @else
                                                          <span style="color: red">Deactivated</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ date('F j, Y g:i a ', strtotime($user['created_at'])) }}</td>
                                                    @if(Auth::user()->userType->userPermission[0]->userUpdate==1 || Auth::user()->userType->userPermission[0]->userDelete==1 )
                                                    <td>
                                                        @if(Auth::user()->userType->userPermission[0]->userUpdate==1)
                                                            <div class="btn-group" role="group">
                                                                <a href="/hotelAdmin/view/2/{{ Crypt::encryptString($user['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit User"></i></a>
                                                            </div>
                                                            @if($user['status']=='1')
                                                            <div class="btn-group" role="group">
                                                                <a href="#" data-toggle="modal" data-target="#deactivateModal{{$user['id']}}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate User"></i></a>
                                                            </div>
                                                            @else  
                                                            <div class="btn-group" role="group">
                                                                <a href="#" data-toggle="modal" data-target="#activateModal{{$user['id']}}" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate User"></i></a>
                                                            </div>
                                                            @endif
                                                            <div class="btn-group" role="group">
                                                                <a href="#" data-toggle="modal" data-target="#resetModal{{$user['id']}}" type="button" class="mr-2"><i class="fas fa-key text-info font-16" title="Reset User"></i></a>
                                                            </div>
                                                        @endif
                                                        @if(Auth::user()->userType->userPermission[0]->userDelete==1)
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{$user['id']}}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete User"></i></a>
                                                        </div>
                                                        @endif
                                                    </td>
                                                    @endif
                                                </tr><!--end tr-->
                                                @include('modals.activate', ['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'type' => 'User', 'action' => '/user/activate/'.$user['id']])

                                                @include('modals.deactivate',['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'type' => 'User', 'action' => '/user/deactivate/'.$user['id']])

                                                @include('modals.deactivateMany', ['type' => 'Users'])

                                                @include('modals.delete',['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'type' => 'User', 'action' => '/user/delete/'.$user['id']])

                                                @include('modals.resetPassword', ['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'action' => '/user/reset/'.$user['id']])   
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
        
                var table = $('#usersTable').DataTable( {
                    dom: 'Bfrtip',
                    
                    buttons: ['csv','excel', 'copy',
                        
                    // {
                    //   text: '<i class="fas fa-toggle-off"></i>&nbsp;&nbsp; Deactivate',
                    //     action: function () {
                    //       $('.userClass').remove()
                    //       var data = table.rows({selected:  true}).data();
                    //       var newarray=[];
                    //       var nameArray=[];
        
                    //       for (var i=0; i < data.length ;i++){
                    //           newarray.push(data[i][0]);
                    //           nameArray.push(data[i][1]);
                    //           $('#dataList').append(`<li class="userClass">`+data[i][1]+`</li>`)
                    //       }
                              
                    //       var sData = newarray.join()
                    //       $('#data').val(sData)
                    //       $('#deactivateModal').modal('show')
                    //     }
                    // },
                    // {
                    //     // Select All button
                    //     text: '<i class="far fa-check-square"></i>&nbsp;&nbsp; Select All',
                    //     action: function () {
                    //         table.rows( {search:'applied'} ).select();
                    //     }
                    // },
                    // {
                    //     // Deselect All button
                    //     text: '<i class="far fa-minus-square"></i>&nbsp;&nbsp; Deselect All',
                    //     action: function () {
                    //         table.rows().deselect();
                    //     }
                    // }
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