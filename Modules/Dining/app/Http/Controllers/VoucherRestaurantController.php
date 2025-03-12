<?php

namespace Modules\Dining\Http\Controllers;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use Modules\Dining\Http\Requests\VoucherRestaurantRequest;
use Modules\Dining\Models\Restaurant;
use Modules\Dining\Models\VoucherRestaurant;

class VoucherRestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->get('perPage', 10);
        $data = VoucherRestaurant::query();
        $vouchers = $data->paginate($perPage);
        $restaurants = Restaurant::get();

        return view('dining::admin.vouchers.index', [
            'pageType' => 'withHeader',
            'vouchers' => $vouchers,
            'restaurants' => $restaurants,
            'perPage' => $perPage,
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
     * Store a newly created resource in storage.
     */
    public function store(VoucherRestaurantRequest $request)
    {
        $data = $request->validated();

        $voucher = new VoucherRestaurant();
        $voucher->fill($data);
        $voucher->created_by = Auth::id();
        $voucher->save();

        return redirect()->route('restaurant.vouchers.index');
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
        $restaurants = Restaurant::get();
        $voucher = VoucherRestaurant::find($id);

        return view('dining::admin.vouchers.edit', [
            'voucher' => $voucher,
            'restaurants' => $restaurants,
            'pageType' => 'withHeader'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();
        $voucher = VoucherRestaurant::find($id);
        $voucher->fill($data);
        $voucher->save();

        return redirect()->route('restaurant.vouchers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $voucher = VoucherRestaurant::find($id);
        $voucher->delete();

        return redirect()->route('restaurant.vouchers.index');
    }

    public function activate($id)
    {
        $voucher = VoucherRestaurant::find($id);
        $voucher->status = 1;
        $voucher->save();

        return redirect()->route('restaurant.vouchers.index');
    }

    public function deactivate($id)
    {
        $voucher = VoucherRestaurant::find($id);
        $voucher->status = 0;
        $voucher->save();

        return redirect()->route('restaurant.vouchers.index');
    }
}
