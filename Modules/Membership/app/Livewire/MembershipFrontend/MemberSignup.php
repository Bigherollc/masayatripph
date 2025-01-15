<?php

namespace Modules\Membership\Livewire\MembershipFrontend;

use App\Models\CountryPhoneCode;
use App\Models\User;
use Modules\Membership\Models\MembershipUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Twilio\Rest\Client;

class MemberSignup extends Component
{

    public $plan;

    public $signup_step = 1;
    public $membership_number = '';

    public $max = 1;

    public $otp = [];

    public $verification_code = '';

    #[Rule('required|max:15')]
    public $phone = '';

    #[Rule('required|max:255')]
    public $first_name = '';

    #[Rule('required|max:255')]
    public $last_name = '';

    #[Rule('required|max:15')]
    public $title = '';

    #[Rule('required|max:255|email|unique:users,email')]
    public $email = '';

    #[Rule('required|max:255')]
    public $password = '';

    #[Rule('required|max:255')]
    public $agree = '';

    #[Rule('nullable|max:255')]
    public $subscribe = '';

    #[Rule('required|max:255')]
    public $code = '+63';

    #[Rule('required|max:255')]
    public $birthday = '';

    public $title_options = [
        ['value' => 'Mr', 'title' => 'Mr'],
        ['value' => 'Mrs', 'title' => 'Mrs'],
        ['value' => 'Ms', 'title' => 'Ms'],
        ['value' => 'Miss', 'title' => 'Miss'],
    ];

    protected $messages = [
        'phone.required' => 'The phone number is required.',
        'phone.max' => 'The phone number must not exceed 15 characters.',
        'first_name.required' => 'Please enter your given name.',
        'first_name.max' => 'The given name must not exceed 255 characters.',
        'last_name.required' => 'Please enter your family name.',
        'last_name.max' => 'The family name must not exceed 255 characters.',
        'title.required' => 'Please select a title.',
        'email.required' => 'The email address is required.',
        'email.email' => 'Please provide a valid email address.',
        'password.required' => 'The password is required.',
        'password.min' => 'The password must be at least 6 characters long.',
        'agree.required' => 'You must agree to the terms and conditions.',
        'agree.boolean' => 'Invalid value for agreement.',
        'birthday.before' => 'You must be at least 18 years old to sign up.',
    ];

    public function mount($plan)
    {
        if (Auth::check()) {
            return Redirect::to('/membership/my-account');
        }

        $this->plan = $plan;
    }

    public function render()
    {
        $countryCodes = CountryPhoneCode::select(['id', 'name', 'phonecode'])
            ->orderBy('name')
            ->get()
            ->map(function ($country) {
                return [
                    'value' => "+$country->phonecode",
                    'title' => "$country->name (+$country->phonecode)",
                ];
            });

        $data = [
            'countries' => $countryCodes ?? [],
            'title_options' => $this->title_options ?? [],
        ];

        return view('membership::livewire.membership-signup.membership-signup', $data);
    }

    public function step($step)
    {
        if ($step === $this->signup_step + 1) {
            // Validate current step before proceeding
            $this->validateCurrentStep();
            $this->signup_step = $step;

            if ($step > $this->max) {
                $this->max = $step;
            }
        }
        if ($step <= $this->max) {
            $this->signup_step = $step;
        }
        if ($step == 5) {
            $this->sendOTP();
        }
        if ($step > 5) {
            $this->signup();
        }
    }

    public function back()
    {
        $this->signup_step -= 1;
    }

    public function validateCurrentStep()
    {
        $rules = [];
        switch ($this->signup_step) {
            case 1:
                $rules = ['phone' => 'required|max:15'];
                break;
            case 2:
                $rules = [
                    'title' => 'required|max:15',
                    'first_name' => 'required|max:255',
                    'last_name' => 'required|max:255',
                    'birthday' => ['required', 'date', 'before:' . now()->subYears(18)->format('Y-m-d')],
                ];
                break;
            case 3:
                $rules = ['email' => 'required|email|max:255|email|unique:users,email'];
                break;
            case 4:
                $rules = [
                    'password' => 'required|min:6|max:255',
                    'agree' => 'required|boolean',
                ];
                break;
            case 5:
                $rules = [
                    'otp' => 'required|min:6|max:255',
                ];
                break;
        }
        $this->validate($rules);
    }

    public function completeSighUp()
    {

        if (count($this->otp) === 6 && !in_array(null, $this->otp, true)) {
            if(is_array($this->otp)){
                $otpValue = implode('', $this->otp);
            }
            else{
                $otpValue = $this->otp;
            }
            if ((int)$otpValue === (int)$this->verification_code) {

                $user = User::create([
                    'title' => $this->title,
                    'firstName' => $this->first_name,
                    'lastName' => $this->last_name,
                    'email' => $this->email,
                    'mobileNumber' => ltrim($this->phone, '0'),
                    'phoneCode' => ltrim($this->code, '+'),
                    'password' => bcrypt($this->password),
                    'subscribe' => $this->subscribe,
                    'userTypeId' => 3,
                    'membership_number' => $this->generateUniqueMembershipNumber(),
                ]);


                MembershipUser::create([
                    'user_id' => $user->id,
                    'plan_id' => $this->plan->id
                ]);

                Auth::login($user);
                $this->reset();
                return redirect()->to('/membership/welcome');

            } else {
                $this->addError('otp', 'The verification code is incorrect.');
            }
        } else {
            $this->addError('otp', 'Please fill in all OTP fields.');
        }
    }

    private function generateUniqueMembershipNumber()
    {
        do {
            $number = random_int(1000000000, 9999999999);
        } while (User::where('membership_number', $number)->exists());

        return $number;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function sendOTP()
    {
        $this->verification_code = random_int(100000, 999999);
        $receiver = $this->code . '' . ltrim($this->phone, '0');
        $token = config('app.twilio_token');
        $sid = config('app.twilio_sid');
        $sender = config('app.twilio_phone');

        if(config('app.sms_driver') === 'semaphore') {
            Http::post('https://api.semaphore.co/api/v4/otp', [
                'apikey' => config('app.semaphore_key'),
                'number' => $receiver,
                'message' => 'Thank for signing up to Masaya Trip Ph!',
                'code' => $this->verification_code,
            ]);
        }
        if(config('app.sms_driver') === 'twilio') {
            $twilio = new Client($sid, $token);
            $message = $twilio->messages->create($receiver, [
                'from' => $sender,
                'body' => "Your One Time Password is: {$this->verification_code}",
            ]);
        }

    }
}
