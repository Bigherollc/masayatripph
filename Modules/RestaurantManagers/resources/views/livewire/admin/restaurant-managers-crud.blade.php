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

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Restaurant Managers</h1>
            <small class="text-muted">
                <i class="fas fa-bolt text-warning"></i> Livewire CRUD Interface
                | <a href="{{ route('admin.restaurant-managers.index') }}" class="text-decoration-none">
                    Traditional Version
                </a>
                | <a href="{{ route('admin.restaurant-personnel') }}" class="text-decoration-none">
                    <i class="fas fa-users text-success"></i> Unified Personnel Manager
                </a>
            </small>
        </div>
        <button wire:click="openCreateModal" class="btn btn-primary">
            <i class="fas fa-plus"></i> Assign New Manager
        </button>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <input wire:model.live="search" type="text" class="form-control" id="search" 
                           placeholder="Search users or restaurants...">
                </div>
                <div class="col-md-2">
                    <label for="filterRole" class="form-label">Role</label>
                    <select wire:model.live="filterRole" class="form-select" id="filterRole">
                        <option value="">All Roles</option>
                        <option value="owner">Owner</option>
                        <option value="manager">Manager</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filterStatus" class="form-label">Status</label>
                    <select wire:model.live="filterStatus" class="form-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                @if($isAdmin)
                <div class="col-md-2">
                    <label for="filterRestaurant" class="form-label">Restaurant</label>
                    <select wire:model.live="filterRestaurant" class="form-select" id="filterRestaurant">
                        <option value="">All Restaurants</option>
                        @foreach($restaurants as $restaurant)
                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-2 d-flex align-items-end">
                    <button wire:click="$set('search', ''); $set('filterRole', ''); $set('filterStatus', ''); $set('filterRestaurant', '')" 
                            class="btn btn-outline-secondary">
                        Clear Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            @if($isAdmin)
                                <th>Restaurant</th>
                            @endif
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th>Status</th>
                            <th>Primary</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($managers as $manager)
                            <tr>
                                <td>
                                    <div>
                                        <strong>{{ $manager->user->firstName }} {{ $manager->user->lastName }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $manager->user->email }}</small>
                                    </div>
                                </td>
                                @if($isAdmin)
                                    <td>{{ $manager->restaurant->name ?? 'N/A' }}</td>
                                @endif
                                <td>
                                    <span class="badge bg-{{ $manager->role === 'owner' ? 'danger' : ($manager->role === 'manager' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst($manager->role) }}
                                    </span>
                                </td>
                                <td>{{ $manager->joined_date->format('M j, Y') }}</td>
                                <td>
                                    <button wire:click="toggleStatus({{ $manager->id }})" 
                                            class="btn btn-sm btn-outline-{{ $manager->is_active ? 'success' : 'danger' }}">
                                        {{ $manager->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </td>
                                <td>
                                    @if($manager->is_primary)
                                        <i class="fas fa-star text-warning"></i> Primary
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button wire:click="openEditModal({{ $manager->id }})" 
                                                class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button wire:click="openDeleteModal({{ $manager->id }})" 
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <p>No restaurant managers found.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $managers->links() }}
            </div>
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade @if($showCreateModal) show @endif" tabindex="-1" style="display: @if($showCreateModal) block @else none @endif;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign New Manager</h5>
                    <button type="button" class="btn-close" wire:click="closeCreateModal"></button>
                </div>
                <form wire:submit.prevent="store">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="create_user_id" class="form-label">User <span class="text-danger">*</span></label>
                                <select wire:model="user_id" class="form-select @error('user_id') is-invalid @enderror" id="create_user_id">
                                    <option value="">Select User</option>
                                    @foreach($availableUsers as $user)
                                        <option value="{{ $user->id }}">{{ $user->firstName }} {{ $user->lastName }} ({{ $user->email }})</option>
                                    @endforeach
                                </select>
                                @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="create_restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                @if($isPartner)
                                    @if($restaurants->count() > 0)
                                        <input type="text" class="form-control" value="{{ $restaurants->first()->name }}" readonly>
                                        <input type="hidden" wire:model="restaurant_id" value="{{ $restaurants->first()->id }}">
                                        <small class="form-text text-muted">You can only assign managers to your own restaurant.</small>
                                    @else
                                        <input type="text" class="form-control" value="No restaurant assigned" readonly>
                                        <small class="form-text text-danger">You are not assigned to any restaurant.</small>
                                    @endif
                                @else
                                    <select wire:model="restaurant_id" class="form-select @error('restaurant_id') is-invalid @enderror" id="create_restaurant_id">
                                        <option value="">Select Restaurant</option>
                                        @foreach($restaurants as $restaurant)
                                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                @error('restaurant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="create_role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select wire:model="role" class="form-select @error('role') is-invalid @enderror" id="create_role">
                                    <option value="staff">Staff</option>
                                    <option value="manager">Manager</option>
                                    <option value="owner">Owner</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <div class="mt-4">
                                    <div class="form-check">
                                        <input wire:model="is_active" class="form-check-input" type="checkbox" id="create_is_active">
                                        <label class="form-check-label" for="create_is_active">
                                            Active
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input wire:model="is_primary" class="form-check-input" type="checkbox" id="create_is_primary">
                                        <label class="form-check-label" for="create_is_primary">
                                            Primary Manager
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeCreateModal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Assign Manager</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade @if($showEditModal) show @endif" tabindex="-1" style="display: @if($showEditModal) block @else none @endif;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Manager</h5>
                    <button type="button" class="btn-close" wire:click="closeEditModal"></button>
                </div>
                <form wire:submit.prevent="update">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_restaurant_id" class="form-label">Restaurant <span class="text-danger">*</span></label>
                                @if($isPartner)
                                    @if($restaurants->count() > 0)
                                        <input type="text" class="form-control" value="{{ $restaurants->first()->name }}" readonly>
                                        <input type="hidden" wire:model="restaurant_id" value="{{ $restaurants->first()->id }}">
                                        <small class="form-text text-muted">You can only assign managers to your own restaurant.</small>
                                    @else
                                        <input type="text" class="form-control" value="No restaurant assigned" readonly>
                                        <small class="form-text text-danger">You are not assigned to any restaurant.</small>
                                    @endif
                                @else
                                    <select wire:model="restaurant_id" class="form-select @error('restaurant_id') is-invalid @enderror" id="edit_restaurant_id">
                                        <option value="">Select Restaurant</option>
                                        @foreach($restaurants as $restaurant)
                                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                        @endforeach
                                    </select>
                                @endif
                                @error('restaurant_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="edit_role" class="form-label">Role <span class="text-danger">*</span></label>
                                <select wire:model="role" class="form-select @error('role') is-invalid @enderror" id="edit_role">
                                    <option value="staff">Staff</option>
                                    <option value="manager">Manager</option>
                                    <option value="owner">Owner</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input wire:model="is_active" class="form-check-input" type="checkbox" id="edit_is_active">
                                    <label class="form-check-label" for="edit_is_active">
                                        Active
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input wire:model="is_primary" class="form-check-input" type="checkbox" id="edit_is_primary">
                                    <label class="form-check-label" for="edit_is_primary">
                                        Primary Manager
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closeEditModal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Manager</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade @if($showDeleteModal) show @endif" tabindex="-1" style="display: @if($showDeleteModal) block @else none @endif;">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Deletion</h5>
                    <button type="button" class="btn-close" wire:click="closeDeleteModal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove this manager assignment? This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeDeleteModal">Cancel</button>
                    <button type="button" class="btn btn-danger" wire:click="delete">Remove Manager</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Backdrop -->
    @if($showCreateModal || $showEditModal || $showDeleteModal)
        <div class="modal-backdrop fade show"></div>
    @endif
</div>

@push('styles')
<style>
    .modal {
        z-index: 1055;
    }
    .modal-backdrop {
        z-index: 1050;
    }
</style>
@endpush
