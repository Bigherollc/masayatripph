<?php

namespace Modules\RestaurantManagers\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Modules\RestaurantManagers\Models\RestaurantManager;
use App\Models\User;
use Modules\Dining\Models\Restaurant;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class RestaurantManagersCrud extends Component
{
    use WithPagination;

    // Component state
    public $showCreateModal = false;
    public $showEditModal = false;
    public $showDeleteModal = false;
    
    // Form properties
    public $selectedManagerId;
    public $user_id;
    public $restaurant_id;
    public $role = 'manager';
    public $is_active = true;
    public $is_primary = false;
    
    // Search and filter properties
    public $search = '';
    public $filterRole = '';
    public $filterStatus = '';
    public $filterRestaurant = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterRole' => ['except' => ''],
        'filterStatus' => ['except' => ''],
        'filterRestaurant' => ['except' => ''],
    ];

    public function rules()
    {
        $rules = [
            'user_id' => 'required|exists:users,id',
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

    public function openCreateModal()
    {
        $this->resetForm();
        
        // For partner users, automatically set their restaurant
        if (Auth::guard('partner')->check()) {
            $currentUser = Auth::guard('partner')->user();
            $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
            
            if ($restaurantManager) {
                $this->restaurant_id = $restaurantManager->restaurant_id;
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
            // For partner users, verify they can only edit managers from their own restaurant
            if (Auth::guard('partner')->check()) {
                $currentUser = Auth::guard('partner')->user();
                $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
                
                if (!$restaurantManager || $manager->restaurant_id !== $restaurantManager->restaurant_id) {
                    session()->flash('error', 'You can only edit managers from your own restaurant.');
                    return;
                }
            }
            
            $this->selectedManagerId = $manager->id;
            $this->user_id = $manager->user_id;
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
        $manager = RestaurantManager::find($managerId);
        if ($manager) {
            // For partner users, verify they can only delete managers from their own restaurant
            if (Auth::guard('partner')->check()) {
                $currentUser = Auth::guard('partner')->user();
                $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
                
                if (!$restaurantManager || $manager->restaurant_id !== $restaurantManager->restaurant_id) {
                    session()->flash('error', 'You can only delete managers from your own restaurant.');
                    return;
                }
            }
            
            $this->selectedManagerId = $managerId;
            $this->showDeleteModal = true;
        }
    }

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->selectedManagerId = null;
    }

    public function store()
    {
        // For partner users, automatically set the restaurant_id to their own restaurant
        $isPartner = Auth::guard('partner')->check();
        if ($isPartner) {
            $currentUser = Auth::guard('partner')->user();
            $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
            
            if ($restaurantManager) {
                $this->restaurant_id = $restaurantManager->restaurant_id;
            } else {
                session()->flash('error', 'You are not assigned to any restaurant.');
                return;
            }
        }

        $this->validate();

        // Check if user already has a manager role
        $existingManager = RestaurantManager::where('user_id', $this->user_id)
            ->where('restaurant_id', $this->restaurant_id)
            ->first();

        if ($existingManager) {
            $this->addError('user_id', 'This user is already assigned to this restaurant.');
            return;
        }

        // If setting as primary, remove primary status from other managers of the same restaurant
        if ($this->is_primary) {
            RestaurantManager::where('restaurant_id', $this->restaurant_id)
                ->update(['is_primary' => false]);
        }

        RestaurantManager::create([
            'user_id' => $this->user_id,
            'restaurant_id' => $this->restaurant_id,
            'role' => $this->role,
            'joined_date' => now(),
            'is_active' => $this->is_active,
            'is_primary' => $this->is_primary,
        ]);

        session()->flash('success', 'Manager assigned successfully!');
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
            $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
            
            if ($restaurantManager) {
                $this->restaurant_id = $restaurantManager->restaurant_id;
            } else {
                session()->flash('error', 'You are not assigned to any restaurant.');
                return;
            }
            
            $this->validate([
                'role' => 'required|in:owner,manager,staff',
                'is_active' => 'boolean',
                'is_primary' => 'boolean',
            ]);
        } else {
            // Admin validation
            $this->validate([
                'restaurant_id' => 'required|exists:restaurant,id',
                'role' => 'required|in:owner,manager,staff',
                'is_active' => 'boolean',
                'is_primary' => 'boolean',
            ]);
        }

        $manager = RestaurantManager::find($this->selectedManagerId);

        if (!$manager) {
            session()->flash('error', 'Manager not found.');
            return;
        }

        // If setting as primary, remove primary status from other managers of the same restaurant
        if ($this->is_primary && !$manager->is_primary) {
            RestaurantManager::where('restaurant_id', $this->restaurant_id)
                ->where('id', '!=', $this->selectedManagerId)
                ->update(['is_primary' => false]);
        }

        $manager->update([
            'restaurant_id' => $this->restaurant_id,
            'role' => $this->role,
            'is_active' => $this->is_active,
            'is_primary' => $this->is_primary,
        ]);

        session()->flash('success', 'Manager updated successfully!');
        $this->closeEditModal();
    }

    public function delete()
    {
        $manager = RestaurantManager::find($this->selectedManagerId);

        if ($manager) {
            $manager->delete();
            session()->flash('success', 'Manager removed successfully!');
        } else {
            session()->flash('error', 'Manager not found.');
        }

        $this->closeDeleteModal();
        $this->resetPage();
    }

    public function toggleStatus($managerId)
    {
        $manager = RestaurantManager::find($managerId);
        if ($manager) {
            // For partner users, verify they can only toggle status for managers from their own restaurant
            if (Auth::guard('partner')->check()) {
                $currentUser = Auth::guard('partner')->user();
                $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
                
                if (!$restaurantManager || $manager->restaurant_id !== $restaurantManager->restaurant_id) {
                    session()->flash('error', 'You can only manage status for managers from your own restaurant.');
                    return;
                }
            }
            
            $manager->update(['is_active' => !$manager->is_active]);
            session()->flash('success', 'Manager status updated successfully!');
        }
    }

    private function resetForm()
    {
        $this->selectedManagerId = null;
        $this->user_id = null;
        $this->restaurant_id = null;
        $this->role = 'manager';
        $this->is_active = true;
        $this->is_primary = false;
    }

    public function render()
    {
        $query = RestaurantManager::with(['user', 'restaurant']);

        // Apply authorization-based filtering
        $isAdmin = Auth::guard('admin')->check();
        $isPartner = Auth::guard('partner')->check();
        
        // Handle edge case where user is authenticated on both guards
        // Prioritize partner over admin since that's the default guard
        if ($isAdmin && $isPartner) {
            $isAdmin = false; // Treat as partner user only
        }
        
        if ($isPartner) {
            // Partner users (restaurant managers) can only see personnel from their own restaurant
            $currentUser = Auth::guard('partner')->user();
            $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
            
            if ($restaurantManager) {
                // Filter to only show personnel from the same restaurant
                $query->where('restaurant_id', $restaurantManager->restaurant_id);
            } else {
                // If partner user has no restaurant assignment, show no results
                $query->whereRaw('1 = 0');
            }
        }
        // Admin users can see all personnel (no additional filtering needed)

        // Apply search filter
        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('firstName', 'like', '%' . $this->search . '%')
                  ->orWhere('lastName', 'like', '%' . $this->search . '%')
                  ->orWhere('email', 'like', '%' . $this->search . '%');
            })->orWhereHas('restaurant', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        // Apply role filter
        if ($this->filterRole) {
            $query->where('role', $this->filterRole);
        }

        // Apply status filter
        if ($this->filterStatus !== '') {
            $query->where('is_active', $this->filterStatus);
        }

        // Apply restaurant filter (only for admin users)
        if ($isAdmin && $this->filterRestaurant) {
            $query->where('restaurant_id', $this->filterRestaurant);
        }

        $managers = $query->latest()->paginate(15);

        // Get data for dropdowns based on user permissions
        if ($isAdmin) {
            // Admin can see all users and restaurants
            $availableUsers = User::whereDoesntHave('restaurantManagers', function ($q) {
                if ($this->selectedManagerId) {
                    $q->where('restaurant_managers.id', '!=', $this->selectedManagerId);
                }
            })->get();
            
            $restaurants = Restaurant::all();
        } else {
            // Partner users only see their own restaurant data
            $currentUser = Auth::guard('partner')->user();
            $restaurantManager = $currentUser->restaurantManagers()->where('is_active', true)->first();
            
            if ($restaurantManager) {
                // Only show users that don't have restaurant manager records yet, or the current one being edited
                $availableUsers = User::whereDoesntHave('restaurantManagers', function ($q) {
                    if ($this->selectedManagerId) {
                        $q->where('restaurant_managers.id', '!=', $this->selectedManagerId);
                    }
                })->get();
                
                $restaurants = Restaurant::where('id', $restaurantManager->restaurant_id)->get();
            } else {
                $availableUsers = collect();
                $restaurants = collect();
            }
        }

        return view('restaurantmanagers::livewire.admin.restaurant-managers-crud', [
            'managers' => $managers,
            'availableUsers' => $availableUsers,
            'restaurants' => $restaurants,
            'isAdmin' => $isAdmin,
            'isPartner' => $isPartner,
        ]);
    }
}
