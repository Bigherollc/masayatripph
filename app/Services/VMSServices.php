<?php
namespace App\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use App\Models\Hotel;
use App\Models\Settings;
use App\Models\Cart;
use App\Models\VoucherCategory;

class VMSServices {
 
    public function settings()
    {
        $url = explode('.', URL::current());
        $domain = explode('//', $url[0]);

        $hotel = Hotel::where('subdomain', $domain[1])->first();
        $settings = Settings::where('hotelId', $hotel->id)->where('status', 1)->with('banner')->first();

        return $settings;

    }

    public function count()
    {
       $cart = Cart::where('customerId', Auth::guard('customer')->id())->where('status', 1)->get()->count();
       return $cart;

    }

    public function categories()
    {
            $url = explode('.', URL::current());
            $domain = explode('//', $url[0]);

            $hotel = Hotel::where('subdomain', $domain[1])->first();
            $categories = VoucherCategory::where('hotelId', $hotel->id)->where('status', 1)->get();
            return $categories;
    }
 
    
}
?>