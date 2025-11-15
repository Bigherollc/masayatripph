<?php

namespace Modules\GeneralSetting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use App\Traits\Actions;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\GeneralSetting\Models\SocialLogin;
use Modules\StorageSetting\Models\StorageSetting;
use Spatie\Newsletter\Facades\Newsletter;
use Throwable;
use Modules\Membership\Models\MembershipPlan;

class GeneralSettingController extends Controller
{

    use Actions;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generalSetting = GeneralSetting::where('category', 'site_settings')->first();
        $membershipPlans = MembershipPlan::orderBy('annual_threshold')->orderBy('to_annual_threshold')->get();

        return view('generalsetting::index', [
            'pageType' => 'withHeader',
            'generalSetting' => $generalSetting,
            'membershipPlans' => $membershipPlans
        ]);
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

        $baseImgPath = 'general-setting/';

        $siteSetting = GeneralSetting::firstOrNew(['category' => 'site_settings']);

        $payload = $siteSetting->payload ?? [];

        // Get default storage disk from StorageSetting
        $diskName = StorageSetting::getDefaultDisk();

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');

            $payload['favicon'] = $file->storeAs($baseImgPath . 'favicon', time() . '_' . $file->getClientOriginalName(), $diskName);
        }
        if ($request->hasFile('header_dark_logo')) {
            $file = $request->file('header_dark_logo');
            $payload['header_dark_logo'] = $file->storeAs($baseImgPath . 'header_dark_logo', time() . '_' . $file->getClientOriginalName(), $diskName);
        }
        if ($request->hasFile('header_light_logo')) {
            $file = $request->file('header_light_logo');
            $payload['header_light_logo'] = $file->storeAs($baseImgPath . 'header_light_logo', time() . '_' . $file->getClientOriginalName(), $diskName);
        }
        if ($request->hasFile('footer_dark_logo')) {
            $file = $request->file('footer_dark_logo');
            $payload['footer_dark_logo'] = $file->storeAs($baseImgPath . 'footer_dark_logo', time() . '_' . $file->getClientOriginalName(), $diskName);
        }
        if ($request->hasFile('footer_light_logo')) {
            $file = $request->file('footer_light_logo');
            $payload['footer_light_logo'] = $file->storeAs($baseImgPath . 'footer_light_logo', time() . '_' . $file->getClientOriginalName(), $diskName);
        }

        $payload['site_name'] = $request->site_name;
        $payload['tagline'] = $request->tagline;
        $payload['meta_tags'] = $request->meta_tags;
        $payload['meta_description'] = $request->meta_description;
        $payload['otp'] = $request->otp == "on" ? 1 : 0;
        $payload['default_plan'] = $request->plan_id ?? '';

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

    public function brevoSetting()
    {
        return view('generalsetting::brevo', [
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


    public function addBrevoContact(Request $request)
    {
        $generalSetting = GeneralSetting::where('category', 'brevo_setting')->first();
        if ($generalSetting && isset($generalSetting->payload['brevo_api_key'])) {
            $api_key = Crypt::decryptString($generalSetting->payload['brevo_api_key']);
            $config = \Brevo\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', $api_key);
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // $config = Brevo\Client\Configuration::getDefaultConfiguration()->setApiKeyPrefix('api-key', 'Bearer');
            // Configure API key authorization: partner-key
            $config = \Brevo\Client\Configuration::getDefaultConfiguration()->setApiKey('partner-key', $api_key);
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // $config = Brevo\Client\Configuration::getDefaultConfiguration()->setApiKeyPrefix('partner-key', 'Bearer');

            $apiInstance = new \Brevo\Client\Api\ContactsApi(
                // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
                // This is optional, `GuzzleHttp\Client` will be used as default.
                new \GuzzleHttp\Client(),
                $config
            );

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

                $createContact = new \Brevo\Client\Model\CreateContact([
                    'email' => $request->get('email'),
                    'updateEnabled' => true,
                    'attributes' => [
                        'FIRSTNAME' => $request->get('fname'),
                        'LASTNAME' => $request->get('lname'),
                        'SMS' => $phone,
                        'ADDRESS' => [
                            'city' => $city,
                            'country' => $country
                        ],
                    ],
                    'listIds' => [1]
                ]);

                $result = $apiInstance->createContact($createContact);
                return response()->json([
                    'success' => true,
                    'data' => $result,
                    'message' => 'Your are now subscribe in our newsletter.'
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong.',
                    'error' => $e->getMessage(),
                ]);
            }
        }

    }

    public function footerSetting()
    {
        return view('generalsetting::footer_setting', [
            'pageType' => 'withHeader',
        ]);
    }

    public function socialLoginSetting()
    {
        return view('generalsetting::social_login_setting', [
            'pageType' => 'withHeader',
        ]);
    }

    public function updateSocialLogin(Request $request)
    {

        SocialLogin::updateOrCreate(
            ['provider' => $request->input('provider')],
            [
                'client_id' => $request->input('client_id'),
                'client_secret' => $request->input('client_secret'),
                'redirect_url' => $request->input('redirect_url'),
                'status' => $request->input('status')
            ]
        );

        $this->saveAction(auth()->user()->id, 'Social Logins', 'Updated social login settings.');

        return response()->json([
            'success' => true,
            'message' => 'Social Logins updated successfully.'
        ]);
    }
}
