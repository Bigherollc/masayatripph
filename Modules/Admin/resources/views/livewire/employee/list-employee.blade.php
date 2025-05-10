{{--<div class="row">
    <div class="col-md-4 col-12">
        <div class="form-group">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-12">
        <x-table.datatable
            edit="/admin/employees/"
            id_key="employee.id"
            :delete="true"
            :columns="$columns"
            :data="$data"/>

    </div>
</div>
--}}

<div class="row">
    <div class="col-md-4 col-12">
        <div class="form-group">
            <input placeholder="Search" wire:model.live.debounce.300ms="search" class="form-control">
        </div>
    </div>
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert" wire:poll.3s>
                {{ session('success') }}
            </div>
        @endif
    </div>
    <div class="col-12">
        {{--<x-table.datatable
            edit="/admin/role-permissions/users/"
            id_key="user.id"
            :delete="true"
            :columns="$columns"
            :data="$data"/>--}}

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive dash-social">
                            <table id="usersTable" class="table">
                                <thead class="thead-light">
                                <tr>
                                    <th>Employee ID</th>
                                    <th>Name</th>
                                    <th>Email</th>  
                                    <th>Mobile No</th>  
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created At</th> 
                                    <th>Actions</th>
                                </tr><!--end tr-->
                                </thead>
                                <tbody>
                                    @foreach($data as $employee)
                                        <tr>
                                            <td>{{ $employee->employee_id }}</td>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->email }}</td>
                                            <td>{{ $employee->mobile_number }}</td>
                                            <td>{{ $employee->role_name }}</td>
                                            <td>
                                                @if ($employee->status == 1)
                                                  <span style="color: green">Activated</span>
                                                @else
                                                  <span style="color: red">Deactivated</span>
                                                @endif
                                            </td>
                                            <td>{{ date('F j, Y g:i a ', strtotime($employee->created_at)) }}</td>
                                            @if(auth()->user()->userType->userPermission[0]->userUpdate==1 || auth()->user()->userType->userPermission[0]->userDelete==1 )
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.employees.edit', $employee->id) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit Employee"></i></a>
                                                </div>
                                                @if($employee->status)
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" data-target="#deactivateModal{{$employee->id}}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate Employee"></i></a>
                                                    </div>
                                                @else  
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" data-target="#activateModal{{$employee->id}}" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate Employee"></i></a>
                                                    </div>
                                                @endif
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#resetModal{{$employee->id}}" type="button" class="mr-2"><i class="fas fa-key text-info font-16" title="Reset Employee"></i></a>
                                                </div>
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#deleteModal{{$employee->id}}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete Employee"></i></a>
                                                </div>
                                            </td>
                                            @endif
                                        </tr><!--end tr-->
                                        @include('modals.activate', ['id' => $employee->id, 'name' => $employee->name, 'type' => 'User', 'action' => route('admin.employees.activate', ['id' => $employee->id])])

                                        @include('modals.deactivate',['id' => $employee->id, 'name' => $employee->name, 'type' => 'User', 'action' => route('admin.employees.deactivate', ['id' => $employee->id])])

                                        @include('modals.deactivateMany', ['type' => 'Users'])

                                        @include('modals.delete',['id' => $employee->id, 'name' => $employee->name, 'type' => 'User', 'action' => route('admin.employees.destroy', ['employee' => $employee->id])])

                                        @include('modals.resetPassword', ['id' => $employee->id, 'name' => $employee->name, 'action' => '/user/reset/'.$employee->id])   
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

