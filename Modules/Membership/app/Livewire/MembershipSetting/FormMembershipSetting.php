<?php


namespace Modules\Membership\Livewire\MembershipSetting;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;
use Modules\Membership\Models\MembershipSetting;
use function Symfony\Component\Translation\t;


class FormMembershipSetting extends Component
{
    public $id = '';

    #[Rule('required|max:255')]
    public $buy_button_title = '';

    #[Rule('required|max:255')]
    public $upgrade_button_title = '';

    #[Rule('required|max:255')]
    public $renew_button_title = '';

    #[Rule('required|max:255')]
    public $current_button_title = '';


    public function create()
    {
        $validatedData = $this->validate();
        MembershipSetting::create([
            'setting' => $validatedData,
        ]);
        session()->flash('success', 'Membership setting updated successfully.');
    }

    public function cancel()
    {
        $this->reset();
    }

    public function mount()
    {
        $setting = MembershipSetting::latest()->first();
        $this->id = $setting->id;
        $this->buy_button_title = $setting->setting['buy_button_title'];
        $this->upgrade_button_title =$setting->setting['upgrade_button_title'];
        $this->renew_button_title = $setting->setting['renew_button_title'];
        $this->current_button_title = $setting->setting['current_button_title'];
    }
    public function render()
    {
        $privilege_list = MembershipPrivilege::select(['id','name'])->get();
        return view('membership::livewire.membership-setting.form-membership-setting',['privilege_list' => $privilege_list]);
    }

}
