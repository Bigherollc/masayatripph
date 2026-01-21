<?php

namespace Modules\Membership\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipUser;
use App\Services\MasayaServices;

class MembershipFrontendController extends Controller
{

    public function __construct() {}
    public function index()
    {
        $bg_color = [
            'BRONZE'   => 'tw-from-cyan-400 tw-to-cyan-600',
            'SILVER'   => 'tw-from-gray-300 tw-to-gray-500',
            'GOLD'     => 'tw-from-yellow-500 tw-to-yellow-700',
            'PLATINUM' => 'tw-from-gray-600 tw-to-gray-900',
        ];
        $plans = MembershipPlan::with(['privileges'])->select(['id', 'name', 'description', 'slug'])->get();
        return view(
            'membership::frontend.index',
            [
                'plans' => $plans,
                'bg_color' => $bg_color,
            ]
        );
    }

    public function signup(Request $request)
    {
        try {
            $plan = MembershipPlan::where('slug', $request->plan)->first();
            if (!$plan) {
                return redirect()->to('/membership');
            }
            return view(
                'membership::frontend.sign-up',
                [
                    'plan' => $plan
                ]
            );
        } catch (\Exception $e) {
            return redirect()->to('/membership');
        }
    }
    public function welcome()
    {
        return view('membership::frontend.welcome');
    }
    public function changePlan(Request $request, $plan_id)
    {
        MembershipUser::create([
            'user_id' => auth()->user()->id,
            'plan_id' => Crypt::decryptString($plan_id)
        ]);
        return redirect()->back();
    }
    public function buyPlan(Request $request, $plan_id)
    {
        $membership_number = $request->membership_number;
        if (!$membership_number) {
            $request->user()->update([
                'membership_number' => $this->generateUniqueMembershipNumber(),
            ]);
        }
        MembershipUser::create([
            'user_id' => auth()->user()->id,
            'plan_id' => Crypt::decryptString($plan_id)
        ]);
        return redirect()->back();
    }
    private function generateUniqueMembershipNumber()
    {
        do {
            $number = random_int(1000000000, 9999999999);
        } while (User::where('membership_number', $number)->exists());

        return $number;
    }
    public function myAccount(MasayaServices $masayaServices)
    {
        $masaya_points = MasayaPoints::firstOrCreate(['user_id' =>  auth()->user()->id]);
        $plans = MembershipPlan::with(['privileges'])->orderBy('annual_threshold')->orderBy('to_annual_threshold')->get();
        foreach ($plans  as $key => $plan) {
            $plan->annual_threshold = $masayaServices->convertValue($plan->annual_threshold);
            $plan->to_annual_threshold = $masayaServices->convertValue($plan->to_annual_threshold);
        }
        $bg_color = [
            'BRONZE'   => 'tw-from-cyan-400 tw-to-cyan-600',
            'SILVER'   => 'tw-from-gray-300 tw-to-gray-500',
            'GOLD'     => 'tw-from-yellow-500 tw-to-yellow-700',
            'PLATINUM' => 'tw-from-gray-600 tw-to-gray-900',
        ];
        $this->checkAndUpgradeMembership(auth()->user()->id);
        return view(
            'membership::frontend.my-account',
            [
                'masaya_points' => $masaya_points,
                'plans' => $plans,
                'bg_color' => $bg_color,
            ]
        );
    }


    private function checkAndUpgradeMembership($userId)
    {
        try {
            $user = \App\Models\User::find($userId);
            if (!$user) return;

            // Recalculate annual spending including the latest transaction
            $annualSpending = $user->annual_spending;

            // Get all plans sorted by threshold descending
            $plans = MembershipPlan::orderBy('annual_threshold', 'desc')->get();

            $qualifiedPlan = null;
            foreach ($plans as $plan) {
                if ($annualSpending >= $plan->annual_threshold) {
                    $qualifiedPlan = $plan;
                    break;
                }
            }

            if ($qualifiedPlan) {
                $currentPlan = $user->latestMembershipPlan();

                // Upgrade if no plan or if qualified plan is better (higher threshold)
                // Use a tolerance for float comparison or just simple greater than
                $currentThreshold = $currentPlan ? $currentPlan->annual_threshold : -1;

                if ($qualifiedPlan->annual_threshold > $currentThreshold) {
                    MembershipUser::create([
                        'user_id' => $user->id,
                        'plan_id' => $qualifiedPlan->id
                    ]);

                    // ActionHistory::create([
                    //     'userId' => auth()->id() ?? $user->id,
                    //     'action' => 'Membership Upgrade',
                    //     'description' => "Auto-upgraded user {$user->name} to {$qualifiedPlan->name}",
                    // ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Auto upgrade membership failed: ' . $e->getMessage());
        }
    }
}
