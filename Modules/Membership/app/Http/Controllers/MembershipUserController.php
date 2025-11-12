<?php

namespace Modules\Membership\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Membership\Models\MembershipUser;

class MembershipUserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:membership users list,admin'])->only('index');
        $this->middleware(['permission:membership users create,admin'])->only('create');
        $this->middleware(['permission:membership users update,admin'])->only(['edit']);
    }

    public function index()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-user.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [
            'pageType' => 'withHeader',
        ];

        return view('membership::membership-user.create', $data);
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

        return view('membership::membership-user.edit', $data);
    }

    public function exportMembershipUser()
    {
        $membershipUsers = MembershipUser::query()
            ->join('users', 'users.id', '=', 'membership_users.user_id')
            ->join('membership_plans', 'membership_plans.id', '=', 'membership_users.plan_id')
            ->leftJoin('customers', 'customers.userId', '=', 'users.id')
            ->select(
                'users.id',
                'users.membership_number',
                'users.firstName',
                'users.lastName',
                'users.email',
                'users.mobileNumber as phone',
                \DB::raw('COALESCE(DATE_FORMAT(customers.birthday, "%Y-%m-%d"), "N/A") as birthday'),
                'membership_plans.name as plan',
                'membership_users.created_at',
                'membership_users.updated_at'
            )
            ->orderBy('membership_users.created_at', 'desc')
            ->get();

        if ($membershipUsers->isEmpty()) {
            return back()->with('error', 'No membership users found to export.');
        }

        $fileName = 'membership_users_report.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['SI', 'Member ID', 'First Name', 'Last Name', 'Email','Phone','Birthday', 'Plan', 'Date Created', 'Date Updated'];

        $callback = function () use ($membershipUsers, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $i = 0;
            foreach ($membershipUsers as $user) {
                $i++;

                $row = [
                    'SI'           => $i,
                    'Member ID'    => $user->membership_number ?? 'N/A',
                    'First Name'   => $user->firstName,
                    'Last Name'    => $user->lastName,
                    'Email'        => $user->email,
                    'Phone'        => $user->mobile,
                    'Birthday'     => $user->birthday,
                    'Plan'         => $user->plan,
                    'Date Created' => $user->created_at ? date('d-m-Y', strtotime($user->created_at)) : '',
                    'Date Updated' => $user->updated_at ? date('d-m-Y', strtotime($user->updated_at)) : '',
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
