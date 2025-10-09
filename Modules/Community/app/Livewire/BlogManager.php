<?php

namespace Modules\Community\Livewire;

use App\Models\Country;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostMedia;
use App\Models\PostReaction;
use App\Models\User;
use App\Services\StorageService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Mews\Purifier\Facades\Purifier;
use Modules\MasayaPoints\Models\MasayaPointsSetting;
use Modules\MasayaPoints\Services\MasayaPointsService;
use Intervention\Image\Laravel\Facades\Image;

class BlogManager extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $perPage = 9;
    public $page = 1;

    public $featuredBlogs;
    public $filterGroups;

    public $searchTerm = '';
    public $selectedCategories = [];
    public $selectedCountries = [];
    public $selectedAuthors = [];

    public $writeMode = false;
    public $shareMode = false;
    public $currentBlogId;

    public $shareUrl = '';
    public $sharePostId = '';

    public $state = [];
    public $reactions = [];
    public $countries = [];

    public $title, $country, $city, $category_id, $description, $image;

    protected $rules = [
        'title'       => 'required|max:255',
        'country'     => 'required|string',
        'city'        => 'required|string',
        'category_id' => 'required|exists:posts_category,id',
        'description' => 'required',
        'image'       => 'nullable|image|max:2048',
    ];


    public function createBlog()
    {
        $this->validate();

        $description = Purifier::clean($this->description);

        $data = [
            'title'       => $this->title,
            'description' => $description,
            'category_id' => $this->category_id,
            'status'      => '0',
            'city'        => $this->city,
            'country'     => $this->country,
            'is_featured' => 0,
            'user_id'     => Auth::id(),
        ];

        $post = Post::create($data);

        // FIX 3: Check $this->image (the public property) instead of $this->media_file
        if (!empty($this->image)) {
                $fileName = $this->image->getClientOriginalName();
                $filePath = 'uploads/posts/' . $fileName;

                $upload = $this->image;
                $image = Image::read($this->image);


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

            // $path = $this->image->store('uploads/posts', 'public');
            PostMedia::create([
                'post_id'     => $post->id,
                'media_type'  => 'image',
                'file_path'   => $savedPath,
                'caption'     => null,
                'order_index' => 0
            ]);
        }


        $this->reset(['title', 'country', 'city', 'category_id', 'description', 'image']);
        $this->resetValidation();


        $this->loadFeaturedBlogs();
        $this->loadReactions();

        $this->closeModal();
    }

    public function toggleWriteMode()
    {
        $this->writeMode = !$this->writeMode;
    }

    public function closeModal()
    {
        $this->writeMode = false;
    }

    public function mount()
    {
        $this->loadFeaturedBlogs();
        $this->loadReactions();
        $this->countries = Country::get();
    }


    public function loadFeaturedBlogs()
    {
        $this->featuredBlogs = Post::where('is_featured', 1)
            ->with(['user', 'category', 'media'])
            ->where('status', '1')
            ->latest()
            ->get();
    }

    public function updating($property)
    {
        if (in_array($property, ['searchTerm', 'selectedCategories', 'selectedCountries', 'selectedAuthors'])) {
            $this->resetPage();
        }
    }

    public function toggleShareMode($postId)
    {
        $userId = auth()->id();

        if ($userId &&  $userId != null) {

            $post = Post::find($postId);

            if ($post) {

                // PostReaction::create([
                //     'post_id' => $postId,
                //     'user_id' => $userId,
                //     'type'    => 'share',
                // ]);

                $this->shareUrl = route('blog-detail', $post->id);
                $this->sharePostId = $postId;
                $this->shareMode = true;
                // $this->loadBlogs();
            }
        } else {
            $this->shareMode = false;
        }
    }


    public function toggleShareCount($postId, $type)
    {
        $userId = auth()->id();

        if ($userId &&  $userId != null) {

            $post = Post::find($postId);

            if ($post) {

                PostReaction::create([
                    'post_id' => $postId,
                    'user_id' => $userId,
                    'type'    => 'share',
                ]);

                $settings = MasayaPointsSetting::first();
                $rewardAmount = $settings->sharing_reward;

                if ($rewardAmount > 0) {
                    (new MasayaPointsService)->add($userId, $rewardAmount, 'Blog Sharing Reward');
                }

                $this->updateReaction($postId, $type);
                $this->loadBlogs();
            }
        }
    }


    public function toggleReaction($postId, $type)
    {
        $userId = auth()->id();
        if ($userId &&  $userId != null) {
            $existing = PostReaction::where('post_id', $postId)
                ->where('user_id', $userId)
                ->whereIn('type', ['like', 'dislike'])
                ->first();

            $dbType = ($type == 'likes_count') ? 'like' : 'dislike';
            if (!$existing) {
                PostReaction::create([
                    'post_id' => $postId,
                    'user_id' => $userId,
                    'type'    => $dbType,
                ]);
                $this->updateReaction($postId, $type);
            } elseif ($existing->type === $dbType) {
                $newType = ($existing->type == 'like') ? 'likes_count' : 'dislikes_count';
                $existing->delete();
                $this->updateReaction($postId, $type, -1);
            } else {
                $newType = ($existing->type == 'like') ? 'likes_count' : 'dislikes_count';
                $existing->update(['type' => $dbType]);
                PostReaction::where('post_id', $postId)->first();
                $this->updateReaction($postId, $newType, -1);
                $this->updateReaction($postId, $type);
            }
        } else {
            $this->shareMode = false;
        }
    }
    // public function updateReaction($postId, $type, $count = 1)
    // {
    //     $count = (int) $count;

    //     foreach ($this->reactions as $key => $reaction) {
    //         if ($reaction['post_id'] === $postId) {
    //             // Directly update the value without reassigning whole array
    //             $this->reactions[$key][$type] = $reaction[$type] + $count;

    //             if ($this->reactions[$key][$type] < 0) {
    //                 $this->reactions[$key][$type] = 0;
    //             }

    //             return true;
    //         }
    //     }

    //     return true;
    // }
    // public function getReactionCount($postId, $type)
    // {
    //     // dd($postId);
    //     $reactions = $this->reactions;

    //     // dd($postId);
    //     $reaction = array_filter($reactions, function ($reaction) use ($type, $postId) {
    //         return $reaction['post_id'] === $postId;
    //     });



    //     $reaction = $reaction[0] ?? [];

    //     if (count($reaction) > 0) {
    //         return $reaction[$type] ?? 0;
    //     }

    //     return 0;
    // }

    public function updateReaction($postId, $type, $count = 1)
    {
        $count = (int) $count;

        if (isset($this->reactions[$postId])) {
            $this->reactions[$postId][$type] = max(0, $this->reactions[$postId][$type] + $count);
        }

        return true;
    }

    public function hasReacted($postId, $type)
    {
        $userId = auth()->id();

        return PostReaction::where('post_id', $postId)
            ->where('user_id', $userId)
            ->where('type', $type)
            ->exists();
    }

    public function getReactionCount($postId, $type)
    {
        return $this->reactions[$postId][$type] ?? 0;
    }

    public function loadReactions()
    {
        $query = Post::with(['user', 'category', 'media'])
            ->withCount([
                'reactions as likes_count'    => fn($q) => $q->where('type', 'like'),
                'reactions as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
                'reactions as shares_count'   => fn($q) => $q->where('type', 'share'),
            ])
            ->where('status', '1')
            ->latest();

        if (auth()->check()) {
            $query->with(['reactions' => fn($q) => $q->where('user_id', auth()->id())]);
        }

        if ($this->searchTerm) {
            $query->where(
                fn($q) =>
                $q->where('title', 'like', "%{$this->searchTerm}%")
                    ->orWhere('description', 'like', "%{$this->searchTerm}%")
            );
        }

        if ($this->selectedCategories) $query->whereIn('category_id', $this->selectedCategories);
        if ($this->selectedCountries) $query->whereIn('country', $this->selectedCountries);
        if ($this->selectedAuthors) $query->whereIn('user_id', $this->selectedAuthors);

        $data = $query->get();

        // ✅ Reset and index by post_id
        $this->reactions = [];
        foreach ($data as $post) {
            $this->reactions[$post->id] = [
                'likes_count'    => $post->likes_count,
                'dislikes_count' => $post->dislikes_count,
                'shares_count'   => $post->shares_count,
            ];
        }
    }



    public function loadBlogs()
    {
        $query = Post::with(['user', 'category', 'media'])
            ->withCount([
                'reactions as likes_count' => fn($q) => $q->where('type', 'like'),
                'reactions as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
                'reactions as shares_count' => fn($q) => $q->where('type', 'share'),
            ])
            ->where('status', '1')
            ->latest();

        if (auth()->check()) {
            $query->with(['reactions' => fn($q) => $q->where('user_id', auth()->id())]);
        }

        if ($this->searchTerm) {
            $query->where(
                fn($q) =>
                $q->where('title', 'like', "%{$this->searchTerm}%")
                    ->orWhere('description', 'like', "%{$this->searchTerm}%")
            );
        }

        if ($this->selectedCategories) $query->whereIn('category_id', $this->selectedCategories);
        if ($this->selectedCountries) $query->whereIn('country', $this->selectedCountries);
        if ($this->selectedAuthors) $query->whereIn('user_id', $this->selectedAuthors);


        $this->filterGroups = [
            'categories' => PostCategory::orderBy('name')->get(),
            'countries' => Post::select('country')->distinct()->orderBy('country')->get()->pluck('country'),
            'authors' => User::whereHas('posts')->get(),
        ];

        return  $query->paginate($this->perPage)->withQueryString();
    }


    public function render()
    {
        $blogs = $this->loadBlogs();
        return view('community::livewire.client.community-manager', [
            'blogs' => $blogs
        ]);
    }
}
