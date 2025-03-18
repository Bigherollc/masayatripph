<?php

namespace Modules\GeneralSetting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\Newsletter\Facades\Newsletter;

class GeneralSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generalSetting = GeneralSetting::where('category', 'site_settings')->first();
        return view('generalsetting::index', [
            'pageType' => 'withHeader',
            'generalSetting' => $generalSetting,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'meta_tags' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'header_dark_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'header_light_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_dark_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer_light_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $baseImgPath = 'general-setting/';

        $siteSetting = GeneralSetting::firstOrNew(['category' => 'site_settings']);

        $payload = $siteSetting->payload ?? [];

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');

            $payload['favicon'] = $file->storeAs($baseImgPath . 'favicon', time() . '_' . $file->getClientOriginalName(), 'wasabi');
        }
        if ($request->hasFile('header_dark_logo')) {
            $file = $request->file('header_dark_logo');
            $payload['header_dark_logo'] = $file->storeAs($baseImgPath . 'header_dark_logo',  time() . '_' . $file->getClientOriginalName(), 'wasabi');
        }
        if ($request->hasFile('header_light_logo')) {
            $file = $request->file('header_light_logo');
            $payload['header_light_logo'] = $file->storeAs($baseImgPath . 'header_light_logo',  time() . '_' . $file->getClientOriginalName(), 'wasabi');
        }
        if ($request->hasFile('footer_dark_logo')) {
            $file = $request->file('footer_dark_logo');
            $payload['footer_dark_logo'] = $file->storeAs($baseImgPath . 'footer_dark_logo',  time() . '_' . $file->getClientOriginalName(), 'wasabi');
        }
        if ($request->hasFile('footer_light_logo')) {
            $file = $request->file('footer_light_logo');
            $payload['footer_light_logo'] = $file->storeAs($baseImgPath . 'footer_light_logo',  time() . '_' . $file->getClientOriginalName(), 'wasabi');
        }

        $payload['site_name'] = $request->site_name;
        $payload['tagline'] = $request->tagline;
        $payload['meta_tags'] = $request->meta_tags;
        $payload['meta_description'] = $request->meta_description;

        $siteSetting->payload = $payload;

        $siteSetting->save();

        return redirect()->route('general-setting.index')->with('success', 'Settings updated successfully.');
    }

    public function emailSetting()
    {
        return view('generalsetting::email', [
            'pageType' => 'withHeader',
        ]);
    }

    public function mailChimpSetting()
    {
        return view('generalsetting::mail_chimp', [
            'pageType' => 'withHeader',
        ]);
    }

    public function subscribeOrUpdateNewsletter(Request $request)
    {
        try {
            $request->validate([
                'fname' => 'required|string',
                'lname' => 'required|string',
                'address' => 'required|string',
                'email' => 'required|email',
                'country_code' => 'required',
                'phone' => 'required',
            ]);

            $phone = $request->get('country_code') . $request->get('phone');
            $city = explode(',', $request->get('address'))[0];
            $country = explode(',', $request->get('address'))[1];

            Newsletter::subscribeOrUpdate($request->get('email'), [
                'FNAME' => $request->get('fname'),
                'LNAME' => $request->get('lname'),
                'PHONE' => $phone,
                'ADDRESS' => [
                    'addr1' => '-',
                    'addr2' => '',
                    'city' => $city,
                    'state' => '-',
                    'zip' => '-',
                    'country' => $country
                ],
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Your are now subscribe in our newsletter.'
            ]);
            // return redirect()->route('home')->with('newsletter-subs-success', 'Settings updated successfully.');
        } catch (\Throwable $th) {
            // return redirect()->route('home')->with('newsletter-subs-error', 'Settings updated successfully.');
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong, Please try again.',
                'error' => $th,
            ]);
        }
    }

    public function footerSetting()
    {
        return view('generalsetting::footer_setting', [
            'pageType' => 'withHeader',
        ]);
    }
}
