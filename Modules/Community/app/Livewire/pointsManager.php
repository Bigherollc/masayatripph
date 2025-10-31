<?php

namespace Modules\Community\Livewire;

use App\Models\Post;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;
use Illuminate\Support\Facades\DB;

class PointsManager extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $columns = [
        ['field' => 'title', 'title' => 'Post Title', 'width' => '25%'],
        ['field' => 'author_name', 'title' => 'Author', 'width' => '15%'],
        ['field' => 'available_points', 'title' => 'Available Points', 'width' => '15%'],
        ['field' => 'share_points', 'title' => 'Shared Point', 'width' => '10%'],
        ['field' => 'points_distributed', 'title' => 'Points Used', 'width' => '10%'],
        ['field' => 'shares_count', 'title' => 'Shares', 'width' => '10%'],
        ['field' => 'status', 'title' => 'Status', 'type' => 'post_status', 'width' => '10%'],
        ['field' => 'created_at', 'title' => 'Created Date', 'type' => 'datetime', 'width' => '10%'],
    ];

    // Get points summary from MasayaPoints transactions
    public function getPointsSummary()
    {
        // Get all deduction transactions for blog sharing
        $deductionTransactions = MasayaPointsTransaction::where('description', 'like', '%blog post sharing reward%')
            ->get();

        $totalPointsAllocated = 0;
        $authorDeductions = [];

        foreach ($deductionTransactions as $transaction) {
            $pointsDeducted = $transaction->from - $transaction->to;
            $totalPointsAllocated += $pointsDeducted;

            // Extract post ID from description
            preg_match('/Post #(\d+)/', $transaction->description, $matches);
            if (isset($matches[1])) {
                $postId = $matches[1];
                if (!isset($authorDeductions[$postId])) {
                    $authorDeductions[$postId] = 0;
                }
                $authorDeductions[$postId] += $pointsDeducted;
            }
        }

        // Get all earning transactions from sharing
        $earningTransactions = MasayaPointsTransaction::where('description', 'like', '%Blog Sharing Reward%')
            ->get();

        $totalPointsDistributed = 0;
        $postDistributions = [];
        $totalShares = 0;

        foreach ($earningTransactions as $transaction) {
            $pointsEarned = $transaction->to - $transaction->from;
            $totalPointsDistributed += $pointsEarned;
            $totalShares++;

            // Extract post ID from description
            preg_match('/Post #(\d+)/', $transaction->description, $matches);
            if (isset($matches[1])) {
                $postId = $matches[1];
                if (!isset($postDistributions[$postId])) {
                    $postDistributions[$postId] = [
                        'points' => 0,
                        'shares' => 0
                    ];
                }
                $postDistributions[$postId]['points'] += $pointsEarned;
                $postDistributions[$postId]['shares']++;
            }
        }

        // Get post counts
        $postsWithPoints = Post::where('share_points', '>', 0)->count();
        $totalPosts = Post::count();
        $activePosts = Post::where('status', 1)->count();

        // Get top posts by shares
        $topPosts = [];
        foreach ($postDistributions as $postId => $data) {
            $post = Post::with('user')->find($postId);
            if ($post) {
                $topPosts[] = [
                    'post' => $post,
                    'shares_count' => $data['shares'],
                    'points_distributed' => $data['points']
                ];
            }
        }

        // Sort by shares count descending and take top 5
        usort($topPosts, function($a, $b) {
            return $b['shares_count'] - $a['shares_count'];
        });
        $topPosts = array_slice($topPosts, 0, 5);

        return [
            'total_posts' => $totalPosts,
            'active_posts' => $activePosts,
            'posts_with_points' => $postsWithPoints,
            'total_points_allocated' => $totalPointsAllocated,
            'total_points_distributed' => $totalPointsDistributed,
            'total_points_remaining' => $totalPointsAllocated - $totalPointsDistributed,
            'total_shares' => $totalShares,
            'top_posts' => $topPosts,
            'post_distributions' => $postDistributions,
            'author_deductions' => $authorDeductions,
        ];
    }

    // Get posts with points data
    public function getPostsWithPointsData()
    {
        $query = Post::with(['user']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($userQuery) {
                      $userQuery->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        $posts = $query->orderBy('created_at', 'desc')->paginate(10);
        $summary = $this->getPointsSummary();

        // Add points data to each post
        foreach ($posts as $post) {
            // Get author's available points from MasayaPoints
            $authorPoints = MasayaPoints::where('user_id', $post->user_id)->first();
            $post->available_points = $authorPoints ? $authorPoints->available_points : 0;

            $post->points_distributed = $summary['post_distributions'][$post->id]['points'] ?? 0;
            $post->shares_count = $summary['post_distributions'][$post->id]['shares'] ?? 0;
            $post->points_remaining = $post->share_points - $post->points_distributed;
            $post->author_name = $post->user->name ?? 'N/A';
        }

        return $posts;
    }

    public function render()
    {
        $data = $this->getPostsWithPointsData();
        $summary = $this->getPointsSummary();

        return view('community::livewire.points-manager', compact('data', 'summary'));
    }
}
