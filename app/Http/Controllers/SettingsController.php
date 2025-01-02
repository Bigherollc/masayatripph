<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SettingsRequest;
use App\Models\Banner;
use App\Models\Settings;
use App\Models\Hotel;

class SettingsController extends Controller
{
    public function fetchAllHotelSettings()
    {
        try {
            $settings = Settings::with('hotel')->with('banner')->get();

            return response()->json(['message' => 'success', 'settings' => $settings],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchAllHotels()
    {
        try {
            $settings = Settings::where('status', 1)->get('hotelId');
            $hotelArray = array();
            foreach($settings as $hotelId)
            {
                array_push($hotelArray, $hotelId['hotelId']);
            }

            $hotels = Hotel::whereNotIn('id', $hotelArray)->get();

            return response()->json(['message' => 'success', 'hotels' => $hotels],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeSettings(SettingsRequest $request)
    {
        try {
            $settings = new Settings([
                'hotelId' => $request->input('hotelId'),
                'navBarColor' => $request->input('navBarColor'),
                'tabColor' => $request->input('tabColor'),
                'backgroundColor' => $request->input('backgroundColor'),
                'backgroundImage' => $request->input('backgroundImage'),
                'logo' => $request->input('logo'),
                'fontStyle' => $request->input('fontStyle'),
                'status' => 1,
            ]);
            $settings->save();

            for($i=0; $i<count($request->input('banner'));$i++) {
                $banners = new Banner([
                    'settingsId' => $settings->id,
                    'banner' =>$request->input('banner')[$i]
                ]);
                $banners->save();
            }
        
            return response()->json(['message' => 'Settings Created!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchHotelSettings($id)
    {
        try {
            $settings = Settings::with('hotel')->with('banner')->find($id);

            return response()->json(['message' => 'success', 'settings' => $settings],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateSettings(SettingsRequest $request)
    {
        try {
            if($request->input('background')=="Image") {
                $settings = Settings::find($request->input('id'));
                $settings->hotelId = $request->input('hotelId');
                $settings->navBarColor = $request->input('navBarColor');
                $settings->tabColor = $request->input('tabColor');
                $settings->backgroundColor = '';
                $settings->backgroundImage = $request->input('backgroundImage');
                $settings->logo = $request->input('logo');
                $settings->fontStyle = $request->input('fontStyle');
                $settings->save();
            } else {
                $settings = Settings::find($request->input('id'));
                $settings->hotelId = $request->input('hotelId');
                $settings->navBarColor = $request->input('navBarColor');
                $settings->tabColor = $request->input('tabColor');
                $settings->backgroundColor = $request->input('backgroundColor');
                $settings->backgroundImage = '';
                $settings->logo = $request->input('logo');
                $settings->fontStyle = $request->input('fontStyle');
                $settings->save();
            }
           

            $bannerDelete = Banner::where('settingsId',$request->input('id'))->delete();

            for($i=0; $i<count($request->input('banner'));$i++) {
                if($request->input('banner')[$i]!=null) {
                    $banners = new Banner([
                        'settingsId' => $settings->id,
                        'banner' =>$request->input('banner')[$i]
                    ]);
                    $banners->save();
                }
               
            }
            return response()->json(['message' => 'Settings Updated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function activateSettings($id)
    {
        try {
            $settings = Settings::find($id);
            $settings->status = 1;
            $settings->save();

            return response()->json(['message' => 'Settings Activated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deactivateSettings($id)
    {
        try {
            $settings = Settings::find($id);
            $settings->status = 0;
            $settings->save();

            return response()->json(['message' => 'Settings Deactivated!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteSettings($id)
    {
        try {
            $banners = Banner::where('settingsId', $id)->get();
            foreach($banners as $banner)
            {
                $banner->delete();
            }

            $settings = Settings::find($id);
            $settings->delete();

            return response()->json(['message' => 'Settings Deleted!'],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function fetchSettingsByHotelId($id)
    {
        try {
            $settings = Settings::with('hotel')->with('banner')->where('hotelId', $id)->where('status', 1)->first();

            return response()->json(['message' => 'success', 'settings' => $settings],200);
        }
        catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
