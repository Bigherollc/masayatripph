<?php

namespace Modules\Membership\Livewire\MembershipUser;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;
use Modules\Membership\Models\MembershipUser;

class FormMembershipUser extends Component
{
    public $id;

    public $plan = '';
    public $phone = '';
    public $first_name = '';
    public $last_name = '';
    public $title = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $birthday = '';

    protected function rules()
    {
        return [
            'plan' => 'required',
            'phone' => 'required|max:15',
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'title' => 'required|max:15',
            'email' => 'required|max:255|email|unique:users,email,' . ($this->id ?? 'NULL'),
            'password' => 'nullable|max:255',
            'password_confirmation' => 'nullable|max:255|same:password',
            'birthday' => 'required|max:255',
        ];
    }

    public $title_options = [
        ['value' => 'Mr', 'title' => 'Mr'],
        ['value' => 'Mrs', 'title' => 'Mrs'],
        ['value' => 'Ms', 'title' => 'Ms'],
        ['value' => 'Miss', 'title' => 'Miss'],
    ];

    public function mount($id = null)
    {
        if ($id) {
            $user = User::with(['profile', 'plan'])->findOrFail($id);
            //dd($user);
            $this->id = $user->id;
            $this->title = $user->title ?? '';
            $this->plan = $user->plan?->id ?? null;
            $this->first_name = $user->firstName ?? '';
            $this->last_name = $user->lastName ?? '';
            $this->email = $user->email ?? '';
            $this->birthday = $user->profile?->birthday ?? null;
            $this->phone = $user->mobileNumber ?? '';
        }
    }

    public function create()
    {
        $this->signup();

        return redirect()->to('/admin/membership/users');
    }


    public function createAnother()
    {
        $this->signup();
    }

    public function cancel()
    {
        $this->reset();
    }


    public function signup()
    {

        if ($this->password !== $this->password_confirmation) {
            throw ValidationException::withMessages(['password' => 'Passwords do not match.']);
        }
        $this->validate();

        $userData = [
            'id' => $this->id,
            'title' => $this->title,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'email' => $this->email,
            'mobileNumber' => ltrim($this->phone, '0'),
            'phoneCode' => '0',
            // 'password' => bcrypt($this->password),
            'subscribe' => false,
            'userTypeId' => 3,
            // 'membership_number' => $this->generateUniqueMembershipNumber()
        ];

        if (!$this->id) {
            $userData['password'] = bcrypt($this->password);
            $userData['membership_number'] = $this->generateUniqueMembershipNumber();
            $user = User::create($userData);
            Customer::create([
                'userId' => $user->id,
                'birthday' => $this->birthday,
            ]);
            MembershipUser::create([
                'user_id' => $user->id,
                'plan_id' => $this->plan
            ]);
        } else {
            $user = User::findOrFail($this->id);
            if ($this->password != '' && $this->password != null) {
                $userData['password'] = bcrypt($this->password);
            }
            $user->update($userData);

            $user->profile->update([
                'birthday' => $this->birthday,
            ]);
            $user->membershipPlan()->update([
                'plan_id' => $this->plan
            ]);
        }


        $this->reset();
        session()->flash('success', 'Membership record created successfully.');
    }
    public function render()
    {
        $plans = MembershipPlan::select(['name', 'id'])->get();
        $plans = $plans->map(function ($plan) {
            return [
                'value' => $plan->id,
                'title' => $plan->name,
            ];
        });

        return view('membership::livewire.membership-user.form-membership-user', ['plans' => $plans]);
    }

    private function generateUniqueMembershipNumber()
    {
        do {
            $number = random_int(1000000000, 9999999999);
        } while (User::where('membership_number', $number)->exists());

        return $number;
    }
}
