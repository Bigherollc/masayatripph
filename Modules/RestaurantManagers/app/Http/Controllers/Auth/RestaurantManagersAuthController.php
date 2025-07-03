<?php

namespace Modules\RestaurantManagers\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Modules\RestaurantManagers\Models\RestaurantManager;
use App\Models\User;
use App\Models\DiningUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Dining\Models\Restaurant;
use Spatie\Permission\Models\Role;

class RestaurantManagersAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('restaurantmanagers::auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (auth()->guard('partner')->attempt($request->only('email', 'password'))) {
            $user = auth()->guard('partner')->user();
            
            // Check if user status is active
            if (!$user->status) {
                $request->session()->flush();
                return redirect()->route('partner.loginForm')->with(['error' => 'Your account is still under verification. We are validating that the provided details are correct and that you actually work at the restaurant in a manager position. You will be notified once your account is approved.'])->withInput();
            }

            // Check if user has a restaurant manager record with valid role
            $restaurantManager = $user->restaurantManagers()->where('is_active', true)->first();
            
            if ($restaurantManager && in_array($restaurantManager->role, ['owner', 'manager', 'staff'])) {
                $request->session()->regenerate();
                
                // Redirect based on user role
                if ($restaurantManager->role === 'staff') {
                    return redirect()->route('partner.restaurant.qr');
                } else {
                    // For owners and managers, redirect to dashboard
                    return redirect()->route('partner.dashboard');
                }
            }

            // If no restaurant manager record, deny access
            auth()->guard('partner')->logout();
            return redirect()->route('partner.loginForm')->with(['error' => 'Access Denied. You are not registered as a restaurant manager.'])->withInput();
        }

        return redirect()->route('partner.loginForm')->with(['error' => 'Invalid Credentials'])->withInput();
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
            'email' => 'required|string|email|max:255|unique:users',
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
        
        $request->validate($rules);

        // Create the user (inactive by default, pending validation)
        $user = User::create([
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'email' => $request->email,
            'userTypeId' => 3, // Restaurant Manager user type
            'password' => Hash::make($request->password),
            'status' => false, // Inactive until validated
        ]);

        $role = Role::where('name', 'Restaurant Manager')
            ->where('guard_name', 'partner')
            ->first();
            
        if ($role) {
            $user->assignRole($role);
        }

        // Default role is 'manager'
        $designation = 'manager';

        // Handle restaurant assignment or creation
        $restaurantId = null;
        
        if ($isCreatingNew) {
            $contry = Country::where('code', 'PH')->first();

            // User is creating a new restaurant
            $restaurant = Restaurant::create([
                'name' => $request->input('restaurant_name'),
                'street_address' => $request->input('restaurant_address'),
                'city' => $request->input('restaurant_city', ''),
                'is_active' => true,
                'is_featured' => false,
                'country_id' => $contry->id,
            ]);
            
            $restaurantId = $restaurant->id;
        } else {
            // User selected an existing restaurant
            $restaurantId = $request->input('restaurant_id');
        }

        // Create the restaurant manager entry with restaurant assignment (inactive until validated)
        RestaurantManager::create([
            'user_id' => $user->id,
            'restaurant_id' => $restaurantId,
            'role' => $designation,
            'joined_date' => now(),
            'is_primary' => true,
            'is_active' => false, // Inactive until validated
        ]);

        // Create the dining user entry
        DiningUser::create([
            'userId' => $user->id,
            'restaurantId' => $restaurantId,
            'designation' => ucfirst($designation),
        ]);

        // Don't log the user in - they need validation first
        $successMessage = $isCreatingNew 
            ? 'Registration successful! Your restaurant has been created and your account is now under validation. We will verify that the provided details are correct and that you actually work at the restaurant in a manager position. You will be notified once your account is approved.'
            : 'Registration successful! Your account is now under validation. We will verify that the provided details are correct and that you actually work at the selected restaurant in a manager position. You will be notified once your account is approved.';
            
        return redirect()->route('partner.loginForm')->with('success', $successMessage);
    }

    // public function dashboard()
    // {
    //     $manager = auth()->user()->restaurantManager;
    //     return view('restaurantmanagers::partner', [
    //         'manager' => $manager,
    //         'pageType' => 'withHeader',
    //     ]);
    // }
}
