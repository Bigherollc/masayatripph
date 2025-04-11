<?php

namespace Modules\Membership\Livewire\Membership;

use Livewire\Attributes\Rule;
use Livewire\Component;
use Modules\Membership\Models\MembershipPlan;
use Modules\Membership\Models\MembershipPrivilege;

class FormMembershipPlan extends Component
{
    public $id;

    #[Rule('required|max:255')]
    public $name = '';

    #[Rule('nullable|max:1000')]
    public $description = '';

    #[Rule('nullable')]
    public $privileges = [];

    #[Rule('nullable|max:1000')]
    public $discount_rate = '';

    #[Rule('nullable|max:1000')]
    public $points_multiplier = '';

    #[Rule('nullable|max:1000')]
    public $annual_threshold = '';

    #[Rule('boolean')]
    public $is_range = 0;

    #[Rule('nullable|max:1000')]
    public $to_annual_threshold = '';

    public function createMembershipPlan()
    {
        $this->validate();

        if ($this->id) {
            $plan = MembershipPlan::findOrFail($this->id);
            $plan->update([
                'name' => $this->name,
                'description' => $this->description,
                'annual_threshold' => $this->annual_threshold,
                'is_range' => $this->is_range,
                'to_annual_threshold' => $this->to_annual_threshold
            ]);
            $plan->privileges()->sync($this->privileges);
            session()->flash('success', 'Membership plan updated successfully.');
        } else {
            $plan = MembershipPlan::create([
                'name' => $this->name,
                'description' => $this->description,
                'annual_threshold' => $this->annual_threshold,
                'is_range' => $this->is_range,
                'to_annual_threshold' => $this->to_annual_threshold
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

    public function toggle()
    {
        $this->is_range = $this->is_range ? 0 : 1;
    }

    public function mount($id = null)
    {
        if ($id) {
            $plan = MembershipPlan::findOrFail($id);
            $this->id = $plan->id;
            $this->name = $plan->name;
            $this->description = $plan->description;
            // $this->discount_rate = $plan->discount_rate;
            // $this->points_multiplier = $plan->points_multiplier;
            $this->annual_threshold = $plan->annual_threshold;
            $this->is_range = $plan->is_range;
            $this->to_annual_threshold = $plan->to_annual_threshold;
            $this->privileges = $plan->privileges()->pluck('membership_privileges.id')->toArray();
        }
    }

    public function render()
    {
        $privilege_list = MembershipPrivilege::select(['id', 'name'])->get();

        return view('membership::livewire.membership-plan.form-membership-plan', ['privilege_list' => $privilege_list]);
    }
}
