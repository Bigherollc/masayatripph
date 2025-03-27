<?php

namespace App\Services;

use App\Models\User;
use Modules\MasayaPoints\Models\MasayaPoints;

class MasayaPointService
{
    public static function getPoints(User $user){
        return $user->availableMasayaPoints;
    }

    public static function setPoints(User $user, $points)
    {
        $masayaPoints = MasayaPoints::firstOrNew(['user_id' => $user->id]);

        $masayaPoints->total_points += $points;
        $masayaPoints->available_points += $points;
        $masayaPoints->save();
    }

    public static function deductPoints(User $user, $points)
    {
        $masayaPoints = MasayaPoints::firstOrNew(['user_id' => $user->id]);


        if ($masayaPoints->available_points < $points) {
            return false;
        }

        // Deduct points
        $masayaPoints->available_points -= $points;
        $masayaPoints->used_points += $points;
        $masayaPoints->save();

        return true;
    }


}
