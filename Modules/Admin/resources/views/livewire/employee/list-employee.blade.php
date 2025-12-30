{{-- <div class="row">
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
        {{-- <x-table.datatable
            edit="/admin/role-permissions/users/"
            id_key="user.id"
            :delete="true"
            :columns="$columns"
            :data="$data"/> --}}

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
                                    @foreach ($data as $employee)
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
                                            @if (auth()->guard('admin')->user()->hasRole('Super Admin') ||
                                                    auth()->guard('admin')->user()->hasRole('Admin') ||
                                                    auth()->guard('admin')->user()->hasRole('Super-admin'))
                                                <td>
                                                    <input type="hidden" id="employee_{{ $employee->id }}_name"
                                                        value="{{ $employee->name }}">
                                                    <input type="hidden"
                                                        id="employee_{{ $employee->id }}_deactivate_action"
                                                        value="{{ route('admin.employees.deactivate', ['id' => $employee->id]) }}">
                                                    <input type="hidden"
                                                        id="employee_{{ $employee->id }}_activate_action"
                                                        value="{{ route('admin.employees.activate', ['id' => $employee->id]) }}">
                                                    <input type="hidden"
                                                        id="employee_{{ $employee->id }}_reset_action"
                                                        value="{{ route('admin.employees.reset', $employee->id) }}">
                                                    <input type="hidden"
                                                        id="employee_{{ $employee->id }}_delete_action"
                                                        value="{{ route('admin.employees.destroy', ['id' => $employee->id]) }}">
                                                    <input type="hidden" id="employee_{{ $employee->id }}_type"
                                                        value="User">
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('admin.employees.edit', $employee->id) }}"
                                                            type="button" class="mr-2"><i
                                                                class="fas fa-edit text-primary font-16"
                                                                title="Edit Employee"></i></a>
                                                    </div>
                                                    @if ($employee->status)
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal"
                                                                onclick="deactivateEmployee({{ $employee->id }})"
                                                                data-target="#deactivateModal" type="button"
                                                                class="mr-2"><i
                                                                    class="fas fa-lock text-warning font-16"
                                                                    title="Deactivate Employee"></i></a>
                                                        </div>
                                                    @else
                                                        <div class="btn-group" role="group">
                                                            <a href="#" data-toggle="modal"
                                                                onclick="activateEmployee({{ $employee->id }})"
                                                                data-target="#activateModal{{ $employee->id }}"
                                                                type="button" class="mr-2"><i
                                                                    class="fas fa-lock-open text-success font-16"
                                                                    title="Activate Employee"></i></a>
                                                        </div>
                                                    @endif
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal"
                                                            onclick="resetEmployee({{ $employee->id }})"
                                                            data-target="#resetModal" type="button" class="mr-2"><i
                                                                class="fas fa-key text-info font-16"
                                                                title="Reset Employee"></i></a>
                                                    </div>
                                                    <div class="btn-group" role="group">
                                                        <a href="#" data-toggle="modal"
                                                            onclick="deleteEmployee({{ $employee->id }})"
                                                            data-target="#deleteModal" type="button" class="mr-2"><i
                                                                class="fas fa-trash text-danger font-16"
                                                                title="Delete Employee"></i></a>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr><!--end tr-->
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <!-- Showing Results Info -->
                                <div>
                                    <span class="text-muted">Showing {{ $data->firstItem() }} to
                                        {{ $data->lastItem() }} of {{ $data->total() }} results</span>
                                </div>
                                <!-- Pagination and Per Page Controls -->
                                <div class="d-flex align-items-center gap-3">
                                    <!-- Per Page Dropdown -->
                                    <div class="d-flex align-items-center gap-2">
                                        <label for="perPage" class="mb-0 text-muted" style="white-space: nowrap;">Per
                                            page:</label>
                                        <select wire:model.live="perPage" id="perPage"
                                            class="form-control form-control-sm" style="width: auto;">
                                            <option value="5">5</option>
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                    <!-- Pagination Arrows -->
                                    <nav>
                                        <ul class="pagination mb-0" style="gap: 10px;">
                                            <li>
                                                <a href="#" wire:click.prevent="setPage(1)" class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &laquo;
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" wire:click.prevent="previousPage" class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &lsaquo;
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#" wire:click.prevent="nextPage" class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &rsaquo;
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#"
                                                    wire:click.prevent="setPage({{ $data->lastPage() }})"
                                                    class="text-gray"
                                                    style="font-size: 1.8rem; text-decoration: none; font-weight: 300;">
                                                    &raquo;
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                            {{-- @include('modals.activate', ['id' => $employee->id, 'name' => $employee->name, 'type' => 'User', 'action' => route('admin.employees.activate', ['id' => $employee->id])]) --}}
                            @include('modals.deactivateCustom')
                            @include('modals.activateCustom')
                            @include('modals.deleteCustom')
                            @include('modals.resetPasswordCustom')
                            {{-- @include('modals.deactivateMany', ['type' => 'Users'])
                            @include('modals.delete',['id' => $employee->id, 'name' => $employee->name, 'type' => 'User', 'action' => route('admin.employees.destroy', ['id' => $employee->id])])
                            @include('modals.resetPassword', ['id' => $employee->id, 'name' => $employee->name, 'action' => '/user/reset/'.$employee->id]) --}}
                        </div>
                    </div><!--end card-body-->
                </div><!--end card-->
            </div> <!--end col-->
        </div><!--end row-->
    </div>
</div>
