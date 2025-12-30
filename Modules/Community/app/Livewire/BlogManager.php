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
// use Modules\MasayaPoints\Models\MasayaPointsSetting; // Unused
use Modules\MasayaPoints\Services\MasayaPointsService;
use Intervention\Image\Laravel\Facades\Image;

class BlogManager extends Component
{
    use WithPagination, WithFileUploads;

    protected $paginationTheme = 'bootstrap';
    public $perPage = 9;
    // public $page = 1; // Livewire handles this automatically with WithPagination trait

    public $featuredBlogs;
    public $filterGroups = []; // Initialize as array

    public $searchTerm = '';
    public $selectedCategories = [];
    public $selectedCountries = [];
    public $selectedAuthors = [];

    public $writeMode = false;
    public $shareMode = false;
    // public $currentBlogId; // Unused

    public $shareUrl = '';
    public $sharePostId = '';

    // public $state = []; // Unused
    public $reactions = [];
    public $countries = []; // Unused, merged into filterGroups

    // public $userRatings = [];
    public $averageRatings = [];

    public $givePointsMode = false;
    public $givePointsPostId;
    public $pointsInput;
    public $givePointsMessage;

    // Share points fields
    public $title = '';
    public $country = '';
    public $city = '';
    public $category_id = '';
    public $description = '';
    public $featured_image;
    public $cover_image;
    public $share_points = 0;

    public $showSuccessModal = false;
    public $successMessage = '';
    public $givePointsSuccess = false;

    protected $rules = [
        'title'         => 'required|max:255',
        'country'       => 'required|string',
        'city'          => 'required|string',
        'category_id'   => 'required|exists:posts_category,id',
        'description'   => 'required',
        'featured_image'         => 'required|image|max:2048',
        'cover_image'         => 'required|image|max:2048',
        'share_points'  => 'nullable|integer|min:0|max:100000',
    ];

