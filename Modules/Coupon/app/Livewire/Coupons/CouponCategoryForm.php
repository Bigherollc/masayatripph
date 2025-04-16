<?php

namespace Modules\Coupon\Livewire\Coupons;

use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Coupon\Models\Coupon;
use Modules\Coupon\Models\CouponCategory;


class CouponCategoryForm extends Component
{

    public $id;
    use WithFileUploads;

    public $name,$description;
    public $category;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }
    public function render()
    {
        return view('coupon::livewire.admin.category.coupon-category-form');
    }

    public function mount($category = null)
    {

        if ($category) {
            $this->id = $category->id;
            $this->name = $category->name;
            $this->description = $category->description;
        }
    }

    public function create(){

        $this->validate();

        $couponData = [
            'name' => $this->name,
            'description' => $this->description,
        ];

        if($this->id){
            $this->category->update($couponData);
            session()->flash('success', 'Coupon Category updated successfully.');
        }else{
            CouponCategory::create($couponData);
            session()->flash('success', 'Coupon Category created successfully.');
        }


        return redirect()->to('/coupon/category');
    }



    public function cancel()
    {
        $this->reset();
    }
}
