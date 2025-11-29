<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Database;
use Kreait\Firebase\Contract\Auth as FirebaseAuth; // <--- IMPORT THIS
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class UsersController extends Controller
{
    protected $database;
    protected $auth;

    // Inject Auth here
    public function __construct(Database $database, FirebaseAuth $auth)
    {
        $this->database = $database;
        $this->auth = $auth;
    }

    public function index(Request $request)
    {
        // per-page (adjustable)
        $perPage = 5;

        // --- Fetch regular app users ---
        $usersRef = $this->database->getReference('users');
        $usersData = $usersRef->getValue() ?? [];

        $usersCollection = collect($usersData)->map(function ($user, $id) {
            $profile = $user['profile'] ?? [];
            $rootData = $user;
            unset($rootData['profile']);
            $merged = array_merge($profile, $rootData);
            $merged['id'] = $id;
            return $merged;
        })->values(); // ensure indexed

        // --- Fetch all admins/staff/managers ---
        $adminsRef = $this->database->getReference('admins');
        $adminsData = $adminsRef->getValue() ?? [];

        $staffCollection = collect($adminsData)->map(function ($member, $id) {
            $member['id'] = $id;
            return $member;
        })->values();

        // Determine current pages for each table using distinct query keys
        $usersPage = max(1, (int) $request->query('users_page', 1));
        $staffPage = max(1, (int) $request->query('staff_page', 1));

        // Slice items for paginator
        $usersForCurrentPage = $usersCollection->slice(($usersPage - 1) * $perPage, $perPage)->values();
        $staffForCurrentPage = $staffCollection->slice(($staffPage - 1) * $perPage, $perPage)->values();

        // Create LengthAwarePaginator instances with custom pageName
        $usersPaginator = new LengthAwarePaginator(
            $usersForCurrentPage,
            $usersCollection->count(),
            $perPage,
            $usersPage,
            [
                'path' => route('users.index'),
                'pageName' => 'users_page',
            ]
        );

        $staffPaginator = new LengthAwarePaginator(
            $staffForCurrentPage,
            $staffCollection->count(),
            $perPage,
            $staffPage,
            [
                'path' => route('users.index'),
                'pageName' => 'staff_page',
            ]
        );

        // (optional) preserve other query strings so pagination keeps filters/search if present
        $usersPaginator->appends($request->except('users_page', 'staff_page'));
        $staffPaginator->appends($request->except('users_page', 'staff_page'));

        return view('admin.users', [
            'usersPaginator' => $usersPaginator,
            'staffPaginator' => $staffPaginator,
        ]);
    }


    public function updateStatus(Request $request, $id)
    {
        $userRef = $this->database->getReference('users/' . $id);
        $user = $userRef->getValue();

        if (!$user) {
            return redirect()->route('users.index')->with('error', 'User not found.');
        }

        $currentStatus = strtolower($user['status'] ?? 'active');
        $newStatus = ($currentStatus === 'blocked') ? 'active' : 'blocked';

        try {
            // 1. Update Database Text
            $userRef->update(['status' => $newStatus]);

            // 2. Update Actual Firebase Authentication (Crucial!)
            if ($newStatus === 'blocked') {
                $this->auth->disableUser($id); // Prevents login
            } else {
                $this->auth->enableUser($id);  // Allows login
            }

            $message = $newStatus === 'blocked'
                ? '🚫 User blocked and login disabled.'
                : '✅ User unblocked and login enabled.';

            return redirect()->route('users.index')->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Error updating status: ' . $e->getMessage());
        }
    }
}
