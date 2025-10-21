<?php

namespace Modules\Community\Livewire;

use App\Models\Country;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostMedia;
use App\Models\PostReaction;
use App\Models\PostRating;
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

    public $userRatings = [];
    public $averageRatings = [];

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
        $this->loadUserRatings();
        $this->loadAverageRatings();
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

                // Close share modal
                $this->shareMode = false;

                // Reload data
                $this->loadBlogs();
            }
        }
    }


    public function toggleReaction($postId, $type)
    {
        $userId = auth()->id();

        if (!$userId) {
            $this->shareMode = false;
            return;
        }

        $existing = PostReaction::where('post_id', $postId)
            ->where('user_id', $userId)
            ->whereIn('type', ['like', 'dislike'])
            ->first();

        $dbType = ($type == 'likes_count') ? 'like' : 'dislike';

        if (!$existing) {
            // Create new reaction
            PostReaction::create([
                'post_id' => $postId,
                'user_id' => $userId,
                'type'    => $dbType,
            ]);
            $this->updateReaction($postId, $type);
        } elseif ($existing->type === $dbType) {
            // Remove existing reaction of same type
            $existing->delete();
            $this->updateReaction($postId, $type, -1);
        } else {
            // Switch reaction type (like to dislike or vice versa)
            $oppositeType = ($existing->type == 'like') ? 'dislikes_count' : 'likes_count';
            $existing->update(['type' => $dbType]);

            // Decrease opposite type count
            $this->updateReaction($postId, $oppositeType, -1);
            // Increase current type count
            $this->updateReaction($postId, $type);
        }

        // Reload reactions to ensure UI is updated
        $this->loadReactions();
    }

    /**
     * Update Reaction Count in Local State
     */
    public function updateReaction($postId, $type, $count = 1)
    {
        $count = (int) $count;

        if (isset($this->reactions[$postId])) {
            $this->reactions[$postId][$type] = max(0, $this->reactions[$postId][$type] + $count);
        }

        return true;
    }

    /**
     * Check if user has reacted to a post
     */
    public function hasReacted($postId, $type)
    {
        $userId = auth()->id();

        if (!$userId) return false;

        $dbType = ($type == 'like') ? 'like' : 'dislike';

        return PostReaction::where('post_id', $postId)
            ->where('user_id', $userId)
            ->where('type', $dbType)
            ->exists();
    }

    /**
     * Get Reaction Count for a Post
     */
    public function getReactionCount($postId, $type)
    {
        return $this->reactions[$postId][$type] ?? 0;
    }

    /**
     * Load All Reactions for Posts
     */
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

        // Reset and index by post_id
        $this->reactions = [];
        foreach ($data as $post) {
            $this->reactions[$post->id] = [
                'likes_count'    => $post->likes_count,
                'dislikes_count' => $post->dislikes_count,
                'shares_count'   => $post->shares_count,
            ];
        }
    }

    /**
     * Star Rating Functions
     */
    public function ratePost($postId, $rating)
    {
        $userId = auth()->id();

        if (!$userId) {
            return;
        }

        // Validate rating
        $rating = max(1, min(5, (int)$rating));

        // Check if user has already rated this post
        $existingRating = PostRating::where('post_id', $postId)
            ->where('user_id', $userId)
            ->first();

        PostRating::updateOrCreate(
            [
                'post_id' => $postId,
                'user_id' => $userId,
            ],
            [
                'rating' => $rating
            ]
        );

        if (!$existingRating) {
            $settings = MasayaPointsSetting::first();
            $rewardAmount = $settings->review_reward;
                (new MasayaPointsService)->add($userId, $rewardAmount, 'Blog Rating Reward');
        }

        $this->userRatings[$postId] = $rating;
        $this->loadAverageRatings();
    }


    public function loadUserRatings()
    {
        $userId = auth()->id();
        if (!$userId) return;

        $ratings = PostRating::where('user_id', $userId)
            ->get()
            ->keyBy('post_id');

        foreach ($ratings as $postId => $rating) {
            $this->userRatings[$postId] = $rating->rating;
        }
    }

    public function loadAverageRatings()
    {
        $postIds = Post::where('status', '1')->pluck('id');

        $averages = PostRating::whereIn('post_id', $postIds)
            ->selectRaw('post_id, AVG(rating) as average_rating, COUNT(*) as total_ratings')
            ->groupBy('post_id')
            ->get()
            ->keyBy('post_id');

        foreach ($postIds as $postId) {
            $this->averageRatings[$postId] = [
                'average' => $averages->get($postId)?->average_rating ?: 0,
                'count' => $averages->get($postId)?->total_ratings ?: 0
            ];
        }
    }

    public function getUserRating($postId)
    {
        return $this->userRatings[$postId] ?? 0;
    }

    public function getAverageRating($postId)
    {
        return $this->averageRatings[$postId]['average'] ?? 0;
    }

    public function getRatingCount($postId)
    {
        return $this->averageRatings[$postId]['count'] ?? 0;
    }

    /**
     * Load Blogs with Pagination and Filters
     */
    public function loadBlogs()
    {
        $query = Post::with(['user', 'category', 'media'])
            ->withCount([
                'reactions as likes_count' => fn($q) => $q->where('type', 'like'),
                'reactions as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
                'reactions as shares_count' => fn($q) => $q->where('type', 'share'),
                'ratings as ratings_count'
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

        return $query->paginate($this->perPage)->withQueryString();
    }

    public function render()
    {
        $blogs = $this->loadBlogs();
        return view('community::livewire.client.community-manager', [
            'blogs' => $blogs
        ]);
    }
}
