<?php

namespace Modules\Form\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class ImagePicker extends Component
{
    use WithFileUploads;

    public $images = [];
    public $name;
    public $multiple = false;
    public $label;
    public $required = false;

    protected $rules = [
        'images.*' => 'image|max:2048', // 2MB max size
    ];

    public function updatedImages($value)
    {

        $img = [];
        if ($this->multiple) {
            $newImages = is_array($value) ? $value : [$value];

            foreach ($newImages as $image) {
                if (!collect($this->images)->contains(fn($img) => $img->getClientOriginalName() === $image->getClientOriginalName())) {
                    $this->images[] = $image;
                }
            }
        } else {
            $this->images = is_array($value) ? $value : [$value];
        }

        $this->validate();
    }


    public function removeImage($index)
    {
        unset($this->images[$index]);
        $this->images = array_values($this->images);
    }

    public function render()
    {
        return view('form::livewire.image-picker');
    }
}
