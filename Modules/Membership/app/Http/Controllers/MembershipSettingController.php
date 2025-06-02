<?php

namespace Modules\Membership\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Membership\Models\MembershipPlan;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class MembershipSettingController extends Controller
{

    public function __construct()
    {
        // $this->middleware(['permission:membership settings list,admin'])->only('index');
        // $this->middleware(['permission:membership settings update,admin'])->only(['edit', 'create', 'store']);
    }

    public function index()
    {
        $generalSetting = GeneralSetting::where('category', 'membership_settings')->first();
        $membershipPlans = MembershipPlan::orderBy('annual_threshold')->orderBy('to_annual_threshold')->get();
        $data = [
            'pageType' => 'withHeader',
            'generalSetting' => $generalSetting,
            'membershipPlans' => $membershipPlans
        ];

        return view('membership::membership-setting.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-setting.create', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'id' => $id,
        ];

        return view('membership::membership-setting.edit', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'meta_tags' => 'nullable|string',
            'plan_id' => 'nullable|numeric|exists:membership_plans,id',
            'meta_description' => 'nullable|string',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'header_dark_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'header_light_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_dark_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_light_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'otp' => 'nullable',
        ]);

        $membershipSetting = GeneralSetting::firstOrNew(['category' => 'membership_settings']);

        $membershipSetting->payload = $request->except('_token');

        $membershipSetting->save();

        return redirect()->route('admin.membership.settings.index')->with('success', 'Settings updated successfully.');
    }
}
