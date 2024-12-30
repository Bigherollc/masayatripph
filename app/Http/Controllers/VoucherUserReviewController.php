<?php

namespace App\Http\Controllers;

use App\Http\Requests\VoucherUserReviewRequest;
use App\Models\ActionHistory;
use App\Models\Voucher;
use App\Models\VoucherUserReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoucherUserReviewController extends Controller
{
    public function getReviews(Request $request)
    {
        try {
            if($request->get('voucherId') > 0 && $request->get('voucherId') != 'All') {
                $reviews = VoucherUserReview::where('voucherId', $request->get('voucherId'))->with('voucher')->with('user')->get();
            }
            else {
                $reviews = VoucherUserReview::with('voucher')->with('user')->whereHas('voucher', function($query) use ($request) {
                    $query->where('categoryId', $request->get('categoryId'));
                })->get();
            }

            return response()->json(['reviews' => $reviews], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function storeReview(VoucherUserReviewRequest $request)
    {
        try {
            VoucherUserReview::create([
                'voucherId' => $request->input('voucherId'),
                'userId' => $request->input('userId'),
                'service' => $request->input('service'),
                'facility' => $request->input('facility'),
                'valueForMoney' => $request->input('valueForMoney'),
                'safetyMeasures' => $request->input('safetyMeasures'),
                'review' => $request->input('review'),
                'status' => 0
            ]);

            return response()->json(['message' => 'Reviews Saved'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function getReviewById($id)
    {
        
        try {
            $review = VoucherUserReview::find($id);
            return response()->json(['review' => $review], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function getActiveUserReviewByVoucherId($voucherId)
    {
        try {
            $voucherReviews = VoucherUserReview::with('user')
                            ->where('voucherId', $voucherId)
                            ->where('status', 1)
                            ->select('*')
                            ->addSelect(DB::raw('service + facility + valueForMoney + safetyMeasures as userRating'))
                            ->orderBy('userRating', 'DESC')
                            ->get();

            $reviews = VoucherUserReview::where('voucherId', $voucherId)->where('status', 1)
                        ->select(DB::raw('AVG(service) as service'), 
                                DB::raw('AVG(facility) as facility'),
                                DB::raw('AVG(valueForMoney) as valueForMoney'),
                                DB::raw('AVG(safetyMeasures) as safetyMeasures'),
                                )->get();

            $average = ($reviews[0]['service'] + $reviews[0]['facility'] + $reviews[0]['valueForMoney'] + $reviews[0]['safetyMeasures']) / 4;
            return response()->json(['message' => 'success', 'reviews' => $reviews, 'average' => $average, 'voucherReviews' => $voucherReviews], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500); 
        }
    }

    public function approve($id) {
        try {
            $voucherUserReview = VoucherUserReview::with('voucher')->find($id);
            $voucherUserReview->status = true;
            $voucherUserReview->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => "Approve Voucher User Review",
                'description' => "Approved " . $voucherUserReview->voucher->voucherName . " in Voucher User Reviews",
            ]);
            
            return response()->json(['message' => 'Voucher User Review Approved', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function unapprove($id) {
        try {
            $voucherUserReview = VoucherUserReview::with('voucher')->find($id);
            $voucherUserReview->status = false;
            $voucherUserReview->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => "Unapprove Voucher User Review",
                'description' => "Unapproved " . $voucherUserReview->voucher->voucherName . " in Voucher User Reviews",
            ]);
            
            return response()->json(['message' => 'Voucher User Review Unapproved', 'id' => $id], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
