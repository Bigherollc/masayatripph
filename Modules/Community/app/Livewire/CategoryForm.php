<?php

namespace Modules\Community\Livewire;

use App\Models\PostCategory;
use Livewire\Component;
use Illuminate\Support\Str;

class CategoryForm extends Component
{
    public $category;
    public $id;
    public $name;
    public $slug;

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', // only lowercase letters, numbers, hyphens
                'unique:posts_category,slug,' . $this->id
            ],
        ];
    }

    public function messages()
    {
        return [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, and hyphens.',
            'slug.unique' => 'This slug is already taken.',
        ];
    }

    public function mount($category = null)
    {
        if ($category) {
            $this->category = $category;
            $this->id = $category->id;
            $this->name = $category->name;
            $this->slug = $category->slug;
        }
    }

    public function updatedName($value)
    {
        if (!$this->slug) {
            $this->slug = Str::slug($value);
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name'   => $this->name,
            'slug'   => Str::slug($this->slug),
        ];

        if ($this->id) {
            $category = PostCategory::findOrFail($this->id);
            $category->update($data);
        } else {
            $category = PostCategory::create($data);
        }

        session()->flash('success', $this->id ? 'Category updated successfully.' : 'Category created successfully.');
        return redirect()->route('community.category.index');
    }

    public function cancel()
    {
        return redirect()->route('community.category.index');
    }

    public function render()
    {
        return view('community::livewire.forms.category.category-form');
    }
}
