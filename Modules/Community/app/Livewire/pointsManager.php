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
    private function getPointsSummary()
    {
        $totalPointsUsed = 0;
        $totalPointsDistributed = 0;
        $postDistributions = [];

        // Get all deduction transactions (authors)
        $deductionTransactions = MasayaPointsTransaction::where('description', 'like', '%blog post sharing reward%')->get();

        // Get all earning transactions (users)
        $earningTransactions = MasayaPointsTransaction::where('description', 'like', '%Blog Sharing Reward%')->get();

        foreach ($deductionTransactions as $transaction) {
            preg_match('/Post\s?#?(\d+)/i', $transaction->description, $matches);

            if (isset($matches[1])) {
                $postId = (int)$matches[1];

                if (!isset($postDistributions[$postId])) {
                    $postDistributions[$postId] = [
                        'points' => 0,
                        'shares' => 0,
                    ];
                }

                $postDistributions[$postId]['points'] += abs($transaction->to - $transaction->from);
                $postDistributions[$postId]['shares']++; // one deduction = one share
            }

            $totalPointsUsed += abs($transaction->to - $transaction->from);
        }

        foreach ($earningTransactions as $transaction) {
            $totalPointsDistributed += abs($transaction->to - $transaction->from);
        }

        return [
            'total_points_used' => $totalPointsUsed,
            'total_points_distributed' => $totalPointsDistributed,
            'post_distributions' => $postDistributions,
        ];
    }


    // Get posts with points data
    public function getPostsWithPointsData()
    {
        $query = Post::select('id', 'title', 'country', 'user_id', 'category_id', 'city', 'status')->with(['user']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    // ->orWhere('description', 'like', '%' . $this->search . '%')
                    ->orWhereHas('user', function ($userQuery) {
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
