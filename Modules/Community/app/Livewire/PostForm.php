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
use Illuminate\Support\Facades\Storage;
use Modules\StorageSetting\Models\StorageSetting;
use App\Models\Content;
use App\Models\ContentTranslation;
use Modules\Preference\Models\Language;
use App\Services\GeminiTranslator;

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
    public $cover_image;
    public $featuredImageUrls = [];
    public $coverImageUrl = [];
    public $category_list;
    public $status_list = [
        '0' => 'Draft',
        '1' => 'Published',
    ];
    public $share_points = 0;

    public function rules()
    {
        $rules = [
            'title'                 => 'required|string|max:255',
            'description'           => 'nullable|string',
            'category_id'           => 'required|exists:posts_category,id',
            'status'                => 'required|in:0,1',
            'city'                  => 'nullable|string|max:255',
            'country'               => 'nullable|string|max:255',
            'is_featured'           => 'boolean',
            'user_id'               => 'nullable|exists:users,id',
            'share_points'          => 'nullable|integer|min:0|max:100000',
        ];

        // Only validate images when they are being uploaded
        if ($this->featured_image) {
            $rules['featured_image'] = 'image|mimes:jpeg,jpg,png,webp|max:2048';
        }

        if ($this->cover_image) {
            $rules['cover_image'] = 'image|mimes:jpeg,jpg,png,webp|max:2048';
        }

        return $rules;
    }

    public function mount($post = null)
    {
        // Ensure livewire-tmp directory exists
        $livewireTmpPath = storage_path('app/public/livewire-tmp');
        if (!file_exists($livewireTmpPath)) {
            mkdir($livewireTmpPath, 0755, true);
        }

        // Ensure posts directory exists
        $disk = StorageSetting::getDefaultDisk();
        if (!Storage::disk($disk)->exists('uploads/posts')) {
            Storage::disk($disk)->makeDirectory('uploads/posts');
        }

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

            $featured = $existingMedia->where('isPrimary', 1)->first();
            $cover = $existingMedia->where('isPrimary', 0)->first();

            if ($featured) {
                $this->featuredImageUrls = [['id' => $featured->id, 'imagePath' => $featured->file_path]];
            }

            if ($cover) {
                $this->coverImageUrl = ['id' => $cover->id, 'imagePath' => $cover->file_path];
            }
        }
    }

    private function processAndStoreImage($file, $post_id, $media_type, $order_index = 0, $is_featured = 0)
    {
        try {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = 'uploads/posts/' . $fileName;

            // Read and process image with Intervention Image
            $image = Image::read($file);
            $originalWidth = $image->width();

            // Resize to 50% width while maintaining aspect ratio
            if ($originalWidth > 800) {
                $image = $image->scaleDown(width: intval($originalWidth * 0.5));
            }

            // Encode image with quality optimization
            $encodedImage = $image->encodeByExtension($file->getClientOriginalExtension(), quality: 70);

            // Store using StorageService to handle multiple disks
            $savedPath = StorageService::storeToMultipleDisk($filePath, $encodedImage);

            // Create media record
            PostMedia::create([
                'post_id'     => $post_id,
                'media_type'  => $media_type,
                'file_path'   => $savedPath,
                'caption'     => null,
                'order_index' => $order_index,
                'isPrimary' => $is_featured,
            ]);

            \Log::info('Post image uploaded successfully', [
                'post_id' => $post_id,
                'file_path' => $savedPath,
                'is_featured' => $is_featured
            ]);

            return $savedPath;
        } catch (\Exception $e) {
            \Log::error('Failed to process and store image', [
                'error' => $e->getMessage(),
                'post_id' => $post_id
            ]);
            throw $e;
        }
    }

    public function save()
    {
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

            // Handle Featured Image Upload
            if ($this->featured_image) {
                // Delete old featured media
                $oldFeaturedMedia = $post->media()->where('isPrimary', 1)->get();
                foreach ($oldFeaturedMedia as $media) {
                    if (Storage::disk(StorageSetting::getDefaultDisk())->exists($media->file_path)) {
                        Storage::disk(StorageSetting::getDefaultDisk())->delete($media->file_path);
                    }
                    $media->delete();
                }
                $this->processAndStoreImage($this->featured_image, $post->id, 'image', 0, 1);
            }

            // Handle Cover Image Upload
            if ($this->cover_image) {
                // Delete old cover media
                $oldCoverMedia = $post->media()->where('isPrimary', 0)->get();
                foreach ($oldCoverMedia as $media) {
                    if (Storage::disk(StorageSetting::getDefaultDisk())->exists($media->file_path)) {
                        Storage::disk(StorageSetting::getDefaultDisk())->delete($media->file_path);
                    }
                    $media->delete();
                }
                $this->processAndStoreImage($this->cover_image, $post->id, 'image', 1, 0);
            }

            // First Post Reward Logic
            if ($this->status == 1 && $this->user_id) {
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



            // Translation Logic
            $content = Content::where('request_id', $post->id)
                ->where('request_type', 'post')
                ->first();

            if ($content) {
                $hasChanges = $content->title !== $this->title ||
                    $content->description !== $this->description;

                if ($hasChanges) {
                    $content->update([
                        'title' => $this->title,
                        'description' => $this->description,
                        'terms_and_conditions' => '',
                    ]);

                    $languages = Language::where('is_active', 1)
                        ->where('locale', '!=', 'en')
                        ->get();

                    foreach ($languages as $lang) {
                        $translation = (new GeminiTranslator)->translateFields([
                            'title' => $content->title,
                            'description' => $content->description,
                            'terms_and_conditions' => '',
                        ], $lang->name);

                        ContentTranslation::updateOrCreate(
                            [
                                'content_id' => $content->id,
                                'language' => $lang->locale,
                            ],
                            [
                                'title' => $translation['title'],
                                'description' => $translation['description'],
                                'terms_and_conditions' => $translation['terms_and_conditions'] ?? '',
                            ]
                        );
                    }
                }
            } else {
                $content = Content::create([
                    'request_id' => $post->id,
                    'request_type' => 'post',
                    'title' => $this->title,
                    'description' => $this->description,
                    'terms_and_conditions' => '',
                    'language' => 'en',
                ]);

                $languages = Language::where('is_active', 1)
                    ->where('locale', '!=', 'en')
                    ->get();

                foreach ($languages as $lang) {
                    $translation = (new GeminiTranslator)->translateFields([
                        'title' => $content->title,
                        'description' => $content->description,
                        'terms_and_conditions' => '',
                    ], $lang->name);

                    ContentTranslation::create([
                        'content_id' => $content->id,
                        'language' => $lang->locale,
                        'title' => $translation['title'],
                        'description' => $translation['description'],
                        'terms_and_conditions' => $translation['terms_and_conditions'] ?? '',
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', $this->id ? 'Post updated successfully.' : 'Post created successfully.');

            return redirect()->route('community.index');
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Post save failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            session()->flash('error', 'An error occurred: ' . $e->getMessage());
            return;
        }
    }

    public function removeFeaturedImage($media_id)
    {
        try {
            $media = PostMedia::find($media_id);
            if ($media) {
                if (Storage::disk(StorageSetting::getDefaultDisk())->exists($media->file_path)) {
                    Storage::disk(StorageSetting::getDefaultDisk())->delete($media->file_path);
                }
                $media->delete();
                $this->featuredImageUrls = [];
                session()->flash('success_media', 'Featured image removed successfully.');
            } else {
                $this->featuredImageUrls = [];
            }
        } catch (\Exception $e) {
            \Log::error('Failed to remove featured image', ['error' => $e->getMessage()]);
            session()->flash('error', 'Failed to remove image.');
        }
    }

    public function removeCoverImage($media_id)
    {
        try {
            $media = PostMedia::find($media_id);
            if ($media) {
                if (Storage::disk(StorageSetting::getDefaultDisk())->exists($media->file_path)) {
                    Storage::disk(StorageSetting::getDefaultDisk())->delete($media->file_path);
                }
                $media->delete();
                $this->coverImageUrl = [];
                session()->flash('success_media', 'Cover image removed successfully.');
            } else {
                $this->coverImageUrl = [];
            }
        } catch (\Exception $e) {
            \Log::error('Failed to remove cover image', ['error' => $e->getMessage()]);
            session()->flash('error', 'Failed to remove image.');
        }
    }

    // Use specific updated hooks instead of generic updated() for file uploads
    public function updatedFeaturedImage()
    {
        $this->validateOnly('featured_image');
    }

    public function updatedCoverImage()
    {
        $this->validateOnly('cover_image');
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
