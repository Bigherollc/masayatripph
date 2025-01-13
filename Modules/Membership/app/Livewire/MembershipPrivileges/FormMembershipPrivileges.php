<?php

namespace Modules\Membership\Livewire\MembershipPrivileges;

use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Membership\Models\MembershipPrivilege;

class FormMembershipPrivileges extends Component
{
    public $id;

    #[Rule('required|max:255')]
    public $name = '';

    #[Rule('required|max:1000')]
    public $description = '';

    #[Rule('required|max:255')]
    public $icon = '';

    public function createMembershipPrivileges()
    {
        $this->validate();

        if ($this->id) {
            $privileges = MembershipPrivilege::findOrFail($this->id);
            $privileges->update([
                'name' => $this->name,
                'description' => $this->description,
                'icon' => $this->icon,
            ]);
            session()->flash('success', 'Membership privileges updated successfully.');
        } else {
            MembershipPrivilege::create([
                'name' => $this->name,
                'description' => $this->description,
                'icon' => $this->icon,
            ]);
            session()->flash('success', 'Membership privileges created successfully.');
        }

        $this->reset();
    }

    public function create()
    {
        $this->createMembershipPrivileges();

        return redirect()->to('/admin/membership/privileges');
    }

    public function createAnother()
    {
        $this->createMembershipPrivileges();
    }

    public function cancel()
    {
        $this->reset();
    }

    public function mount($id = null)
    {
        info($id);
        if ($id) {
            $privileges = MembershipPrivilege::findOrFail($id);
            $this->id = $privileges->id;
            $this->name = $privileges->name;
            $this->description = $privileges->description;
            $this->icon = $privileges->icon;
        }
    }

    public function render()
    {
        $data = MembershipPrivilege::paginate(10);

        return view('membership::livewire.membership-privileges.form-membership-privileges');
    }
}
