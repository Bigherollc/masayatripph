<?php

namespace App\Models;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Modules\Coupon\Models\Coupon;
use Modules\Dining\Models\UserVoucher;
use Modules\Membership\Models\MembershipPlan;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\Membership\Models\MembershipUser;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\RestaurantManagers\Models\RestaurantManager;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, HasRoles;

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
        'facebook_id',
        'otp',
        'has_first_post_reward'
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
    ];

    protected $appends = ['name', 'annual_spending', 'encrypted_id', 'role_names'];

    public function getNameAttribute()
    {
        return "{$this->firstName} {$this->lastName}";
    }




    public function sendPasswordResetNotification($token)
    {
        ResetPassword::createUrlUsing(function ($notifiable, string $token) {
            return url('reset-password/' . $token . '?email=' . $this->email);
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
        return $this->hasOne(MembershipUser::class, 'user_id');   // Foreign key on MembershipUser table (to MembershipPlan)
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

    public function masayaPoints()
    {
        return $this->hasOne(MasayaPoints::class, 'user_id', 'id');
    }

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
            ->where('isRedeemed', false);
    }

    public function diningVouchers()
    {
        return $this->hasMany(UserVoucher::class, 'user_id', 'id')
            ->with('voucherRestaurant')
            ->where('is_redeem', false)
            ->where('status', 'confirmed');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'userId', 'id');
    }

    public function getAnnualSpendingAttribute()
    {
        return $this->transactions()
            ->whereHas('transactionStatus', function ($query) {
                $query->where('transactionStatus', 'Paid');
            })->where('created_at', '>=', now()->subYear())
            ->sum('amountPaid') ?? 0;
    }

    public function getEncryptedIdAttribute()
    {
        return Crypt::encryptString($this->id);
    }

    public function getRoleNamesAttribute()
    {
        return $this->getRoleNames()->first();
    }

    public function hasMembership(): bool
    {
        return $this->hasMany(MembershipUser::class, 'user_id', 'id')->exists();
    }


    public function membership(): HasOne
    {
        return $this->hasOne(MembershipUser::class, 'user_id', 'id');
    }

    /**
     * Get the restaurant manager records for this user.
     */
    public function restaurantManagers()
    {
        return $this->hasMany(RestaurantManager::class, 'user_id', 'id');
    }

    /**
     * Check if the user is a restaurant manager.
     */
    public function isRestaurantManager(): bool
    {
        return $this->restaurantManagers()->active()->exists();
    }

    /**
     * Get the primary restaurant this user manages.
     */
    public function primaryRestaurant()
    {
        return $this->restaurantManagers()->primary()->active()->first()?->restaurant;
    }


    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id', 'id');
    }
}
