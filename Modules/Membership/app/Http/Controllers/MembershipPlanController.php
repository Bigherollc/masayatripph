<?php

namespace Modules\Membership\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Membership\Models\MembershipPlan;

class MembershipPlanController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:membership plans list,admin'])->only('index');
        $this->middleware(['permission:membership plans create,admin'])->only(['create', 'store']);
        $this->middleware(['permission:membership plans update,admin'])->only('edit');
        // $this->middleware(['permission:membership plans delete,admin'])->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-plan.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-plan.create', $data);
    }

    /**
     * Store a newly created resource in storage-setting.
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
        return view('membership::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = [
            'pageType' => 'withHeader',
            'id' => $id,
        ];

        return view('membership::membership-plan.edit', $data);
    }

    /**
     * Update the specified resource in storage-setting.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage-setting.
     */
    public function destroy($id)
    {
        // return MembershipPlan::find($id)->delete();
    }

    public function exportMembershipPlans()
    {
        $plans = MembershipPlan::with('privileges')->get();
        $fileName = 'membership_plans.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = [
            'PLAN ID',
            'PLAN NAME',
            'DESCRIPTION',
            'ANNUAL SPEND AMOUNT',
            'PRIVILEGES',
            'DATE CREATED',
            'DATE UPDATED'
        ];

        $callback = function () use ($plans, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($plans as $plan) {
                $privileges = '';
                if (!empty($plan->privileges)) {
                    $privileges = collect($plan->privileges)
                        ->map(function ($p) {
                            return $p['name'] ?? '';
                        })
                        ->implode(', ');
                }

                fputcsv($file, [
                    'PLAN ID'              => $plan->id,
                    'PLAN NAME'            => $plan->name,
                    'DESCRIPTION'          => strip_tags($plan->description),
                    'ANNUAL SPEND AMOUNT'  => $plan->annual_spending_amount_display ?? $plan->annual_spending_amount,
                    'PRIVILEGES'           => $privileges,
                    'DATE CREATED'         => $plan->created_at->format('Y-m-d H:i'),
                    'DATE UPDATED'         => $plan->updated_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
