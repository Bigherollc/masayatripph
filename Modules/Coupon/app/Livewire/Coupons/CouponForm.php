<?php

namespace Modules\Coupon\Livewire\Coupons;

use App\Services\StorageService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\Coupon\Models\Coupon;
use Modules\Coupon\Models\CouponCategory;
use Intervention\Image\Laravel\Facades\Image;
use Modules\StorageSetting\Models\StorageSetting;

class CouponForm extends Component
{

    public $id;
    use WithFileUploads;

    public $name, $expire_at, $type, $value, $min_amount, $max_amount, $usage_limit;
    public $category, $status, $button_label, $button_link, $description;
    public $products = [];
    public $image;
    public $image_url;
    public $coupon;


    public $status_list;

    public $type_list;

    public $category_list;

    public $product_list;

    public $featured_image = [];
    public $removed_images = [];
    public $featured_image_url = [];

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'expire_at' => 'required|date|after:today',
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'category' => 'required',
            'status' => 'required|in:active,inactive',
            'button_label' => 'nullable|string|max:255',
            'button_link' => 'nullable|url|max:255',
            'description' => 'required|string',
            'products' => 'nullable',
            'featured_image' => 'required_if:image_url,null|max:2048',
        ];
    }
    public function render()
    {
        return view('coupon::livewire.admin.coupon.coupon-form');
    }

    public function mount($coupon = null)
    {
        $this->product_list = Coupon::$PRODUCTS;
        $this->status_list = Coupon::$STATUS;
        $this->category_list = CouponCategory::orderBy('name')->get()->map(function ($category) {
            return [
                'value' => $category->id,
                'title' => $category->name,
            ];
        })->toArray();
        // dd(CouponCategory::orderBy('name')->get());
        $this->type_list = COUPON::$TYPES;

        if ($coupon) {
            $this->coupon = $coupon;
            $this->id = $coupon->id;
            $this->name = $coupon->name;
            $this->expire_at = $coupon->expire_at;
            $this->type = $coupon->type;
            $this->value = $coupon->value;
            $this->min_amount = $coupon->min_amount;
            $this->max_amount = $coupon->max_amount;
            $this->usage_limit = $coupon->usage_limit;
            $this->category = $coupon->category_id;
            $this->status = $coupon->status;
            $this->button_label = $coupon->button_label;
            $this->button_link = $coupon->button_link;
            $this->description = $coupon->description;
            $this->products = $coupon->products;
            $this->image_url = $coupon->image;
            $this->featured_image_url = [$coupon->image];
        }
    }

    public function create()
    {

        $this->validate();

        if ($this->image) {
            $path = $this->image->store('uploads/coupons', 'public');
        } else {
            $path = $this->image_url;
        }

        $couponData = [
            'name' => $this->name,
            'expire_at' => $this->expire_at,
            'type' => $this->type,
            'value' => $this->value,
            'min_amount' => $this->min_amount,
            'max_amount' => $this->max_amount,
            'usage_limit' => $this->usage_limit,
            'category_id' => (int) $this->category,
            'status' => $this->status,
            'button_label' => $this->button_label,
            'button_link' => $this->button_link,
            'description' => $this->description,
            'products' => $this->products,
            'image' => $path,
            'is_dining' => $this->products == 'dining' ? true : false,
        ];

        // Create or update coupon
        $coupon = $this->id
            ? tap($this->coupon)->update($couponData)
            : Coupon::create($couponData);

        // Save featured images (assuming it's multiple)
        $baseImgPath = 'coupon_images/';
        
        if (!empty($this->featured_image)) {
            foreach ($this->featured_image as $image) {
                $fileName = time() . '_' . $image->getClientOriginalName();                

                $upload = $image;                    
                $image = Image::read($image); 

                
                $originalWidth = $image->width();
                $originalHeight = $image->height();
                
                $image = $image->resize(
                    intval($originalWidth * 0.5),
                    intval($originalHeight * 0.5)
                );                    
                

                $savedPath = StorageService::storeToMultipleDisk(
                    $baseImgPath . $fileName,
                    $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                );   
                
                // Update the coupon's image path — you might want to store as JSON/array if multiple
                $coupon->update([
                    'image' => $savedPath,
                ]);
            }
        }

        return redirect()->to('/coupons');
    }

    public function save()
    {
        $path = $this->image->store('images', 'public');

        session()->flash('message', 'Image uploaded successfully: ' . $path);
    }

    public function cancel()
    {
        $this->reset();
    }

    public function removeFeaturedImage()
    {

        $this->featured_image = [];
    }
}
