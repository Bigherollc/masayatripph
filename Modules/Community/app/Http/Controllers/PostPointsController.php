<?php

namespace Modules\Community\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Modules\MasayaPoints\Models\MasayaPoints;
use Modules\MasayaPoints\Models\MasayaPointsTransaction;

class PostPointsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('community::points.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];
        return view('community::admin.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'post' => Post::find($id)
        ];
        return view('community::admin.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }

    public function exportPoints()
    {
        $fileName = 'posts_points_report.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () {

            // ==== 1) GET POINTS SUMMARY =====
            $totalPointsUsed = 0;
            $totalPointsDistributed = 0;
            $postDistributions = [];

            $deductionTransactions = MasayaPointsTransaction::where('description', 'like', '%blog post sharing reward%')->get();
            $earningTransactions   = MasayaPointsTransaction::where('description', 'like', '%Blog Sharing Reward%')->get();

            foreach ($deductionTransactions as $t) {
                preg_match('/Post\s?#?(\d+)/i', $t->description, $matches);

                if (isset($matches[1])) {
                    $postId = (int)$matches[1];

                    if (!isset($postDistributions[$postId])) {
                        $postDistributions[$postId] = [
                            'points' => 0,
                            'shares' => 0,
                        ];
                    }

                    $postDistributions[$postId]['points'] += abs($t->to - $t->from);
                    $postDistributions[$postId]['shares']++;
                }

                $totalPointsUsed += abs($t->to - $t->from);
            }

            foreach ($earningTransactions as $t) {
                $totalPointsDistributed += abs($t->to - $t->from);
            }

            // ==== 2) GET POSTS =====
            $posts = Post::with('user')->orderBy('created_at', 'desc')->get();

            // ==== 3) OPEN CSV FILE ====
            $file = fopen('php://output', 'w');

            // ==== 4) CSV HEADER ====
            fputcsv($file, [
                'Post ID',
                'Post Title',
                'Author',
                'Available Points',
                'Share Points',
                'Points Distributed',
                'Points Remaining',
                'Total Shares',
                'Status',
                'Created Date',
            ]);

            // ==== 5) PROCESS POSTS AND EXPORT ====
            foreach ($posts as $post) {

                $authorPoints = MasayaPoints::where('user_id', $post->user_id)->first();
                $availablePoints = $authorPoints->available_points ?? 0;

                $pointsDistributed = $postDistributions[$post->id]['points'] ?? 0;
                $shares            = $postDistributions[$post->id]['shares'] ?? 0;
                $pointsRemaining   = $post->share_points - $pointsDistributed;

                fputcsv($file, [
                    $post->id,
                    $post->title,
                    $post->user->name ?? 'N/A',
                    $availablePoints,
                    $post->share_points,
                    $pointsDistributed,
                    $pointsRemaining,
                    $shares,
                    $post->status,
                    $post->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

}
