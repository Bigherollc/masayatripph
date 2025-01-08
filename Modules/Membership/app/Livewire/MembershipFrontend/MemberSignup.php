<?php

namespace Modules\Membership\Livewire\MembershipFrontend;

use App\Models\CountryPhoneCode;
use Livewire\Attributes\Rule;
use Livewire\Component;

class MemberSignup extends Component
{
    public $signup_step = 1;
    public $max = 1;

    #[Rule('required|max:15')]
    public $phone = '';

    #[Rule('required|max:255')]
    public $first_name = '';

    #[Rule('required|max:255')]
    public $last_name = '';

    #[Rule('required|max:15')]
    public $title = '';

    #[Rule('required|max:255')]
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
    public $otp = '';

    #[Rule('required|max:255')]
    public $birthday = '';

    public $title_options = [
        ['value' => 'Mr', 'title' => 'Mr'],
        ['value' => 'Mrs', 'title' => 'Mrs'],
        ['value' => 'Ms', 'title' => 'Ms'],
        ['value' => 'Miss', 'title' => 'Miss'],
    ];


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
            $this->signup_step = $step;

            if ($step > $this->max) {
                $this->max = $step;
            }
        }
        if ($step <= $this->max) {
            $this->signup_step = $step;
        }
    }
    public function back()
    {
        $this->signup_step -= 1;
    }
}
