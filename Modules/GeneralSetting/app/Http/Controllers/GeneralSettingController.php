<?php

namespace Modules\GeneralSetting\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GeneralSetting;
use Illuminate\Http\Request;

class GeneralSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $generalSetting = GeneralSetting::first();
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
            'dark_logo_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'dark_logo_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'light_logo_1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'light_logo_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $baseImgPath = 'general-setting/';
        $setting = GeneralSetting::firstOrNew();

        if ($request->hasFile('favicon')) {
            $setting->favicon = $request->file('favicon')->store($baseImgPath . 'favicon', 'public');
        }
        if ($request->hasFile('dark_logo_1')) {
            $setting->dark_logo_1 = $request->file('dark_logo_1')->store($baseImgPath . 'dark_logo_1', 'public');
        }
        if ($request->hasFile('dark_logo_2')) {
            $setting->dark_logo_2 = $request->file('dark_logo_2')->store($baseImgPath . 'dark_logo_2', 'public');
        }
        if ($request->hasFile('light_logo_1')) {
            $setting->light_logo_1 = $request->file('light_logo_1')->store($baseImgPath . 'light_logo_1', 'public');
        }
        if ($request->hasFile('light_logo_2')) {
            $setting->light_logo_2 = $request->file('light_logo_2')->store($baseImgPath . 'light_logo_2', 'public');
        }

        $setting->site_name = $request->site_name;
        $setting->tagline = $request->tagline;
        $setting->meta_tags = $request->meta_tags;
        $setting->meta_description = $request->meta_description;
        $setting->save();

        return redirect()->route('general-setting.index')->with('success', 'Settings updated successfully.');
    }
}
