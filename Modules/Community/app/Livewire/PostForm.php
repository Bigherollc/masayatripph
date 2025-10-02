<?php

namespace Modules\Community\Livewire;

use App\Models\Country;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostMedia;
use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;

class PostForm extends Component
{
    use WithFileUploads;

    public $post;
    public $id;
    public $title;
    public $description;
    public $category_id;
    public $status = '0';
    public $city;
    public $country;
    public $countries = [];
    public $users = [];
    public $is_featured = false;
    public $media = [];
    public $media_file;

    public $category_list;
    public $status_list = [
        '0' => 'Draft',
        '1' => 'Published',
    ];

    public function rules()
    {
        return [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:posts_category,id',
            'status'      => 'required|in:0,1,published',
            'city'        => 'nullable|string|max:255',
            'country'     => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'media_file'=> 'nullable|image|max:2048',
        ];
    }

    public function mount($post = null)
    {
        $this->category_list = PostCategory::orderBy('name')->get();
        $this->countries = Country::get();
        $this->users = User::get();
        if ($post) {
            $this->post = $post;
            $this->id = $post->id;
            $this->title = $post->title;
            $this->description = $post->description;
            $this->category_id = $post->category_id;
            $this->status = $post->status;
            $this->city = $post->city;
            $this->country = $post->country;
            $this->is_featured = $post->is_featured;
            $this->media = $post->media;
        }
    }

    public function save()
    {    $description = request()->input('description', $this->description);
        // dd($description);
        $this->validate();
        // dd($this->description);
        $data = [
            'title'       => $this->title,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'status'      => $this->status,
            'city'        => $this->city,
            'country'     => $this->country,
            'is_featured' => $this->is_featured,
            // 'user_id'     => auth()->id(),
        ];

        if ($this->id) {
            $post = Post::findOrFail($this->id);
            $post->update($data);
        } else {
            $post = Post::create($data);
        }

        // Handle media uploads
        if (!empty($this->media_file)) {
                $path = $this->media_file->store('uploads/posts', 'public');
                PostMedia::create([
                    'post_id'     => $post->id,
                    'media_type'  => 'image',
                    'file_path'   => $path,
                    'caption'     => null,
                    'order_index' => 0
                ]);
        }

        session()->flash('success', $this->id ? 'Post updated successfully.' : 'Post created successfully.');
        return redirect()->route('community.index');
    }


    public function cancel()
    {
        return redirect()->route('community.index');
    }

    public function render()
    {
        return view('community::livewire.forms.community-form');
    }
}
