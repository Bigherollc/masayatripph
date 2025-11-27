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
                                    <th>ID</th>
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
                                    @foreach($data as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->mobileNumber }}</td>
                                            <td>{{ $user->role_names }}</td>
                                            <td>
                                                @if ($user->status == 1)
                                                  <span style="color: green">Activated</span>
                                                @else
                                                  <span style="color: red">Deactivated</span>
                                                @endif
                                            </td>
                                            <td>{{ date('F j, Y g:i a ', strtotime($user->created_at)) }}</td>
                                            @if(auth()->user()->userType->userPermission[0]->userUpdate==1 || auth()->user()->userType->userPermission[0]->userDelete==1 )
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('role-permissions.users.edit', $user->id) }}" type="button" class="mr-2"><i class="fas fa-edit text-primary font-16" title="Edit User"></i></a>
                                                </div>
                                                @if($user->status)
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" data-target="#deactivateModal{{$user->id}}" type="button" class="mr-2"><i class="fas fa-lock text-warning font-16" title="Deactivate User"></i></a>
                                                    </div>
                                                @else  
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal" data-target="#activateModal{{$user->id}}" type="button" class="mr-2"><i class="fas fa-lock-open text-success font-16" title="Activate User"></i></a>
                                                    </div>
                                                @endif
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#resetModal{{$user->id}}" type="button" class="mr-2"><i class="fas fa-key text-info font-16" title="Reset User"></i></a>
                                                </div>
                                                <div class="btn-group" role="group">
                                                    <a href="#" data-toggle="modal" data-target="#deleteModal{{$user->id}}" type="button" class="mr-2"><i class="fas fa-trash text-danger font-16" title="Delete User"></i></a>
                                                </div>
                                            </td>
                                            @endif
                                        </tr><!--end tr-->
                                        @include('modals.activate', ['id' => $user->id, 'name' => $user->name, 'type' => 'User', 'action' => '/user/activate/'.$user->id])

                                        @include('modals.deactivate',['id' => $user->id, 'name' => $user->name, 'type' => 'User', 'action' => '/user/deactivate/'.$user->id])

                                        @include('modals.deactivateMany', ['type' => 'Users'])

                                        @include('modals.delete',['id' => $user->id, 'name' => $user->name, 'type' => 'User', 'action' => '/user/delete/'.$user->id])

                                        @include('modals.resetPassword', ['id' => $user->id, 'name' => $user->name, 'action' => '/user/reset/'.$user->id])   
                                    @endforeach
                                </tbody>
                            </table>                    
                        </div>                                         
                    </div><!--end card-body--> 
                </div><!--end card--> 
            </div> <!--end col-->                               
        </div><!--end row--> 
    </div>
    <div class="col-12 d-flex justify-content-between align-items-center mt-3">
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted">Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} results</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per page:</label>
                <select id="perPage" class="form-control form-control-sm" wire:model.live="perPage" style="width: auto;">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="20">20</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
            </div>
            {{ $data->links('livewire::bootstrap') }}
        </div>
    </div>
</div>
