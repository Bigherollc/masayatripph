<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use Auth;
use Closure;
use Illuminate\Http\Request;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Symfony\Component\HttpFoundation\Response;

class CheckBirthday
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            $customer = Customer::where('userId', $user->id)->first();
            $today = now()->format('m-d');
            $settings = MasayaPointsSetting::find(1);

            if ($customer && $customer->birthday && $settings) {
                $birthday = \Carbon\Carbon::parse($customer->birthday)->format('m-d');

                if ($birthday === $today) {
                    session()->flash('birthday_notification', true);
                    session()->flash('birthday_notification_message', '🎂 Happy Birthday! You’ve received '.round($settings->birthday_reward).' Masaya Points 🎁');
                }else{
                    session()->flash('birthday_notification', false);
                    session()->flash('birthday_notification_message', '');
                }
            }else{
                session()->flash('birthday_notification', false);
                session()->flash('birthday_notification_message', '');
            }
        }else{
            session()->flash('birthday_notification', false);
            session()->flash('birthday_notification_message', '');
        }

        return $next($request);
    }
}
