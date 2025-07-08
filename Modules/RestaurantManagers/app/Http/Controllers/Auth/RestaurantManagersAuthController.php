<?php

namespace Modules\RestaurantManagers\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Dining\Models\Restaurant;
use Modules\RestaurantManagers\Models\RestaurantManager;
use Spatie\Permission\Models\Role;

class RestaurantManagersAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('restaurantmanagers::auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt to authenticate using the partner guard
        if (Auth::guard('partner')->attempt($credentials, $request->boolean('remember'))) {
            $manager = Auth::guard('partner')->user();

            // Debug: Log manager attributes
            \Log::info('Manager attributes:', $manager->getAttributes());

            // Check if manager is active - handle potential field access issues
            try {
                $isActive = $manager->is_active ?? false;
                \Log::info('Manager is_active status:', ['is_active' => $isActive]);
                
                if (!$isActive) {
                    \Log::info('Manager is not active, logging out and redirecting with error');
                    Auth::guard('partner')->logout();
                    return back()->withErrors([
                        'email' => 'Your account is still under verification. We are validating that the provided details are correct and that you actually work at the restaurant in a manager position. You will be notified once your account is approved.',
                    ])->withInput($request->except('password'));
                }
            } catch (\Exception $e) {
                // If there's an issue accessing is_active, log the error
                \Log::error('Error accessing is_active:', ['error' => $e->getMessage()]);
                Auth::guard('partner')->logout();
                return back()->withErrors([
                    'email' => 'There was an issue accessing your account status. Please contact support.',
                ])->withInput($request->except('password'));
            }

            $request->session()->regenerate();
            if ($manager->role === 'staff') {
                return redirect()->intended(route('partner.restaurant.qr'));
            } else {
                return redirect()->intended(route('partner.dashboard'));
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        // Clear the partner guard session
        Auth::guard('partner')->logout();
        
        // Clear all session data
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('partner.loginForm')->with('success', 'You have been logged out successfully.');
    }

    public function showRegistrationForm()
    {
        $restaurants = Restaurant::where('is_active', true)->orderBy('name')->get();
        return view('restaurantmanagers::auth.register', compact('restaurants'));
    }

    public function register(Request $request)
    {
        // Determine if we're creating a new restaurant
        $isCreatingNew = $request->input('restaurant_id') === 'new' || empty($request->input('restaurant_id'));
        
        $rules = [
            'firstName' => 'required|string|max:255',
            'lastName' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:restaurant_managers,email',
            'password' => 'required|string|min:8|confirmed',
        ];
        
        if ($isCreatingNew) {
            $rules['restaurant_name'] = 'required|string|max:255';
            $rules['restaurant_address'] = 'required|string';
            $rules['place_id'] = 'sometimes|string';
            $rules['restaurant_city'] = 'sometimes|string';
        } else {
            $rules['restaurant_id'] = 'required|exists:restaurant,id';
        }
        
        $validatedData = $request->validate($rules);

        // Default role is 'manager'
        $designation = 'manager';

        // Handle restaurant assignment or creation
        $restaurantId = null;
        
        if ($isCreatingNew) {
            $country = Country::where('code', 'PH')->first();

            // User is creating a new restaurant
            $restaurant = Restaurant::create([
                'name' => $request->input('restaurant_name'),
                'street_address' => $request->input('restaurant_address'),
                'city' => $request->input('restaurant_city', ''),
                'is_active' => true,
                'is_featured' => false,
                'country_id' => $country->id,
            ]);
            
            $restaurantId = $restaurant->id;
        } else {
            // User selected an existing restaurant
            $restaurantId = $request->input('restaurant_id');
        }

        // Create new restaurant manager directly (inactive until validated)
        $manager = RestaurantManager::create([
            'firstName' => $validatedData['firstName'],
            'lastName' => $validatedData['lastName'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => $designation,
            'joined_date' => now(),
            'is_primary' => true,
            'is_active' => false, // Inactive until validated
        ]);

        // Attach the restaurant to the manager (many-to-many)
        $manager->restaurants()->attach($restaurantId);

        // Assign role to manager
        $role = Role::where('name', 'Restaurant Manager')
            ->where('guard_name', 'partner')
            ->first();
            
        if ($role) {
            $manager->assignRole($role);
        }

        // Don't log the user in - they need validation first
        $successMessage = $isCreatingNew 
            ? 'Registration successful! Your restaurant has been created and your account is now under validation. We will verify that the provided details are correct and that you actually work at the restaurant in a manager position. You will be notified once your account is approved.'
            : 'Registration successful! Your account is now under validation. We will verify that the provided details are correct and that you actually work at the selected restaurant in a manager position. You will be notified once your account is approved.';
            
        return redirect()->route('partner.loginForm')->with('success', $successMessage);
    }
}
