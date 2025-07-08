<div>
    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header with Statistics -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1>Restaurant Personnel Management</h1>
                </div>
            </div>
        </div>
    </div>

    <!-- View Mode Tabs -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <!-- View Mode Tabs -->
                <div class="col-md-12 mb-3">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <button wire:click="setViewMode('all')" 
                                    class="nav-link @if($viewMode === 'all') active @endif">
                                <i class="fas fa-users"></i> All Personnel
                            </button>
                        </li>
                        <li class="nav-item">
                            <button wire:click="setViewMode('managers')" 
                                    class="nav-link @if($viewMode === 'managers') active @endif">
                                <i class="fas fa-user-tie"></i> Managers Only
                            </button>
                        </li>
                        <li class="nav-item">
                            <button wire:click="setViewMode('staff')" 
                                    class="nav-link @if($viewMode === 'staff') active @endif">
                                <i class="fas fa-user"></i> Staff Only
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Filters -->
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input wire:model.live="search" type="text" class="form-control" id="search" 
                           placeholder="Search users or restaurants...">
                </div>
                
                @if($viewMode === 'all')
                <div class="col-md-2">
                    <label for="filterRole" class="form-label">Role</label>
                    <select wire:model.live="filterRole" class="form-control" id="filterRole">
                        <option value="">All Roles</option>
                        <option value="manager">Manager</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                @endif

                <div class="col-md-2">
                    <label for="filterStatus" class="form-label">Status</label>
                    <select wire:model.live="filterStatus" class="form-control" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                @if($isAdmin)
                <!-- Additional filters for admin users only -->
                <div class="col-md-2">
                    <label for="filterRestaurant" class="form-label">Restaurant</label>
                    <select wire:model.live="filterRestaurant" class="form-control" id="filterRestaurant">
                        <option value="">All Restaurants</option>
                        @foreach($restaurants as $restaurant)
                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Personnel Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Personnel List</h5>
            <button wire:click="openCreateModal" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Create New Staff
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">User</th>
                            @if($isAdmin)
                            <th class="border-0">Restaurant</th>
                            @endif
                            <th class="border-0">Role</th>
                            <th class="border-0">Joined Date</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Primary</th>
                            <th class="border-0">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($personnel as $person)
                            <tr style="border-bottom: 1px solid #dee2e6;">
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <div class="fw-bold">{{ $person->user->firstName }} {{ $person->user->lastName }}</div>
                                        </div>
                                    </div>
                                </td>
                                @if($isAdmin)
                                <td class="py-3">
                                    <span class="text-dark">{{ $person->restaurant->name ?? 'N/A' }}</span>
                                </td>
                                @endif
                                <td class="py-3">
                                    @if($person->role === 'manager')
                                        <span class="badge bg-primary text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Manager</span>
                                    @elseif($person->role === 'staff')
                                        <span class="badge bg-info text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Staff</span>
                                    @else
                                        <span class="badge bg-danger text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">{{ ucfirst($person->role) }}</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="text-muted">{{ $person->joined_date->format('M j, Y') }}</span>
                                </td>
                                <td class="py-3">
                                    @if($person->is_active)
                                        <span class="badge bg-success text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Active</span>
                                    @else
                                        <span class="badge bg-danger text-white fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem;">Inactive</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($person->is_primary)
                                        <span class="badge bg-warning text-dark fw-bold" style="font-size: 0.85rem; padding: 0.5rem 0.75rem; background-color: #ffc107 !important;">Primary</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <div class="d-flex gap-2 align-items-center">
                                        <button wire:click="openEditModal({{ $person->id }})" 
                                                class="btn btn-sm text-primary border-0 p-2" title="Edit">
                                            <i class="fas fa-edit" style="font-size: 1.1rem;"></i>
                                        </button>
                                        
                                        <button wire:click="toggleStatus({{ $person->id }})" 
                                                class="btn btn-sm text-{{ $person->is_active ? 'warning' : 'success' }} border-0 p-2" 
                                                title="{{ $person->is_active ? 'Deactivate' : 'Activate' }}">
                                            <i class="fas fa-{{ $person->is_active ? 'ban' : 'check' }}" style="font-size: 1.1rem;"></i>
                                        </button>
                                        
                                        <button wire:click="openDeleteModal({{ $person->id }})" 
                                                class="btn btn-sm text-danger border-0 p-2" title="Remove">
                                            <i class="fas fa-trash" style="font-size: 1.1rem;"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdmin ? '8' : '6' }}" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3 text-light"></i>
                                        <p class="mb-0">No personnel found for the selected criteria.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $personnel->links() }}
            </div>
        </div>
    </div>

    <!-- Create New Staff Modal -->
    <div class="modal fade @if($showCreateModal) show @endif" tabindex="-1" style="display: @if($showCreateModal) block @else none @endif;" wire:click.self="closeCreateModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Staff</h5>
                    <button type="button" class="btn-close" wire:click="closeCreateModal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form wire:submit.prevent="store">
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- New Staff Creation Fields -->
                            <div class="col-md-6">
                                <label for="firstName" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input wire:model="firstName" type="text" class="form-control @error('firstName') is-invalid @enderror" id="firstName" placeholder="Enter first name">
                                @error('firstName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input wire:model="lastName" type="text" class="form-control @error('lastName') is-invalid @enderror" id="lastName" placeholder="Enter last name">
                                @error('lastName') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-12">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input wire:model="email" type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Enter email address">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                <input wire:model="password" type="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Enter password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                <input wire:model="password_confirmation" type="password" class="form-control" id="password_confirmation" placeholder="Confirm password">
                            </div>

                            <!-- Assignment Fields -->
                            @if($isAdmin)
                            <div class="col-md-6 mb-3">
                                <label for="restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control @error('restaurant_id') is-invalid @enderror" id="restaurant_id">
                                    <option value="">Select Restaurant</option>
                                    @foreach($restaurants as $restaurant)
                                        <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                    @endforeach
                                </select>
                                @error('restaurant_id') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                            @else
                            <!-- For partner users, show select with only their assigned restaurants -->
                            <div class="col-md-6 mb-3">
                                <label for="restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control @error('restaurant_id') is-invalid @enderror" id="restaurant_id">
                                    @if($restaurants->count() > 0)
                                        @foreach($restaurants as $restaurant)
                                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="">No Restaurant Assigned</option>
                                    @endif
                                </select>
                                @if($restaurants->count() > 0)
                                    <small class="text-muted">You can only assign staff to restaurants you manage.</small>
                                @else
                                    <small class="text-danger">You are not assigned to any restaurant.</small>
                                @endif
                                @error('restaurant_id') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                            @endif
                                <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select wire:model="role" class="form-control @error('role') is-invalid @enderror" id="role">
                                    <option value="staff">Staff</option>
                                    <option value="manager">Manager</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-3">Additional Settings</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_active" class="form-check-input" type="checkbox" id="is_active">
                                                    <label class="form-check-label" for="is_active">Active Status</label>
                                                </div>
                                            </div>
                                            @if($role === 'manager')
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_primary" class="form-check-input" type="checkbox" id="is_primary">
                                                    <label class="form-check-label" for="is_primary">Primary Manager</label>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeCreateModal">Cancel</button>
                        <button type="submit" class="btn btn-success">Create Staff</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade @if($showEditModal) show @endif" tabindex="-1" style="display: @if($showEditModal) block @else none @endif;" wire:click.self="closeEditModal">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Personnel Assignment</h5>
                    <button type="button" class="btn-close" wire:click="closeEditModal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <form wire:submit.prevent="update">
                    <div class="modal-body">
                        <div class="row g-3">
                            @if($isAdmin)
                            <div class="col-md-6 mb-3">
                                <label for="edit_restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control @error('restaurant_id') is-invalid @enderror" id="edit_restaurant_id">
                                    <option value="">Select Restaurant</option>
                                    @foreach($restaurants as $restaurant)
                                        <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                    @endforeach
                                </select>
                                @error('restaurant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                            @else
                            <!-- For partner users, show select with only their assigned restaurants -->
                            <div class="col-md-6 mb-3">
                                <label for="edit_restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select wire:model="restaurant_id" class="form-control @error('restaurant_id') is-invalid @enderror" id="edit_restaurant_id">
                                    @if($restaurants->count() > 0)
                                        @foreach($restaurants as $restaurant)
                                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                        @endforeach
                                    @else
                                        <option value="">No Restaurant Assigned</option>
                                    @endif
                                </select>
                                @if($restaurants->count() > 0)
                                    <small class="text-muted">You can only assign staff to restaurants you manage.</small>
                                @else
                                    <small class="text-danger">You are not assigned to any restaurant.</small>
                                @endif
                                @error('restaurant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                            @endif
                                <label for="edit_role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select wire:model="role" class="form-control @error('role') is-invalid @enderror" id="edit_role">
                                    <option value="staff">Staff</option>
                                    <option value="manager">Manager</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body py-3">
                                        <h6 class="card-title mb-3">Additional Settings</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_active" class="form-check-input" type="checkbox" id="edit_is_active">
                                                    <label class="form-check-label" for="edit_is_active">Active Status</label>
                                                </div>
                                            </div>
                                            @if($role === 'manager')
                                            <div class="col-md-6">
                                                <div class="form-check form-switch">
                                                    <input wire:model="is_primary" class="form-check-input" type="checkbox" id="edit_is_primary">
                                                    <label class="form-check-label" for="edit_is_primary">Primary Manager</label>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeEditModal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Assignment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade @if($showDeleteModal) show @endif" tabindex="-1" style="display: @if($showDeleteModal) block @else none @endif;" wire:click.self="closeDeleteModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Removal</h5>
                    <button type="button" class="btn-close" wire:click="closeDeleteModal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove this personnel assignment? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeDeleteModal">Cancel</button>
                    <button type="button" class="btn btn-danger" wire:click="delete">Remove Assignment</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Backdrop -->
    @if($showCreateModal || $showEditModal || $showDeleteModal)
        <div class="modal-backdrop fade show"></div>
    @endif

    <!-- JavaScript for form reset -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('form-reset', () => {
                // Force clear all form inputs
                document.querySelectorAll('#firstName, #lastName, #email, #password, #password_confirmation').forEach(input => {
                    input.value = '';
                });
            });
            
            Livewire.on('refresh-page', () => {
                // Refresh the page to update navigation counts
                setTimeout(() => {
                    window.location.reload();
                }, 1000); // Small delay to show success message first
            });
        });
    </script>
</div>


