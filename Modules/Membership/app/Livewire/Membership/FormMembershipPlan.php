<?php


namespace Modules\Membership\Livewire\Membership;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;
use function Symfony\Component\Translation\t;


class FormMembershipPlan extends Component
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
            $plan = MembershipPlan::findOrFail($this->id);
            $plan->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            $plan->privileges()->sync($this->privileges);
            session()->flash('success', 'Membership plan updated successfully.');
        } else {
            $plan = MembershipPlan::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            $plan->privileges()->sync($this->privileges);
            session()->flash('success', 'Membership plan created successfully.');
        }

        $this->reset();
    }

    public function create()
    {
        $this->createMembershipPlan();
        return redirect()->to('/admin/membership/plan');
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
            $plan = MembershipPlan::findOrFail($id);
            $this->id = $plan->id;
            $this->name = $plan->name;
            $this->description = $plan->description;
            $this->privileges = $plan->privileges()->pluck('membership_privileges.id')->toArray();
        }
    }
    public function render()
    {
        $privilege_list = MembershipPrivilege::select(['id','name'])->get();
        return view('membership::livewire.membership-plan.form-membership-plan',['privilege_list' => $privilege_list]);
    }

}
