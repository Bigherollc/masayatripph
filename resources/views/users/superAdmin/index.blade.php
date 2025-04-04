@extends('layout')

@section('title', 'Masaya Admin Users')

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
                                    <li class="breadcrumb-item active">List of Masaya Admin Users</li>
                                </ol>
                            </div>
                            <h4 class="page-title">Masaya Admin Users</h4>
                        </div><!--end page-title-box-->
                    </div><!--end col-->
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>List of Masaya Admin</h5>
                                <small>Below are the list of masaya admin users.</small>
                            </div>
                            <div class="card-body">
                                <div class="float-right">
                                    <a href="/superAdmin/create/1" class="btn btn-primary px-4 mt-0 mb-3"><i class="mdi mdi-plus-circle-outline mr-2"></i>Create Masaya Admin User</a>
                                    <!-- <a href="/importExcel" class="btn btn-primary px-4 mt-0 mb-3"><i class="fas fa-file-upload"></i> Batch Upload</a> -->
                                    <button type="submit" id="bulkDeleteBtn" class="btn btn-danger mb-2 ml-2">
                                        <i class="fas fa-trash mr-1"></i> Delete Selected
                                    </button>
                                </div>
                                <div class="table-responsive dash-social">
                                    <table id="usersTable" class="table">
                                        <thead class="thead-light">
                                        <tr>
                                            <th><input type="checkbox" id="selectAll"></th>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>  
                                            <th>Mobile No</th>  
                                            {{-- <th>User Type</th> --}}
                                            <th>Created At</th>    
                                            <th>Actions</th>
                                        </tr><!--end tr-->
                                        </thead>

                                        <tbody>
                                            @foreach($users['users'] as $user)
                                                <tr>
                                                    <td><input type="checkbox" name="user_ids[]" value="{{ $user['id'] }}"></td>
                                                    <td>{{$user['id']}}</td>
                                                    <td>{{$user['firstName']}} {{$user['lastName']}}</td>
                                                    <td>{{$user['email']}}</td>
                                                    <td>{{$user['mobileNumber']}}</td>
                                                    {{-- <td>{{$user['user_type']['type'] }}</td> --}}
                                                    <td>{{ date('F j, Y g:i a ', strtotime($user['created_at'])) }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a href="/superAdmin/view/1/{{ Crypt::encryptString($user['id']) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit User"></i></a>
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

                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal" data-target="#deleteModal{{$user['id']}}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete User"></i></a>
                                                        </div>
                                                    </td>
                                                </tr><!--end tr-->

                                                @include('modals.delete',['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'type' => 'User', 'action' => '/superAdmin/delete/'.$user['id']])
                                                @include('modals.activate', ['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'type' => 'User', 'action' => '/user/activate/'.$user['id']])
                                                @include('modals.activate', ['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'type' => 'User', 'action' => '/user/activate/'.$user['id']])
                                                @include('modals.resetPassword',['id' => $user['id'], 'name' => $user['firstName'] . " " . $user['lastName'], 'type' => 'User', 'action' => '/user/reset/'.$user['id']])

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
                    url:'/invites/sendMany', // change to deactivate categories url
                    data:{id:sData},
                    success:function(data){
                        alert("Users Deactivated");
                        console.log(data.success);
                    }
                });
            })

            $('#bulkDeleteBtn').on('click', function () {
                const checkboxes = document.querySelectorAll('input[name="user_ids[]"]:checked');
                const userIds = Array.from(checkboxes).map(cb => cb.value);

                if (userIds.length === 0) {
                    alert('Please select at least one user to delete.');
                    return;
                }

                if (!confirm('Are you sure you want to delete the selected users?')) return;

                $.ajax({
                    type: 'DELETE',
                    url: '/api/user/superadmin/bulk-delete',
                    data: JSON.stringify({ user_ids: userIds }),
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function (data) {
                        alert('Users deleted successfully');
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        console.error(error);
                        alert('An error occurred while deleting users.');
                    }
                });
            });

            document.getElementById('selectAll').addEventListener('click', function () {
                const checkboxes = document.querySelectorAll('input[name="user_ids[]"]');
                checkboxes.forEach(checkbox => checkbox.checked = this.checked);
            });
        </script>
@endsection