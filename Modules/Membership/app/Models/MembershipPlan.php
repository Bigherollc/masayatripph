<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Membership\Database\Factories\MembershipPlanFactory;

class MembershipPlan extends Model
{

    protected $fillable = [
        'name',
        'description',
    ];


}
