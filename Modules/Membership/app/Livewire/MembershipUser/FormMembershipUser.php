<?php


namespace Modules\Membership\Livewire\MembershipUser;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Livewire\Component;
use Modules\Membership\Models\MembershipPrivilege;
use function Symfony\Component\Translation\t;


class FormMembershipUser extends Component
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
            $users = MembershipPrivilege::findOrFail($this->id);
            $users->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Membership user updated successfully.');
        } else {
            MembershipPrivilege::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Membership user created successfully.');
        }

        $this->reset();
    }

    public function create()
    {
        $this->createMembershipPrivileges();
        return redirect()->to('/admin/membership/users');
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
            $users = MembershipPrivilege::findOrFail($id);
            $this->id = $users->id;
            $this->name = $users->name;
            $this->description = $users->description;
        }
    }
    public function render()
    {
        $data = MembershipPrivilege::paginate(10);
        return view('membership::livewire.membership-user.form-membership-user');
    }

}
