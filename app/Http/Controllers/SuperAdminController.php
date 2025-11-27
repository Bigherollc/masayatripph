<?php

namespace App\Http\Controllers;

use App\Http\Requests\SuperAdminRequest;
use App\Models\ActionHistory;
use App\Models\SetPassword;
use App\Models\User;
use App\Models\UserRole;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SuperAdminController extends Controller
{
    public function fetchAllSuperAdmin(Request $request)
    {
        try {

            $users = User::with('userType')->where('userTypeId', 1)->get();

            return response()->json(['message' => 'success', 'users' => $users], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function storeSuperAdmin(SuperAdminRequest $request)
    {
        try {

            $generatedPassword = Str::random(8);
            $token = Str::random(60);

            $user = new User([
                'firstName' => $request->input('firstName'),
                'lastName' => $request->input('lastName'),
                'mobileNumber' => $request->input('mobileNumber'),
                'email' => $request->input('email'),
                'password' => bcrypt($generatedPassword),
                'userTypeId' => $request->input('userTypeId'),
            ]);
            $user->save();

            $userRole = new UserRole([
                'userId' => $user->id,
                'roleId' => 1,
            ]);
            $userRole->save();

            $setPassword = new SetPassword([
                'userId' => $user->id,
                'token' => $token,
                'status' => 0,
            ]);
            $setPassword->save();

            ActionHistory::create([
                'userId' => auth()->id(),
                'action' => 'Add Super Admin',
                'description' => 'Add '.$request->input('firstname').' '.$request->input('lastName').' in User as Super Admin',
            ]);

            $user->notify(new WelcomeEmailNotification($user, $token, $generatedPassword));

            return response()->json(['message' => 'User Created!'], 200);
        } catch (\Exception $e) {

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function bulkDelete(Request $request, $id)
    {
        try {
            $superAdmins = $request->input('user_ids', []);

            foreach ($superAdmins as $fromUserId) {
                $this->transferUserOwnership($fromUserId, $id);
            }
            
            User::whereIn('id', $request->user_ids)->delete();
            
            return response()->json(['message' => 'Selected super admins deleted successfully!'], 200);
        } catch (ClientException $e) {
            throw new \Exception($e->getMessage());
        }
    }

    private function transferUserOwnership(int $fromUserId, int $toUserId): void
    {
        $database = DB::getDatabaseName();

        $references = DB::table('INFORMATION_SCHEMA.KEY_COLUMN_USAGE')
            ->where('REFERENCED_TABLE_NAME', 'users')
            ->where('TABLE_SCHEMA', $database)
            ->get(['TABLE_NAME', 'COLUMN_NAME']);

        foreach ($references as $ref) {
            $table = $ref->TABLE_NAME;
            $column = $ref->COLUMN_NAME;
            
            // Skip if it's the users table itself
            if (
                $table === 'users' || 
                $table === 'actionHistories' || 
                $table === 'customerSetPasswords' || 
                $table === 'roomActionHistories' || 
                $table === 'set_passwords' || 
                $table === 'transactionActionHistories'
            ) {
                continue;
            }

            // Check if this table actually has rows referencing the specific user
            $exists = DB::table($table)->where($column, $fromUserId)->exists();

            if ($exists) {
                DB::table($table)
                    ->where($column, $fromUserId)
                    ->update([$column => $toUserId]);
            }
        }
    }
}
