<?php


namespace Modules\Membership\Livewire\Membership;

use App\Models\User;
use Livewire\Attributes\Rule;
use Livewire\WithPagination;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use function Symfony\Component\Translation\t;


class FormMembershipPlan extends Component
{
    public $id;
    #[Rule('required|max:255')]
    public $name = '';

    #[Rule('required|max:1000')]
    public $description = '';

    public function createMembershipPlan()
    {
        $this->validate();

        if ($this->id) {
            $plan = MembershipPlan::findOrFail($this->id);
            $plan->update([
                'name' => $this->name,
                'description' => $this->description,
            ]);
            session()->flash('success', 'Membership plan updated successfully.');
        } else {
            MembershipPlan::create([
                'name' => $this->name,
                'description' => $this->description,
            ]);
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
        info($id);
        if ($id) {
            $plan = MembershipPlan::findOrFail($id);
            $this->id = $plan->id;
            $this->name = $plan->name;
            $this->description = $plan->description;
        }
    }
    public function render()
    {
        $data = MembershipPlan::paginate(10);
        return view('membership::livewire.membership-plan.form-membership-plan');
    }

}
