<?php

namespace Modules\RestaurantManagers\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\RestaurantManagers\Models\RestaurantManager;
use Modules\Dining\Models\Restaurant;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class RestaurantPersonnelManager extends Component
{
    use WithPagination;

    // Component state
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    
    // Form properties
    public $selectedManagerId;
    public $restaurant_id;
    public $role = 'staff';
    public $is_active = true;
    public $is_primary = false;
    
    // Form properties for new staff creation
    public $firstName;
    public $lastName;
    public $email;
    public $password;
    public $password_confirmation;
    
    // Search and filter properties
    public $search = '';
    public $filterRole = '';
    public $filterStatus = '';
    public $filterRestaurant = '';

    // View mode
    public $viewMode = 'all'; // 'all', 'managers', 'staff'

    protected $queryString = [
        'search' => ['except' => ''],
        'filterRole' => ['except' => ''],
        'filterStatus' => ['except' => ''],
        'filterRestaurant' => ['except' => ''],
        'viewMode' => ['except' => 'all'],
    ];

    public function rules()
    {
        $isPartner = Auth::guard('partner')->check();
        
        $rules = [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:owner,manager,staff',
            'is_active' => 'boolean',
            'is_primary' => 'boolean',
        ];
        
        // For admin users, restaurant_id is required and can be any valid restaurant
        // For partner users, restaurant_id validation is handled in store() method
        if (Auth::guard('admin')->check()) {
            $rules['restaurant_id'] = 'required|exists:restaurant,id';
        }
        
        return $rules;
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedFilterRole()
    {
        $this->resetPage();
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedFilterRestaurant()
    {
        $this->resetPage();
    }

    public function updatedViewMode()
    {
        $this->resetPage();
        $this->filterRole = $this->getViewModeFilter();
    }

    private function getViewModeFilter()
    {
        return match($this->viewMode) {
            'managers' => 'manager',
            'staff' => 'staff',
            default => ''
        };
    }

    public function setViewMode($mode)
    {
        $this->viewMode = $mode;
        $this->filterRole = $this->getViewModeFilter();
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        
        // For partner users, automatically set their restaurant
        if (Auth::guard('partner')->check()) {
            $currentUser = Auth::guard('partner')->user();
            // Get the first active restaurant assigned to the current user (many-to-many)
            $restaurantModel = $currentUser->restaurants()->where('is_active', true)->first();
            if ($restaurantModel) {
                $this->restaurant_id = $restaurantModel->id;
            }
        }
        
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function openEditModal($managerId)
    {
        $manager = RestaurantManager::find($managerId);
        if ($manager) {
            $this->selectedManagerId = $manager->id;
            $this->firstName = $manager->firstName;
            $this->lastName = $manager->lastName;
            $this->email = $manager->email;
            $this->restaurant_id = $manager->restaurant_id;
            $this->role = $manager->role;
            $this->is_active = $manager->is_active;
            $this->is_primary = $manager->is_primary;
            $this->showEditModal = true;
        }
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->resetForm();
        $this->resetValidation();
    }

    public function openDeleteModal($managerId)
    {
        $this->selectedManagerId = $managerId;
        $this->showDeleteModal = true;
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->selectedManagerId = null;
    }

    public function store()
    {
        // For partner users, automatically set the restaurant_id to their own restaurant (many-to-many)
        $isPartner = Auth::guard('partner')->check();
        if ($isPartner) {
            $currentUser = Auth::guard('partner')->user();
            $restaurantModel = $currentUser->restaurants()->where('is_active', true)->first();
            if ($restaurantModel) {
                $this->restaurant_id = $restaurantModel->id;
            } else {
                session()->flash('error', 'You are not assigned to any restaurant.');
                return;
            }
        }

        $this->validate();

        // Create new restaurant manager directly
        $manager = RestaurantManager::create([
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'joined_date' => now(),
            'is_active' => $this->is_active,
            'is_primary' => $this->is_primary,
        ]);

        // Attach the restaurant to the manager (many-to-many)
        $manager->restaurants()->attach($this->restaurant_id);

        // Assign role based on personnel role
        $roleName = $this->role === 'manager' ? 'Restaurant Manager' : 'Restaurant Staff';
        $role = Role::where('name', $roleName)
            ->where('guard_name', 'partner')
            ->first();
        if ($role) {
            $manager->assignRole($role);
        }

        $roleLabel = ucfirst($this->role);
        session()->flash('success', "{$roleLabel} created and assigned successfully!");
        
        // Reset form and validation before closing modal
        $this->resetForm();
        $this->resetValidation();
        
        $this->closeCreateModal();
        $this->resetPage();
    }

    public function update()
    {
        // Validate based on user type
        $isPartner = Auth::guard('partner')->check();
        
        if ($isPartner) {
            // For partner users, ensure they can only assign to their own restaurant
            $currentUser = Auth::guard('partner')->user();
            
            if ($currentUser && $currentUser->restaurant_id) {
                $this->restaurant_id = $currentUser->restaurant_id;
            } else {
                session()->flash('error', 'You are not assigned to any restaurant.');
                return;
            }
            
            $this->validate([
                'firstName' => 'required|string|max:255',
                'lastName' => 'required|string|max:255',
                'email' => 'required|email|unique:restaurant_managers,email,' . $this->selectedManagerId,
                'role' => 'required|in:owner,manager,staff',
                'is_active' => 'boolean',
                'is_primary' => 'boolean',
            ]);
        } else {
            // Admin validation
            $this->validate([
                'firstName' => 'required|string|max:255',
                'lastName' => 'required|string|max:255',
                'email' => 'required|email|unique:restaurant_managers,email,' . $this->selectedManagerId,
                'restaurant_id' => 'required|exists:restaurant,id',
                'role' => 'required|in:owner,manager,staff',
                'is_active' => 'boolean',
                'is_primary' => 'boolean',
            ]);
        }

        $manager = RestaurantManager::find($this->selectedManagerId);
        if (!$manager) {
            session()->flash('error', 'Personnel record not found.');
            return;
        }

        // If setting as primary, remove primary status from other managers of the same restaurant
        if ($this->is_primary && !$manager->is_primary) {
            RestaurantManager::where('restaurant_id', $this->restaurant_id)
                ->where('id', '!=', $this->selectedManagerId)
                ->update(['is_primary' => false]);
        }

        $manager->update([
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'role' => $this->role,
            'is_active' => $this->is_active,
            'is_primary' => $this->is_primary,
        ]);

        // Sync the restaurant assignment (many-to-many)
        $manager->restaurants()->sync([$this->restaurant_id]);
        session()->flash('success', 'Personnel updated successfully!');
        $this->closeEditModal();
    }

    public function delete()
    {
        $manager = RestaurantManager::find($this->selectedManagerId);

        if ($manager) {
            $role = ucfirst($manager->role);
            $manager->delete();
            session()->flash('success', "{$role} removed successfully!");
        } else {
            session()->flash('error', 'Personnel record not found.');
        }

        $this->closeDeleteModal();
        $this->resetPage();
    }

    public function toggleStatus($managerId)
    {
        $manager = RestaurantManager::find($managerId);
        if ($manager) {
            $newStatus = !$manager->is_active;
            
            // Update the RestaurantManager status
            $manager->update(['is_active' => $newStatus]);
            
            $status = $newStatus ? 'activated' : 'deactivated';
            session()->flash('success', "Personnel {$status} successfully!");
            
            // Dispatch event to refresh the page so navigation count updates
            $this->dispatch('refresh-page');
        }
    }

    public function promoteToManager($managerId)
    {
        $manager = RestaurantManager::find($managerId);
        if ($manager && $manager->role === 'staff') {
            $manager->update(['role' => 'manager']);
            session()->flash('success', 'Staff promoted to Manager successfully!');
        }
    }

    public function demoteToStaff($managerId)
    {
        $manager = RestaurantManager::find($managerId);
        if ($manager && $manager->role === 'manager') {
            $manager->update(['role' => 'staff', 'is_primary' => false]);
            session()->flash('success', 'Manager demoted to Staff successfully!');
        }
    }

    private function resetForm()
    {
        // Reset assignment fields
        $this->selectedManagerId = null;
        $this->restaurant_id = null;
        $this->role = 'staff';
        $this->is_active = true;
        $this->is_primary = false;
        
        // Reset user creation fields explicitly
        $this->firstName = null;
        $this->lastName = null;
        $this->email = null;
        $this->password = null;
        $this->password_confirmation = null;
        
        // Force Livewire to update the form
        $this->dispatch('form-reset');
    }

    public function render()
    {
        $query = RestaurantManager::with(['restaurants']);

        // Apply authorization-based filtering
        $isAdmin = Auth::guard('admin')->check();
        $isPartner = Auth::guard('partner')->check();
        
        // Apply data filtering based on user type
        if (!$isAdmin && $isPartner) {
            // Partner users (restaurant managers) can only see personnel from their assigned restaurants
            $currentUser = Auth::guard('partner')->user();
            if ($currentUser) {
                $restaurantIds = $currentUser->restaurants()->pluck('restaurant.id')->toArray();
                if (!empty($restaurantIds)) {
                    $query->whereHas('restaurants', function ($q) use ($restaurantIds) {
                        $q->whereIn('restaurant_manager_restaurant.restaurant_id', $restaurantIds);
                    });
                } else {
                    // If partner user has no restaurant assignment, show no results
                    $query->whereRaw('1 = 0');
                }
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('firstName', 'like', '%' . $this->search . '%')
                  ->orWhere('lastName', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            })->orWhereHas('restaurants', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        // Apply role filter (from view mode or direct filter)
        $roleFilter = $this->filterRole ?: $this->getViewModeFilter();
        if ($roleFilter) {
            $query->where('role', $roleFilter);
        }

        // Apply status filter
        if ($this->filterStatus !== '') {
            $query->where('is_active', $this->filterStatus);
        }

        // Apply restaurant filter (avoid ambiguous column by specifying pivot table)
        if ($this->filterRestaurant) {
            $query->whereHas('restaurants', function ($q) {
                $q->where('restaurant_manager_restaurant.restaurant_id', $this->filterRestaurant);
            }, '>=', 1);
        }

        // Exclude the current user from the personnel list (for partner users)
        $currentUser = Auth::guard('partner')->user();
        if ($currentUser) {
            $query->where('id', '!=', $currentUser->id);
        }
        $personnel = $query->latest()->paginate(15);

        // Get data for dropdowns based on current view mode
        if ($isAdmin) {
            // Admin can see all restaurants
            $restaurants = Restaurant::all();
        } else {
            // Partner users only see their own restaurant data
            $currentUser = Auth::guard('partner')->user();            
            $restaurants = $currentUser->restaurants()->get();
        }

        // Get statistics based on user permissions
        if ($isAdmin) {
            // Admin sees all statistics
            $stats = [
                'total' => RestaurantManager::count(),
                'owners' => RestaurantManager::where('role', 'owner')->count(),
                'managers' => RestaurantManager::where('role', 'manager')->count(),
                'staff' => RestaurantManager::where('role', 'staff')->count(),
                'active' => RestaurantManager::where('is_active', true)->count(),
            ];
        } else {
            // Partner sees only their restaurant's statistics
            $currentUser = Auth::guard('partner')->user();
            
            if ($currentUser && $currentUser->restaurant_id) {
                $restaurantId = $currentUser->restaurant_id;
                $stats = [
                    'total' => RestaurantManager::where('restaurant_id', $restaurantId)->count(),
                    'owners' => RestaurantManager::where('restaurant_id', $restaurantId)->where('role', 'owner')->count(),
                    'managers' => RestaurantManager::where('restaurant_id', $restaurantId)->where('role', 'manager')->count(),
                    'staff' => RestaurantManager::where('restaurant_id', $restaurantId)->where('role', 'staff')->count(),
                    'active' => RestaurantManager::where('restaurant_id', $restaurantId)->where('is_active', true)->count(),
                ];
            } else {
                $stats = [
                    'total' => 0,
                    'owners' => 0,
                    'managers' => 0,
                    'staff' => 0,
                    'active' => 0,
                ];
            }
        }

        return view('restaurantmanagers::livewire.admin.restaurant-personnel-manager', [
            'personnel' => $personnel,
            'restaurants' => $restaurants,
            'stats' => $stats,
            'isAdmin' => $isAdmin,
            'isPartner' => $isPartner,
            'canSwitchViews' => false, // Remove view switching functionality
        ]);
    }
}
