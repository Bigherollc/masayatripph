<?php

namespace Modules\MasayaPoints\Services;

use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class MasayaPointsService
{

    public function add($user_id,$points,$description)
    {

        $masaya_points = MasayaPoints::firstOrCreate(['user_id' => $user_id]);

        $masaya_points_history = new MasayaPointsTransaction;
        $masaya_points_history->user_id =  $user_id;
        $masaya_points_history->from = $masaya_points->available_points ?? 0;
        $masaya_points_history->to =  ($masaya_points->available_points ?? 0) + $points;
        $masaya_points_history->description = $description;
        $masaya_points_history->save();

        $masaya_points->total_points = ($masaya_points->total_points ?? 0)  + $points;
        $masaya_points->available_points = ($masaya_points->available_points ?? 0) + $points;
        $masaya_points->save();

        return true;
    }

    public function deduct($user_id,$points,$description)
    {
        $masaya_points = MasayaPoints::where('user_id', $user_id)->first();
        if($masaya_points && $masaya_points->available_points >=  $points){

            $masaya_points_history = new MasayaPointsTransaction;
            $masaya_points_history->user_id =  $user_id;
            $masaya_points_history->from = $masaya_points->available_points;
            $masaya_points_history->to =  $masaya_points->available_points - $points;
            $masaya_points_history->description = $description;
            $masaya_points_history->save();

            $masaya_points->available_points -= $points;
            $masaya_points->used_points += $points;
            $masaya_points->save();

            return true;
        }

        return false;
    }
}
