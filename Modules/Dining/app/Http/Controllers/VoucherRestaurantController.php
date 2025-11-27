<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Modules\Dining\Http\Requests\VoucherRestaurantRequest;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\VoucherRestaurant;
use Modules\Dining\Models\UserVoucher;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\TransactionActionHistory;
use App\Models\TransactionDeal;
use App\Models\TransactionStatus;
use App\Models\TransactionHotelDetail;
use App\Services\MasayaServices;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\Preference\Models\Currency;

class VoucherRestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // if (Auth::user()->isDiningAdmin()) {
        //     return redirect()->route('restaurant.management.vouchers');
        // }
        $perPage = $request->input('perPage', session('perPage', 10));
        session(['perPage' => $perPage]); // Store the perPage value in the session
        $sortField = $request->get('sort', 'created_at'); // Default sort by 'created_at'
        $sortDirection = $request->get('direction', 'asc'); // Default direction 'asc'
        $searchColumn = $request->get('searchColumn', 'name'); // Selected option of search
        $search = $request->get('search', ''); // Search value

        // Handle different user guards
        $isPartner = Auth::guard('partner')->check();
        $isAdmin = Auth::guard('admin')->check();
        
        $vouchersQuery = VoucherRestaurant::select('*')->with(['restaurant', 'userVouchers']);
        // If partner user, filter to only their assigned restaurants' vouchers (many-to-many)
        if ($isPartner) {
            $user = Auth::guard('partner')->user();
            $restaurantIds = [];
            if ($user) {
                // Get all related restaurant IDs via many-to-many
                $restaurantIds = $user->restaurants()->pluck('restaurant.id')->toArray();
            }
            if (!empty($restaurantIds)) {
                $vouchersQuery->whereIn('restaurant_id', $restaurantIds);
            } else {
                $vouchersQuery->whereRaw('1 = 0'); // No access if not assigned
            }
        }

        $vouchers = $vouchersQuery
            // Filter vouchers for partner users to only their related restaurants
            ->when($isPartner, function ($query) {
                $user = Auth::guard('partner')->user();
                if ($user) {
                    $restaurantIds = $user->restaurants()->pluck('restaurant.id')->toArray();
                    if (!empty($restaurantIds)) {
                        $query->whereIn('restaurant_id', $restaurantIds);
                    } else {
                        $query->whereRaw('1 = 0');
                    }
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            // Sort by voucher_restaurant table
            ->when($sortField !== 'restaurant', function ($query) use ($sortField, $sortDirection) {
                return $query->orderBy($sortField, $sortDirection);
            })
            // Sort by restaurant name
            ->when($sortField === 'restaurant', function ($query) use ($sortDirection) {
                return $query->orderBy(Restaurant::select('name')->whereColumn('restaurant.id', 'voucher_restaurant.restaurant_id'), $sortDirection);
            })
            ->when($search, function ($query) use ($searchColumn, $search) {
                if ($searchColumn === 'restaurant') {  
                    return $query->whereHas('restaurant', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    });
                } else {  // VoucherRestaurant column search
                    return $query->where($searchColumn, 'like', '%' . $search . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
       
        // Handle restaurants based on user type
        if ($isPartner) {
            $user = Auth::guard('partner')->user();
            $restaurants = collect();
            if ($user) {
                $restaurantIds = $user->restaurants()->pluck('restaurant.id')->toArray();
                if (!empty($restaurantIds)) {
                    $restaurants = Restaurant::whereIn('id', $restaurantIds)->orderBy('name')->get();
                }
            }
        } else {
            $restaurants = Restaurant::orderBy('name')->get();
        }
        
        $masaya_points = MasayaPointsSetting::find(1)->points_value ?? 1;
        $uuid = Str::uuid()->toString();
        $generated_voucher = strtoupper(substr($uuid, 0, 13));
        return view('dining::admin.vouchers.index', [
            'pageType' => 'withHeader',
            // Dropdown
            'restaurants' => $restaurants,
            'masaya_points' => $masaya_points,
            'generated_voucher' => $generated_voucher,
            // Pagination
            'perPage' => $perPage,
            'sortField' => $sortField, 
            'sortDirection' => $sortDirection,
            // Table
            'vouchers' => $vouchers,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dining::create');
    }

    /**
     * Store a newly created resource in storage-setting.
     */
    public function store(VoucherRestaurantRequest $request)
    {
        $data = $request->validated();

        $voucher = new VoucherRestaurant();
        $voucher->fill($data);
        
        // Determine the correct guard and user ID
        if (Auth::guard('admin')->check()) {
            $voucher->created_by = Auth::guard('admin')->user()->id;
        } elseif (Auth::guard('partner')->check()) {
            $voucher->created_by = Auth::guard('partner')->user()->id;
        }
        
        $voucher->save();

        // Redirect based on guard type
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.vouchers.index')->with('success', 'Voucher created successfully.');
        } elseif (Auth::guard('partner')->check()) {
            return redirect()->route('partner.vouchers.index')->with('success', 'Voucher created successfully.');
        }

        return redirect()->back()->with('success', 'Voucher created successfully.');
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('dining::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $restaurants = Restaurant::orderBy('name')->get();
        $voucher = VoucherRestaurant::find($id);
        $masaya_points = MasayaPointsSetting::find(1)->points_value ?? 1;

        return view('dining::admin.vouchers.edit', [
            'voucher' => $voucher,
            'restaurants' => $restaurants,
            'pageType' => 'withHeader',
            'masaya_points' => $masaya_points,
        ]);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();
        $voucher = VoucherRestaurant::find($id);
        $voucher->fill($data);
        $voucher->save();

        // Redirect based on guard type
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.vouchers.index')->with('success', 'Voucher updated successfully.');
        } elseif (Auth::guard('partner')->check()) {
            return redirect()->route('partner.vouchers.index')->with('success', 'Voucher updated successfully.');
        }

        return redirect()->back()->with('success', 'Voucher updated successfully.');
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        $voucher = VoucherRestaurant::find($id);
        $voucher->delete();

        // Redirect based on guard type
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.vouchers.index')->with('success', 'Voucher deleted successfully.');
        } elseif (Auth::guard('partner')->check()) {
            return redirect()->route('partner.vouchers.index')->with('success', 'Voucher deleted successfully.');
        }

        return redirect()->back();
    }

    public function activate($id)
    {
        $voucher = VoucherRestaurant::find($id);
        $voucher->status = 1;
        $voucher->save();

        // Redirect based on guard type
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.vouchers.index')->with('success', 'Voucher activated successfully.');
        } elseif (Auth::guard('partner')->check()) {
            return redirect()->route('partner.vouchers.index')->with('success', 'Voucher activated successfully.');
        }

        return redirect()->back();
    }

    public function deactivate($id)
    {
        $voucher = VoucherRestaurant::find($id);
        $voucher->status = 0;
        $voucher->save();

        // Redirect based on guard type
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.vouchers.index')->with('success', 'Voucher deactivated successfully.');
        } elseif (Auth::guard('partner')->check()) {
            return redirect()->route('partner.vouchers.index')->with('success', 'Voucher deactivated successfully.');
        }

        return redirect()->back();
    }

    /**
     * @throws \Throwable
     */
    public function buy(Request $request)
    {
        DB::beginTransaction();

        try {

            if (! \Illuminate\Support\Facades\Auth::user()->plan) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Must be a member of Masaya Trip in order to buy this product.'
                ]);
            }

            $voucher = VoucherRestaurant::find($request->voucherId);
            if (!$voucher) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Voucher not found!'
                ], 404);
            }

            $currency =  session('currency', 'PHP');

            $currency_rate = 1;
            // dd($currency);
            // if ($currency != 'PHP') {
            //     $currencyRate =  Currency::where('code', $currency)->first();
            //         $currency_rate =  $currencyRate->convert_rate;
                
            // }
            $masayaServices = new MasayaServices;
            $rate = $masayaServices->convertValue($voucher->selling_price,$currency);
            // dd($currency,$currency_rate, $voucher->selling_price);
            $addToCart = TransactionStatus::cart();
            $transaction = Transaction::create([
                'userId' => auth()->user()->id,
                'transactionStatusId' => $addToCart,
                'addedToCart' => date('Y-m-d'),
                'totalPrice' => $rate,
                'unitPrice' => $rate,
                'currency' => $currency,
            ]);

            $transactionTypeId = TransactionType::diningTransactionType();
            TransactionDeal::create([
                'transactionId' => $transaction->id,
                'transactionTypeId' => $transactionTypeId,
            ]);

            // Check if user already has this voucher
            $existingUserVoucher = UserVoucher::where('user_id', Auth::user()->id)
                ->where('voucher_restaurant_id', $voucher->id)
                ->first();

            if ($existingUserVoucher) {
                // Update existing voucher - increase usage limit
                $existingUserVoucher->update([
                    'usage_limit' => $existingUserVoucher->usage_limit + ($voucher->usage_limit_person ?? 1),
                    'transaction_id' => $transaction->id, // Update to latest transaction
                ]);

                $actionDescription = 'Additional voucher usage added to existing voucher (Total usage limit: ' . $existingUserVoucher->usage_limit . ')';
            } else {
                // Create new voucher record
                UserVoucher::create([
                    'user_id' => Auth::user()->id,
                    'voucher_restaurant_id' => $voucher->id,
                    'unique_identifier' => Str::uuid()->toString(),
                    'transaction_id' => $transaction->id,
                    'usage_limit' => $voucher->usage_limit_person ?? 1,
                    'usage_count' => 0,
                ]);

                $actionDescription = 'New voucher has been added to cart';
            }

            TransactionActionHistory::create([
                'transactionId' => $transaction->id,
                'userId' => Auth::user()->id,
                'action' => 'Added to Cart',
                'description' => $actionDescription
            ]);

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Successfully Booked!',
                'checkout_url' => url('/dining/checkout/' . Crypt::encryptString($transaction->id))
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function voucherDetails(Request $request)
    {
        // Handle both guard types
        $user = Auth::guard('admin')->user() ?? Auth::guard('partner')->user();
        
        if (!$user) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }
        
        $id = $user->diningDetails()->restaurantId;
        $perPage = $request->get('perPage', 10);
        $data = VoucherRestaurant::query()->where('restaurant_id', $id);
        $vouchers = $data->paginate($perPage);
        $restaurants = collect([Restaurant::find($id)]); // Wrap in collection for consistency
        $masaya_points = MasayaPointsSetting::find(1)->points_value ?? 1;

        $uuid = Str::uuid()->toString();
        $generated_voucher = strtoupper(substr($uuid, 0, 13));

        return view('dining::admin.vouchers.index', [
            'pageType' => 'withHeader',
            'vouchers' => $vouchers,
            'restaurants' => $restaurants,
            'perPage' => $perPage,
            'masaya_points' => $masaya_points,
            'generated_voucher' => $generated_voucher,
            'sortField' => 'created_at',
            'sortDirection' => 'desc',
        ]);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'bulk_action' => 'required|string|in:activate,deactivate',
            'voucher_ids' => 'required',
        ]);
       
        $action = $request->input('bulk_action');
        $voucherIds = explode(',', $request->input('voucher_ids')); 

        if ($action === 'activate') {
            VoucherRestaurant::whereIn('id', $voucherIds)->update(['status' => 1]);
        } elseif ($action === 'deactivate') {
            VoucherRestaurant::whereIn('id', $voucherIds)->update(['status' => 0]);
        }
    
        // Redirect based on guard type
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dining.vouchers.index')->with('success', 'Bulk action applied successfully.');
        } elseif (Auth::guard('partner')->check()) {
            return redirect()->route('partner.vouchers.index')->with('success', 'Bulk action applied successfully.');
        }

        return redirect()->back()->with('success', 'Bulk action applied successfully.');
    }

    /**
     * Export redeemed vouchers to CSV
     */
    public function exportRedeemed()
    {
        // Handle different user guards
        $isPartner = Auth::guard('partner')->check();
        $isAdmin = Auth::guard('admin')->check();
        
        // Base query to get vouchers with their user vouchers that have usage_count > 0
        $query = VoucherRestaurant::with([
            'restaurant', 
            'userVouchers' => function ($query) {
                $query->where('usage_count', '>', 0)->with('user');
            }
        ]);

        // If partner user, filter to only their assigned restaurants' vouchers
        if ($isPartner) {
            $user = Auth::guard('partner')->user();
            $restaurantIds = [];
            if ($user) {
                $restaurantIds = $user->restaurants()->pluck('restaurant.id')->toArray();
            }
            if (!empty($restaurantIds)) {
                $query->whereIn('restaurant_id', $restaurantIds);
            } else {
                $query->whereRaw('1 = 0'); // No access if not assigned
            }
        }

        $vouchers = $query->get();

        // Create CSV content
        $csvData = [];
        $csvData[] = [
            'Voucher ID',
            'Voucher Name',
            'Voucher Code',
            'Restaurant Name',
            'Discount Type',
            'Discount Value',
            'Selling Price',
            'Unique Identifier',
            'Total Usage Count',
            'Status'
        ];

        foreach ($vouchers as $voucher) {
            if ($voucher->userVouchers->count() > 0) {
                // Group user vouchers by unique_identifier
                $groupedVouchers = $voucher->userVouchers->groupBy('unique_identifier');
                
                foreach ($groupedVouchers as $uniqueIdentifier => $userVouchersGroup) {
                    $totalUsageForGroup = $userVouchersGroup->sum('usage_count');
                    
                    $csvData[] = [
                        $voucher->id,
                        $voucher->name,
                        $voucher->unique,
                        $voucher->restaurant->name,
                        ucfirst($voucher->discount_type),
                        $voucher->discount_value,
                        $voucher->selling_price,
                        $uniqueIdentifier,
                        $totalUsageForGroup,
                        $voucher->status ? 'Active' : 'Inactive'
                    ];
                }
            } else {
                // If no user vouchers with usage, create a single row showing 0 usage
                $csvData[] = [
                    $voucher->id,
                    $voucher->name,
                    $voucher->unique,
                    $voucher->restaurant->name,
                    ucfirst($voucher->discount_type),
                    $voucher->discount_value,
                    $voucher->selling_price,
                    'N/A',
                    0,
                    $voucher->status ? 'Active' : 'Inactive'
                ];
            }
        }

        // Generate CSV file
        $filename = 'voucher_usage_by_identifier_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
