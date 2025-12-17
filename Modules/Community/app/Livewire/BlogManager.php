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
use DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Mews\Purifier\Facades\Purifier;
use Modules\MasayaPoints\Models\MasayaPoints;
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

    public $givePointsMode = false;
    public $givePointsPostId;
    public $pointsInput;
    public $givePointsMessage;

    // Share points fields
    public $title, $country, $city, $category_id, $description, $image, $share_points = 0;

    public $showSuccessModal = false;
    public $successMessage = '';

    protected $rules = [
        'title'         => 'required|max:255',
        'country'       => 'required|string',
        'city'          => 'required|string',
        'category_id'   => 'required|exists:posts_category,id',
        'description'   => 'required',
        'image'         => 'nullable|image|max:2048',
        'share_points'  => 'nullable|integer|min:0|max:100000',
    ];


    public function createBlog()
    {
        $this->city = is_string($this->city) ? $this->city : (string)$this->city;
        $this->validate();

        $description = Purifier::clean($this->description);

        $data = [
            'title'             => $this->title,
            'description'       => $description,
            'category_id'       => $this->category_id,
            'status'            => '0',
            'city'              => $this->city,
            'country'           => $this->country,
            'is_featured'       => 0,
            'user_id'           => Auth::id(),
            'share_points'      => $this->share_points ?? 0,
        ];

        $post = Post::create($data);

        // Handle image upload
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

            PostMedia::create([
                'post_id'     => $post->id,
                'media_type'  => 'image',
                'file_path'   => $savedPath,
                'caption'     => null,
                'order_index' => 0
            ]);
        }

        $this->reset(['title', 'country', 'city', 'category_id', 'description', 'image', 'share_points']);
        $this->resetValidation();

        $this->loadFeaturedBlogs();
        // $this->loadReactions(); // Optimized: removed full reload

        $this->closeModal();

        $this->successMessage = 'Blog post created successfully!';
        $this->showSuccessModal = true;
    }

    public function closeSuccessModal()
    {
        $this->showSuccessModal = false;
        $this->successMessage = '';
    }


    public function getTotalSharePoints($postId)
    {
        $post = Post::find($postId);
        return $post ? $post->share_points : 0;
    }

    public function isPostAuthor($postId)
    {
        $post = Post::find($postId);
        return $post && $post->user_id == Auth::id();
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
        // $this->loadReactions(); // Optimized
        $this->loadUserRatings();
        // $this->loadAverageRatings(); // Optimized
        $this->countries = Country::get();
    }


    public function loadFeaturedBlogs()
    {
        $this->featuredBlogs = Post::where('is_featured', 1)
            ->select('id', 'title', 'country', 'user_id', 'category_id', 'city')
            ->with(['user', 'category', 'media'])
            ->withCount([
                'reactions as likes_count'    => fn($q) => $q->where('type', 'like'),
                'reactions as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
                'reactions as shares_count'   => fn($q) => $q->where('type', 'share'),
                'ratings as ratings_count'
            ])
            ->withAvg('ratings', 'rating')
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

        if ($userId && $userId != null) {
            $post = Post::find($postId);

            if ($post) {
                $this->shareUrl = route('blog-detail', $post->id);
                $this->sharePostId = $postId;
                $this->shareMode = true;
            }
        } else {
            $this->shareMode = false;
        }
    }

    public function toggleShareCount($postId, $type)
    {
        $userId = auth()->id();

        if (!$userId) {
            return;
        }

        $post = Post::find($postId);
        if (!$post) {
            return;
        }

        // // Prevent multiple shares by same user
        // $existingReaction = PostReaction::where('post_id', $postId)
        //     ->where('user_id', $userId)
        //     ->where('type', 'share')
        //     ->first();

        // if ($existingReaction) {
        //     return; // Already shared, do nothing
        // }

        // // Prevent rewarding the author for sharing their own post
        // if ($post->user_id === $userId) {
        //     return;
        // }

        PostReaction::create([
            'post_id' => $postId,
            'user_id' => $userId,
            'type'    => 'share',
        ]);

        $rewardAmount = $post->share_points;
        $authorId = $post->user_id;

        $masaya_points = MasayaPoints::where('user_id', $authorId)->first();

        if ($masaya_points && $masaya_points->available_points >= $rewardAmount) {
            $description = "Allocated {$rewardAmount} points for blog post sharing reward (Post #{$postId})";

            DB::transaction(function () use ($authorId, $userId, $rewardAmount, $description) {
                $pointsService = new MasayaPointsService();
                $deducted = $pointsService->deduct($authorId, $rewardAmount, $description);

                if ($deducted) {
                    $pointsService->add($userId, $rewardAmount, 'Blog Sharing Reward');
                }
            });
        }

        $this->updateReaction($postId, $type);

        // Close share modal
        $this->shareMode = false;

        // Reload data
        // $this->loadBlogs(); // Avoid full reload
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
            PostReaction::create([
                'post_id' => $postId,
                'user_id' => $userId,
                'type'    => $dbType,
            ]);
            $this->updateReaction($postId, $type);
        } elseif ($existing->type === $dbType) {
            $existing->delete();
            $this->updateReaction($postId, $type, -1);
        } else {
            $oppositeType = ($existing->type == 'like') ? 'dislikes_count' : 'likes_count';
            $existing->update(['type' => $dbType]);
            $this->updateReaction($postId, $oppositeType, -1);
            $this->updateReaction($postId, $type);
        }

        // $this->loadReactions(); // Optimized: Do not reload all
    }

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

        if (!$userId) return false;

        $dbType = ($type == 'like') ? 'like' : 'dislike';

        // Note: For better performance, we should ideally check loaded relationships if available.
        return PostReaction::where('post_id', $postId)
            ->where('user_id', $userId)
            ->where('type', $dbType)
            ->exists();
    }

    public function getReactionCount($postId, $type)
    {
        return $this->reactions[$postId][$type] ?? 0;
    }

    public function loadReactions()
    {
        // $query = Post::with(['user', 'category', 'media'])
        //     ->select('id', 'title', 'country', 'user_id', 'category_id', 'city')
        //     ->withCount([
        //         'reactions as likes_count'    => fn($q) => $q->where('type', 'like'),
        //         'reactions as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
        //         'reactions as shares_count'   => fn($q) => $q->where('type', 'share'),
        //     ])
        //     ->where('status', '1')
        //     ->latest();

        // if (auth()->check()) {
        //     $query->with(['reactions' => fn($q) => $q->where('user_id', auth()->id())]);
        // }

        // if (strlen($this->searchTerm) > 0) {
        //     $query->where(
        //         fn($q) =>
        //         $q->where('title', 'like', "%{$this->searchTerm}%")
        //             ->orWhere('description', 'like', "%{$this->searchTerm}%")
        //     );
        // }

        // if ($this->selectedCategories) $query->whereIn('category_id', $this->selectedCategories);
        // if ($this->selectedCountries) $query->whereIn('country', $this->selectedCountries);
        // if ($this->selectedAuthors) $query->whereIn('user_id', $this->selectedAuthors);

        // $data = $query->get();

        // $this->reactions = [];
        // foreach ($data as $post) {
        //     $this->reactions[$post->id] = [
        //         'likes_count'    => $post->likes_count,
        //         'dislikes_count' => $post->dislikes_count,
        //         'shares_count'   => $post->shares_count,
        //     ];
        // }
    }

    public function ratePost($postId, $rating)
    {
        $userId = auth()->id();

        if (!$userId) {
            return;
        }

        $rating = max(1, min(5, (int)$rating));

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
            $post = Post::find($postId);

            if ($post && $post->share_points > 0) {
                (new MasayaPointsService)->add($userId, $post->share_points, 'Blog Share Reward');
                (new MasayaPointsService)->deduct($post->user_id, $post->share_points, 'Spent for rating');
            }
        }

        $this->userRatings[$postId] = $rating;
        // $this->loadAverageRatings(); // Optimized: Update local state instead

        // Refetch average for this post only
        $avgData = PostRating::where('post_id', $postId)
            ->selectRaw('AVG(rating) as average_rating, COUNT(*) as total_ratings')
            ->first();

        if ($avgData) {
            $this->averageRatings[$postId] = [
                'average' => $avgData->average_rating ?: 0,
                'count' => $avgData->total_ratings ?: 0
            ];
        }
    }

    public function loadUserRatings()
    {
        $userId = auth()->id();
        if (!$userId) return;

        // Optimization: Limit to reasonable amount or displayed posts if possible.
        // For now, loading user's own ratings is usually safe unless they rated thousands.
        // We will keep it but be mindful.
        $ratings = PostRating::where('user_id', $userId)
            ->get();

        foreach ($ratings as $rating) {
            $this->userRatings[$rating->post_id] = $rating->rating;
        }
    }

    public function loadAverageRatings()
    {
        // Deprecated: No longer loading all ratings to avoid memory exhaustion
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

    public $givePointsSuccess = false;

    public function openGivePointsModal($postId)
    {
        $this->givePointsPostId = $postId;
        $this->pointsInput = '';
        $this->givePointsMessage = '';
        $this->givePointsSuccess = false;
        $this->givePointsMode = true;
    }

    public function closeGivePointsModal()
    {
        $this->givePointsMode = false;
        $this->pointsInput = '';
        $this->givePointsMessage = '';
        $this->givePointsSuccess = false;
    }

    public function submitGivePoints()
    {
        $user = auth()->user();
        if (!$user) {
            $this->givePointsMessage = 'You must be logged in to give points.';
            return;
        }

        $post = Post::find($this->givePointsPostId);
        if (!$post) {
            $this->givePointsMessage = 'Post not found.';
            return;
        }

        if ($post->user_id === $user->id) {
            $this->givePointsMessage = 'You cannot give points to your own post.';
            return;
        }

        $pointsToGive = (int) $this->pointsInput;
        if ($pointsToGive <= 0) {
            $this->givePointsMessage = 'Please enter a valid number of points.';
            return;
        }

        $giverPoints = MasayaPoints::where('user_id', $user->id)->first();

        if (!$giverPoints || $giverPoints->available_points < $pointsToGive) {
            $this->givePointsMessage = 'Insufficient balance to give points.';
            return;
        }

        try {
            DB::transaction(function () use ($user, $post, $pointsToGive) {
                $pointsService = new MasayaPointsService();

                $pointsService->deduct(
                    $user->id,
                    $pointsToGive,
                    "Gave {$pointsToGive} points to blog - {$post->title}"
                );

                $pointsService->add(
                    $post->user_id,
                    $pointsToGive,
                    "Received {$pointsToGive} points from {$user->name} for blog - {$post->title}"
                );
            });

            $this->givePointsMessage = "✅ You successfully gave {$pointsToGive} points!";
            $this->pointsInput = '';
            $this->givePointsSuccess = true;
        } catch (\Exception $e) {
            $this->givePointsMessage = 'Something went wrong while giving points.';
            $this->givePointsSuccess = false;
        }
    }

    public function loadBlogs()
    {
        $query = Post::with(['user', 'category', 'media'])
            ->select('id', 'title', 'country', 'user_id', 'category_id', 'city')
            ->withCount([
                'reactions as likes_count' => fn($q) => $q->where('type', 'like'),
                'reactions as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
                'reactions as shares_count' => fn($q) => $q->where('type', 'share'),
                'ratings as ratings_count'
            ])
            ->withAvg('ratings', 'rating')
            ->where('status', '1')
            ->latest();

        if (auth()->check()) {
            $query->with(['reactions' => fn($q) => $q->where('user_id', auth()->id())]);
        }

        if (strlen($this->searchTerm) > 0) {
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

        // Populate reactions and average ratings for displayed blogs
        $this->mapData($blogs);
        if ($this->featuredBlogs) {
            $this->mapData($this->featuredBlogs);
        }

        return view('community::livewire.client.community-manager', [
            'blogs' => $blogs
        ]);
    }

    protected function mapData($posts)
    {
        foreach ($posts as $post) {
            // Map Reactions
            if (!isset($this->reactions[$post->id])) {
                $this->reactions[$post->id] = [
                    'likes_count'    => $post->likes_count ?? 0,
                    'dislikes_count' => $post->dislikes_count ?? 0,
                    'shares_count'   => $post->shares_count ?? 0,
                ];
            }

            // Map Average Ratings
            if (!isset($this->averageRatings[$post->id])) {
                $this->averageRatings[$post->id] = [
                    'average' => $post->ratings_avg_rating ?? 0,
                    'count'   => $post->ratings_count ?? 0
                ];
            }
        }
    }
}
