<?php

namespace Modules\Community\Livewire;

use App\Models\Country;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostMedia;
use App\Models\User;
use App\Services\StorageService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\MasayaPoints\Services\MasayaPointsService;
use Intervention\Image\Laravel\Facades\Image;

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
    public $user_id;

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
            'media_file' => 'nullable|image|max:2048',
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
            $this->user_id = $post->user_id;

        }
    }

    public function save()
    {
        $description = request()->input('description', $this->description);

        $this->validate();

        $data = [
            'title'       => $this->title,
            'description' => $this->description,
            'category_id' => $this->category_id,
            'status'      => $this->status,
            'city'        => $this->city,
            'country'     => $this->country,
            'is_featured' => $this->is_featured,
            'user_id'     => $this->user_id,
        ];

        if ($this->id) {
            $post = Post::findOrFail($this->id);
            $post->update($data);
        } else {
            $post = Post::create($data);
        }

        // Handle media uploads
        if (!empty($this->media_file)) {

            $fileName = $this->media_file->getClientOriginalName();
                $filePath = 'uploads/posts/' . $fileName;

                $upload = $this->media_file;
                $image = Image::read($this->media_file);


                $originalWidth = $image->width();
                $originalHeight = $image->height();

                $image = $image->resize(
                    intval($originalWidth * 0.5),
                    intval($originalHeight * 0.5)
                );

                $savedPath = StorageService::storeToMultipleDisk(
                    $filePath,
                    $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
                );
            // $path = $this->media_file->store('uploads/posts', 'public');
            PostMedia::create([
                'post_id'     => $post->id,
                'media_type'  => 'image',
                'file_path'   => $savedPath,
                'caption'     => null,
                'order_index' => 0
            ]);
        }

        if ($this->status == 1) {
            $user = User::where('id', $this->user_id)->first();

            if ($user && $user->has_first_post_reward == 0) {

                if ($this->status == 1) {
                    $settings = MasayaPointsSetting::first();
                    $rewardAmount = $settings->sharing_reward;

                    if ($rewardAmount > 0) {
                        (new MasayaPointsService)->add($user->id, $rewardAmount, 'First Blog Reward');

                        $user->has_first_post_reward = 1;
                        $user->save();
                    }
                }
            }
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
