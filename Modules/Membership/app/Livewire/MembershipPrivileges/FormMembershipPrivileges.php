<?php


namespace Modules\Membership\Livewire\MembershipPrivileges;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Livewire\Component;
use Modules\Membership\Models\MembershipPrivilege;
use function Symfony\Component\Translation\t;


class FormMembershipPrivileges extends Component
{
    public $id;
    #[Rule('required|max:255')]
    public $name = '';

    #[Rule('required|max:1000')]
    public $description = '';

    public function createMembershipPrivileges()
    {
        $this->validate();

        if ($this->id) {
            $privileges = MembershipPrivilege::findOrFail($this->id);
            $privileges->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Membership privileges updated successfully.');
        } else {
            MembershipPrivilege::create([
                'name' => $this->name,
                'description' => $this->description,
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
        }
    }
    public function render()
    {
        $data = MembershipPrivilege::paginate(10);
        return view('membership::livewire.membership-privileges.form-membership-privileges');
    }

}
