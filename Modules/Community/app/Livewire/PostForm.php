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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // Added for file deletion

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
    public $user_id;
    public $featured_image;
    public $additional_images = [];
    public $featuredImageUrls = [];
    public $additionalImageUrls = [];
    public $category_list;
    public $status_list = [
        '0' => 'Draft',
        '1' => 'Published',
    ];
    public $share_points;

    public function rules()
    {
        return [
            'title'                 => 'required|string|max:255',
            'description'           => 'nullable|string',
            'category_id'           => 'required|exists:posts_category,id',
            'status'                => 'required|in:0,1',
            'city'                  => 'nullable|string|max:255',
            'country'               => 'nullable|string|max:255',
            'is_featured'           => 'boolean',
            'user_id'               => 'nullable|exists:users,id',
            'featured_image'        => 'nullable|image|max:2048', // 2MB Max
            'additional_images.*'   => 'nullable|image|max:2048', // 2MB Max per image
            'share_points'          => 'nullable|integer|min:1|max:100000',
        ];
    }

    public function mount($post = null)
    {
        $this->category_list = PostCategory::orderBy('name')->get();
        $this->countries = Country::get();
        $this->users = User::select('id', 'firstName', 'lastName')->get();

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
            $this->user_id = $post->user_id;
            $this->share_points = $post->share_points;

            $existingMedia = $post->media()->orderBy('order_index')->get();

            $featured = $existingMedia->where('is_featured', 1)->first() ?? $existingMedia->first();

            if ($featured) {
                $this->featuredImageUrls = [['id' => $featured->id, 'imagePath' => $featured->file_path]];
            }

            $this->additionalImageUrls = $existingMedia
                ->reject(fn($media) => $media->id === optional($featured)->id)
                ->map(fn($media) => ['id' => $media->id, 'imagePath' => $media->file_path])
                ->values() // Re-index collection
                ->toArray();
        }
    }

    private function processAndStoreImage($file, $post_id, $media_type, $order_index = 0, $is_featured = 0)
    {
        $fileName = $file->getClientOriginalName();
        $filePath = 'uploads/posts/' . time() . '_' . $fileName;

        $image = Image::read($file);
        $originalWidth = $image->width();

        // OPTIMIZATION: Use scaleDown to resize by 50% width while maintaining aspect ratio.
        // The original method would stretch/squash the image.
        $image = $image->scaleDown(width: intval($originalWidth * 0.5));

        $savedPath = StorageService::storeToMultipleDisk(
            $filePath,
            $image->encodeByExtension($file->getClientOriginalExtension(), quality: 70)
        );

        PostMedia::create([
            'post_id'     => $post_id,
            'media_type'  => $media_type,
            'file_path'   => $savedPath,
            'caption'     => null,
            'order_index' => $order_index,
            'is_featured' => $is_featured,
        ]);

        return $savedPath;
    }

    public function save()
    {
        // CLEANUP: Removed redundant line:
        // $this->description = request()->input('description', $this->description);
        // The TinyMCE JS setup with @this.set() already handles this.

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
            'share_points' => $this->share_points,
        ];

        DB::beginTransaction();

        try {
            if ($this->id) {
                $post = Post::findOrFail($this->id);
                $post->update($data);
            } else {
                $post = Post::create($data);
                $this->id = $post->id;
            }

            // 1. Handle Featured Image Upload
            if ($this->featured_image) {
                // FIX: Find old media, delete files from storage, then delete records.
                $oldFeaturedMedia = $post->media()->where('is_featured', 1)->get();
                foreach ($oldFeaturedMedia as $media) {
                    Storage::delete($media->file_path);
                    $media->delete();
                }

                $this->processAndStoreImage($this->featured_image, $post->id, 'image', 0, 1);
            }

            // 2. Handle Additional Images Upload
            if (!empty($this->additional_images)) {
                $lastIndex = PostMedia::where('post_id', $post->id)->max('order_index') ?? 0;

                foreach ($this->additional_images as $index => $file) {
                    $this->processAndStoreImage($file, $post->id, 'image', $lastIndex + $index + 1, 0);
                }
            }

            // 3. First Post Reward Logic
            if ($this->status == 1 && $this->user_id) { // Check user_id directly
                $user = User::find($this->user_id);

                if ($user && $user->has_first_post_reward == 0) {
                    $settings = MasayaPointsSetting::first();
                    $rewardAmount = $settings->sharing_reward ?? 0;

                    if ($rewardAmount > 0) {
                        (new MasayaPointsService)->add($user->id, $rewardAmount, 'First Blog Reward');
                        $user->has_first_post_reward = 1;
                        $user->save();
                    }
                }
            }

            DB::commit();
            session()->flash('success', $this->id ? 'Post updated successfully.' : 'Post created successfully.');
            return redirect()->route('community.index');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'An error occurred: ' . $e->getMessage());
            // \Log::error($e); // Uncomment to log errors
            return;
        }
    }

    public function removeFeaturedImage($media_id)
    {
        // FIX: Find media first to get file path, then delete file and record.
        $media = PostMedia::find($media_id);
        if ($media) {
            Storage::delete($media->file_path);
            $media->delete();
            $this->featuredImageUrls = [];
            session()->flash('success_media', 'Featured image removed.');
        } else {
            $this->featuredImageUrls = []; // Still clear UI even if DB record was already gone
        }
    }

    public function removeAdditionalImage($indexOrId)
    {
        // CLEANUP: Simplified logic to handle both new and existing images.

        // Case 1: Removing a new, temporary image (it's an index)
        if (array_key_exists($indexOrId, $this->additional_images)) {
            array_splice($this->additional_images, $indexOrId, 1);
            $this->additional_images = array_values($this->additional_images); // Re-index
            session()->flash('success_media', 'New image removed from queue.');
        }
        // Case 2: Removing an existing, saved image (it's an ID)
        else {
            $media = PostMedia::find($indexOrId);
            if ($media) {
                // FIX: Delete file from storage
                Storage::delete($media->file_path);
                $media->delete();

                // Update the UI array
                $this->additionalImageUrls = collect($this->additionalImageUrls)
                                             ->filter(fn($img) => $img['id'] != $indexOrId)
                                             ->values()
                                             ->toArray();
                session()->flash('success_media', 'Existing additional image removed.');
            }
        }
    }

    public function updated($propertyName)
    {
        // Real-time validation for file uploads
        if (in_array($propertyName, ['featured_image', 'additional_images'])) {
             $this->validateOnly($propertyName);
        }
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
