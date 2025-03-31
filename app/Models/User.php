<?php

namespace App\Models;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Coupon\Models\Coupon;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipTier;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\Membership\Models\MembershipUser;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstName',
        'lastName',
        'countryCode',
        'mobileNumber',
        'email',
        'password',
        'userTypeId',
        'status',
        'phoneCode',
        'subscribe',
        'title',
        'membership_number',
        'google_id',
        'phone', 
        'membership_tier_id', 
        'masaya_points', 
        'is_member', 
        'membership_expires_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'membership_expires_at' => 'datetime',
    ];

    protected $appends = ['name'];

    public function getNameAttribute()
    {
        return "{$this->firstName} {$this->lastName}";
    }




    public function sendPasswordResetNotification($token)
    {
        ResetPassword::createUrlUsing(function ($notifiable, string $token) {
            return url('reset-password/'.$token.'?email='.$this->email);
        });
        $this->notify(new ResetPassword($token));
    }

    public function userRole()
    {
        return $this->hasMany(UserRole::class, 'userId', 'id');
    }

    public function userType()
    {
        return $this->belongsTo(UserType::class, 'userTypeId', 'id');
    }

    public function userPermission()
    {
        return $this->hasManyThrough(UserPermission::class, UserType::class, 'id', 'userTypeId', 'userTypeId', 'id');
    }

    public function actionHistory()
    {
        return $this->hasMany(ActionHistory::class, 'userId', 'id');
    }

    public function voucherSale()
    {
        return $this->hasMany(VoucherSale::class, 'userId', 'id');
    }

    public function hotelUser()
    {
        return $this->hasMany(HotelUser::class, 'userId', 'id');
    }

    public function diningUser()
    {
        return $this->hasMany(DiningUser::class, 'userId', 'id');
    }

    public function customer()
    {
        return $this->hasMany(Customer::class, 'userId', 'id');
    }

    public function profile()
    {
        return $this->hasOne(Customer::class, 'userId', 'id');
    }
    public function plan()
    {
        return $this->hasOneThrough(
            MembershipPlan::class, // The final model you want to access
            MembershipUser::class, // The intermediate model
            'user_id',             // Foreign key on MembershipUser table (to User)
            'id',                  // Local key on MembershipPlan table
            'id',                  // Local key on User table
            'plan_id'              // Foreign key on MembershipUser table (to MembershipPlan)
        );
    }

    public function membershipPlan()
    {
        return $this->hasOne(MembershipUser::class,'user_id') ;   // Foreign key on MembershipUser table (to MembershipPlan)
    }

    public function roomActionHistory()
    {
        return $this->hasMany(RoomActionHistory::class, 'userId', 'id');
    }

    public function hotelUserReview()
    {
        return $this->hasMany(HotelUserReviews::class, 'hotelId', 'id');
    }

    public function isSuperAdmin()
    {
        $superAdmin = UserType::superAdmin();
        foreach ($this->userType()->get() as $type) {
            if ($type->id == $superAdmin) {
                return true;
            }
        }

        return false;
    }

    public function isHotelAdmin()
    {
        $superAdmin = UserType::superAdmin();
        $customer = UserType::customer();
        $diningAdmin = UserType::diningAdmin();
        foreach ($this->userType()->get() as $type) {
            if ($type->id == $customer || $type->id == $superAdmin || $type->id == $diningAdmin) {
                return false;
            }
        }

        return true;
    }

    public function isHotelAttendee()
    {
        foreach ($this->userRole()->get() as $role) {
            if ($role->roleId == 3) {
                return true;
            }
        }

        return false;
    }

    public function isCustomer()
    {
        $customer = UserType::customer();
        foreach ($this->userType()->get() as $type) {
            if ($type->id == $customer) {
                return true;
            }
        }

        return false;
    }

    public function isDiningAdmin()
    {
        $diningAdmin = UserType::diningAdmin();
        foreach ($this->userType()->get() as $type) {
            if ($type->id == $diningAdmin) {
                return true;
            }
        }

        return false;
    }

    public function hotelDetails()
    {
        $hotelUser = HotelUser::with('hotel')->where('userId', $this->id)->first();

        return $hotelUser ?? [];
    }

    public function diningDetails()
    {
        $diningUser = DiningUser::with('restaurant')->where('userId', $this->id)->first();

        return $diningUser ?? [];
    }

    // public function masayaPoints()
    // {
    //     return $this->hasOne(MasayaPoints::class, 'user_id', 'id');
    // }

    public function getAvailableMasayaPointsAttribute()
    {
        if ($this->masayaPoints) {
            return $this->masayaPoints->available_points;
        }
        return 0;
    }

    public function membership_plan()
    {
        return $this->belongsToMany(MembershipPlan::class, 'membership_users', 'user_id', 'plan_id')
            ->with(['privileges'])
            ->latest('membership_users.created_at');
    }
    public function latestMembershipPlan()
    {
        return $this->membership_plan()->latest()->first();
    }
    public function coupons()
    {
        return $this->belongsToMany(Coupon::class, 'user_coupons', 'user_id', 'coupon_id')
            ->where('isRedeemed',false);
    }

    public function membershipTier()
    {
        return $this->belongsTo(MembershipTier::class);
    }
    
    public function hasMembershipPermission($permission)
    {
        if (!$this->is_member || !$this->membershipTier) {
            return false;
        }
        
        return in_array($permission, $this->membershipTier->permissions);
    }
    
    public function applyDiscount($amount)
    {
        if (!$this->is_member || !$this->membershipTier) {
            return $amount;
        }
        
        return $amount * (1 - ($this->membershipTier->discount_rate / 100));
    }
    
    public function earnPoints($basePoints)
    {
        if (!$this->is_member || !$this->membershipTier) {
            return $basePoints;
        }
        
        $this->masaya_points += $basePoints * $this->membershipTier->points_multiplier;
        $this->save();
        
        return $this->masaya_points;
    }

}
