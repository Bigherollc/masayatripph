<?php

namespace Modules\Membership\Models;

use Illuminate\Database\Eloquent\Model;


class MembershipPlan extends Model
{

    protected $fillable = [
        'name',
        'description',
    ];

    public function privileges()
    {
        return $this->belongsToMany(
            MembershipPrivilege::class,
            'membership_plan_privilege',
            'membership_plan_id',
            'membership_privilege_id'
        );
    }


}
