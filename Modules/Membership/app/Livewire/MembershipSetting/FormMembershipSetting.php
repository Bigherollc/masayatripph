<?php


namespace Modules\Membership\Livewire\MembershipSetting;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;
use function Symfony\Component\Translation\t;


class FormMembershipSetting extends Component
{
    public $id;
    #[Rule('required|max:255')]
    public $name = '';

    #[Rule('required|max:1000')]
    public $description = '';

    #[Rule('nullable')]
    public $privileges = [];

    public function createMembershipPlan()
    {
        $this->validate();

        if ($this->id) {
            $setting = MembershipPlan::findOrFail($this->id);
            $setting->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            $setting->privileges()->sync($this->privileges);
            session()->flash('success', 'Membership setting updated successfully.');
        } else {
            $setting = MembershipPlan::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            $setting->privileges()->sync($this->privileges);
            session()->flash('success', 'Membership setting created successfully.');
        }

        $this->reset();
    }

    public function create()
    {
        $this->createMembershipPlan();
        return redirect()->to('/admin/membership/setting');
    }

    public function createAnother()
    {
        $this->createMembershipPlan();
    }

    public function cancel()
    {
        $this->reset();
    }

    public function mount($id = null)
    {
        if ($id) {
            $setting = MembershipPlan::findOrFail($id);
            $this->id = $setting->id;
            $this->name = $setting->name;
            $this->description = $setting->description;
            $this->privileges = $setting->privileges()->pluck('membership_privileges.id')->toArray();
        }
    }
    public function render()
    {
        $privilege_list = MembershipPrivilege::select(['id','name'])->get();
        return view('membership::livewire.membership-setting.form-membership-setting',['privilege_list' => $privilege_list]);
    }

}
