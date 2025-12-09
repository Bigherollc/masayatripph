<?php

namespace App\Services;

use App\Models\User;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class MasayaPointService
{
    public static function getPoints(User $user)
    {
        return $user->availableMasayaPoints;
    }

    public static function setPoints(User $user, $points, $description = "Points Credited")
    {
        $masayaPoints = MasayaPoints::firstOrNew(['user_id' => $user->id]);

        $from_points = $masayaPoints->available_points ?? 0;
        $to_points = $from_points + $points;

        $masayaPoints->total_points += $points;
        $masayaPoints->available_points += $points;
        $masayaPoints->save();

        MasayaPointsTransaction::create([
            'user_id' => $user->id,
            'from' => $from_points,
            'to' => $to_points,
            'description' => $description,
        ]);
    }

    public static function deductPoints(User $user, $points, $description = "Points Redeemed")
    {
        $masayaPoints = MasayaPoints::firstOrNew(['user_id' => $user->id]);

        if ($masayaPoints->available_points < $points) {
            return false;
        }

        $from_points = $masayaPoints->available_points;
        $to_points = $from_points - $points;

        // Deduct points
        $masayaPoints->available_points -= $points;
        $masayaPoints->used_points += $points;
        $masayaPoints->save();

        MasayaPointsTransaction::create([
            'user_id' => $user->id,
            'from' => $from_points,
            'to' => $to_points,
            'description' => $description,
        ]);

        return true;
    }

    public static function revertPoints(User $user, int $points, $description = "Points Reverted")
    {
        $masayaPoints = MasayaPoints::firstOrNew(['user_id' => $user->id]);

        $from_points = $masayaPoints->available_points;
        $to_points = $from_points + $points;

        // Revert the deducted points
        $masayaPoints->available_points += $points;
        $masayaPoints->used_points = max(0, $masayaPoints->used_points - $points);
        $masayaPoints->save();

        MasayaPointsTransaction::create([
            'user_id' => $user->id,
            'from' => $from_points,
            'to' => $to_points,
            'description' => $description,
        ]);
    }
}