    public function mount()
    {
        $this->loadFeaturedBlogs();
        // $this->loadReactions(); // --- FIX: Removed redundant call. render() -> loadBlogs() handles this data.

        // --- FIX: Move filter data loading here so it only runs once ---
        // We also use select() to only load necessary columns to save memory.
        $this->filterGroups = [
            'categories' => PostCategory::select('id', 'name')->orderBy('name')->get(),
            // Optimized country selection
            'countries' => Post::select('country')
                ->whereNotNull('country')
                ->where('country', '!=', '')
                ->distinct()
                ->orderBy('country')
                ->pluck('country'),
            // CRITICAL MEMORY FIX: Select only ID and Name instead of full User models
            'authors' => User::select('id', 'firstName')
                ->whereHas('posts', function ($q) {
                    $q->where('status', '1'); // Only show authors with active posts
                })
                ->orderBy('firstName')
                ->get(),
        ];
        $this->countries = Country::select('id', 'name')->get();
    }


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
        if (!empty($this->featured_image)) {
            $fileName = $this->featured_image->getClientOriginalName();
            $filePath = 'uploads/posts/' . $fileName;

            $upload = $this->featured_image;
            $image = Image::read($this->featured_image);

            $originalWidth = $image->width();
            $originalHeight = $image->height();

            // Resize if too large (optional safety check)
            if ($originalWidth > 1200) {
                $image = $image->resize(1200, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            $savedPath = StorageService::storeToMultipleDisk(
                $filePath,
                $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
            );

            PostMedia::create([
                'post_id'     => $post->id,
                'media_type'  => 'image',
                'file_path'   => $savedPath,
                'caption'     => null,
                'order_index' => 0,
                'isPrimary'   => 1
            ]);
        }

        if (!empty($this->cover_image)) {
            $fileName = $this->cover_image->getClientOriginalName();
            $filePath = 'uploads/posts/' . $fileName;

            $upload = $this->cover_image;
            $image = Image::read($this->cover_image);

            $originalWidth = $image->width();
            $originalHeight = $image->height();

            // Resize if too large (optional safety check)
            if ($originalWidth > 1200) {
                $image = $image->resize(1200, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            $savedPath = StorageService::storeToMultipleDisk(
                $filePath,
                $image->encodeByExtension($upload->getClientOriginalExtension(), quality: 70)
            );

            PostMedia::create([
                'post_id'     => $post->id,
                'media_type'  => 'image',
                'file_path'   => $savedPath,
                'caption'     => null,
                'order_index' => 0,
                'isPrimary'   => 0
            ]);
        }


        $this->reset(['title', 'country', 'city', 'category_id', 'description', 'featured_image', 'cover_image', 'share_points']);
        $this->resetValidation();

        // $this->loadFeaturedBlogs(); // Not strictly necessary to reload featured on create as new posts aren't featured
        // $this->loadReactions(); // Not necessary, render will catch it

        $this->closeModal();

        $this->successMessage = 'Blog post created successfully! It is pending approval.';
        $this->showSuccessModal = true;
    }

    public function closeSuccessModal()
    {
        $this->showSuccessModal = false;
        $this->successMessage = '';
    }


    public function getTotalSharePoints($postId)
    {
        // Use query builder for efficiency if just checking one field
        return DB::table('posts')->where('id', $postId)->value('share_points') ?? 0;
    }

    public function isPostAuthor($postId)
    {
        return DB::table('posts')->where('id', $postId)->where('user_id', Auth::id())->exists();
    }

    public function toggleWriteMode()
    {
        $this->writeMode = !$this->writeMode;
    }

    public function closeModal()
    {
        $this->writeMode = false;
        $this->resetValidation();
    }


    public function loadFeaturedBlogs()
    {
        // Limit selected columns for related models to save memory
        $this->featuredBlogs = Post::where('is_featured', 1)
            ->select('id', 'title', 'country', 'user_id', 'category_id', 'city', 'share_points', 'created_at')
            ->with([
                'user:id,firstName', // Only load necessary user fields
                'category:id,name',
                'media'
            ])
            ->where('status', '1')
            ->latest()
            ->take(10) // --- FIX: Add a reasonable limit just in case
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

        if ($userId) {
            // Lightweight check
            $post = DB::table('posts')->select('id')->where('id', $postId)->where('status', '1')->first();

            if ($post) {
                $this->shareUrl = route('blog-detail', $post->id);
                $this->sharePostId = $postId;
                $this->shareMode = true;
            }
        } else {
            $this->shareMode = false;
            // Optionally redirect to login or show message
        }
    }

    public function toggleShareCount($postId, $type)
    {
        $userId = auth()->id();

        if (!$userId) {
            return;
        }

        // Need full model here for business logic related to points
        $post = Post::select('id', 'user_id', 'share_points', 'title')->find($postId);
        if (!$post) {
            return;
        }

        // Optional: Prevent author from sharing their own post for points
        // if ($post->user_id === $userId) return;

        $existingShare = PostReaction::where('post_id', $postId)
            ->where('user_id', $userId)
            ->where('type', 'share')
            ->exists();

        if ($existingShare) {
            // Already shared, just close modal
            $this->shareMode = false;
            return;
        }

        PostReaction::create([
            'post_id' => $postId,
            'user_id' => $userId,
            'type'    => 'share',
        ]);

        $rewardAmount = $post->share_points;

        // Only process points if reward is > 0 and author is not the sharer
        if ($rewardAmount > 0 && $post->user_id !== $userId) {
            $authorId = $post->user_id;
            $masaya_points = MasayaPoints::where('user_id', $authorId)->first();

            if ($masaya_points && $masaya_points->available_points >= $rewardAmount) {
                $description = "Allocated {$rewardAmount} points for blog sharing  (Blog {$post->title})";
                $description2 = "Blog Sharing Reward for Blog {$post->title}";
                DB::transaction(function () use ($authorId, $userId, $rewardAmount, $description, $description2) {
                    $pointsService = new MasayaPointsService();
                    // Try deduct first
                    if ($pointsService->deduct($authorId, $rewardAmount, $description)) {
                        // Only add if deduct succeeded
                        $pointsService->add($userId, $rewardAmount, $description2);
                    }
                });
            }
        }

        // Update local state for immediate UI feedback before next render
        $this->updateReactionState($postId, 'shares_count', 1);

        // Close share modal
        $this->shareMode = false;

        // Note: No need to call loadBlogs(), Livewire will automatically re-render automatically after this action completes.
    }


    public function toggleReaction($postId, $type)
    {
        $userId = auth()->id();

        if (!$userId) {
            // Consider emitting an event to show login modal
            return;
        }

        $dbType = ($type == 'likes_count') ? 'like' : 'dislike';

        $existing = PostReaction::where('post_id', $postId)
            ->where('user_id', $userId)
            ->whereIn('type', ['like', 'dislike'])
            ->first();


        if (!$existing) {
            // Create new reaction
            PostReaction::create([
                'post_id' => $postId,
                'user_id' => $userId,
                'type'    => $dbType,
            ]);
            $this->updateReactionState($postId, $type, 1);
        } elseif ($existing->type === $dbType) {
            // Remove existing reaction (toggle off)
            $existing->delete();
            $this->updateReactionState($postId, $type, -1);
        } else {
            // Change reaction (e.g., like to dislike)
            $oppositeType = ($existing->type == 'like') ? 'dislikes_count' : 'likes_count';
            $existing->update(['type' => $dbType]);

            $this->updateReactionState($postId, $oppositeType, -1);
            $this->updateReactionState($postId, $type, 1);
        }

        // We don't need to call loadReactions() here because the render() cycle will refresh data from DB anyway.
        // The updateReactionState above handles immediate UI optmistic updates.
    }

    // Renamed for clarity - updates local Livewire state only for immediate UI feedback
    private function updateReactionState($postId, $type, $change)
    {
        // Ensure array key exists before trying to update
        if (!isset($this->reactions[$postId])) {
            // If not set, we can't optimistically update easily without knowing current count.
            // We'll rely on the subsequent render cycle to fetch correct data.
            return;
        }

        $currentCount = $this->reactions[$postId][$type] ?? 0;
        $this->reactions[$postId][$type] = max(0, $currentCount + $change);
    }

    public function hasReacted($postId, $type)
    {
        $userId = auth()->id();
        if (!$userId) return false;

        $dbType = ($type == 'like') ? 'like' : 'dislike';

        // This might be N+1 if called in a loop in the blade view.
        // Better to rely on eager loaded relations in loadBlogs() if possible.
        // If used sparingly, it's okay.
        return PostReaction::where('post_id', $postId)
            ->where('user_id', $userId)
            ->where('type', $dbType)
            ->exists();
    }

    public function getReactionCount($postId, $type)
    {
        // This relies on loadReactions() being called, which we removed from mount.
        // The view should ideally use `$blog->likes_count` directly from the main query.
        return $this->reactions[$postId][$type] ?? 0;
    }

    // --- FIX: Removed loadReactions() method entirely as it was redundant and memory intensive
    // The data it calculated is already being calculated in loadBlogs() via withCount()

    public function ratePost($postId, $rating)
    {
        $userId = auth()->id();
        if (!$userId) return;

        $rating = max(1, min(5, (int)$rating));

        // Check if user already rated
        $existingRatingExists = PostRating::where('post_id', $postId)
            ->where('user_id', $userId)
            ->exists();

        PostRating::updateOrCreate(
            ['post_id' => $postId, 'user_id' => $userId],
            ['rating' => $rating]
        );

        // Only award points if it's a *new* rating
        if (!$existingRatingExists) {
            // Select only needed fields
            $post = Post::select('id', 'user_id', 'share_points')->find($postId);

            if ($post && $post->share_points > 0 && $post->user_id !== $userId) {
                // Wrap in transaction for safety
                DB::transaction(function () use ($userId, $post) {
                    $pointsService = new MasayaPointsService();
                    // Deduct from author first
                    if ($pointsService->deduct($post->user_id, $post->share_points, "Points used for rating on Post #{$post->id}")) {
                        // Award to rater if deduction successful
                        $pointsService->add($userId, $post->share_points, 'Blog Rating Reward');
                    }
                });
            }
        }
    }

    // Helper methods deprecated in favor of direct model access in view
    public function getUserRating($postId)
    {
        return 0;
    }
    public function getAverageRating($postId)
    {
        return 0;
    }
    public function getRatingCount($postId)
    {
        return 0;
    }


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

        $post = Post::select('id', 'title', 'user_id')->find($this->givePointsPostId);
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

        // Efficient balance check
        $giverBalance = DB::table('masaya_points')->where('user_id', $user->id)->value('available_points');

        if (!$giverBalance || $giverBalance < $pointsToGive) {
            $this->givePointsMessage = 'Insufficient balance to give points.';
            return;
        }

        try {
            DB::transaction(function () use ($user, $post, $pointsToGive) {
                $pointsService = new MasayaPointsService();

                $deducted = $pointsService->deduct(
                    $user->id,
                    $pointsToGive,
                    "Gave {$pointsToGive} points to blog - {$post->title}"
                );

                if ($deducted) {
                    $pointsService->add(
                        $post->user_id,
                        $pointsToGive,
                        "Received {$pointsToGive} points from {$user->name} for blog - {$post->title}"
                    );
                } else {
                    throw new \Exception("Failed to deduct points");
                }
            });

            $this->givePointsMessage = "✅ You successfully gave {$pointsToGive} points!";
            $this->pointsInput = '';
            $this->givePointsSuccess = true;
            // Close modal after short delay or let user close
            // $this->closeGivePointsModal();
        } catch (\Exception $e) {
            $this->givePointsMessage = 'Something went wrong while giving points.';
            $this->givePointsSuccess = false;
        }
    }

    public function loadBlogs()
    {
        // --- FIX: Select specific columns to reduce memory usage per row ---
        $query = Post::select('id', 'title', 'country', 'user_id', 'category_id', 'city', 'share_points', 'created_at')
            ->with([
                // Optimize eager loading: select only necessary columns related models
                'user:id,firstName',
                'category:id,name',
                'media' // Media usually needs full model
            ])
            ->withCount([
                'reactions as likes_count' => fn($q) => $q->where('type', 'like'),
                'reactions as dislikes_count' => fn($q) => $q->where('type', 'dislike'),
                'reactions as shares_count' => fn($q) => $q->where('type', 'share'),
                'ratings as ratings_count'
            ])
            ->withAvg('ratings', 'rating')
            ->where('status', '1')
            ->latest();

        $userId = auth()->id();
        if ($userId) {
            // Eager load specific reactions/ratings for the current user only for the paginated posts
            $query->with([
                'reactions' => fn($q) => $q->where('user_id', $userId)->select('post_id', 'user_id', 'type'),
                'ratings' => fn($q) => $q->where('user_id', $userId)->select('post_id', 'user_id', 'rating')
            ]);
        }

        if (strlen($this->searchTerm) > 0) {
            $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->searchTerm}%");
                // Uncommenting description search will significantly slower query speed on large datasets
                // ->orWhere('description', 'like', "%{$this->searchTerm}%");
            });
        }

        if (!empty($this->selectedCategories)) $query->whereIn('category_id', $this->selectedCategories);
        if (!empty($this->selectedCountries)) $query->whereIn('country', $this->selectedCountries);
        if (!empty($this->selectedAuthors)) $query->whereIn('user_id', $this->selectedAuthors);

        // --- FIX: REMOVED filterGroups loading from here. It is now in mount(). ---

        $paginatedPosts = $query->paginate($this->perPage)->withQueryString();

        // --- FIX: Populate reactions array based on the actual paginated results ---
        // This ensures getReactionCount() works if the view relies on it,
        // though it is better to use $blog->likes_count directly in blade.
        $this->reactions = [];
        foreach ($paginatedPosts as $post) {
            $this->reactions[$post->id] = [
                'likes_count'    => $post->likes_count,
                'dislikes_count' => $post->dislikes_count,
                'shares_count'   => $post->shares_count,
            ];
        }

        return $paginatedPosts;
    }

    public function render()
    {
        // loadBlogs runs on every render, fetching the paginated data.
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
