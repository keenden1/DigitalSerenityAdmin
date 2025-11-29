<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    protected $database;
    protected $auth;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(config('firebase.credentials.file'))
            ->withDatabaseUri(config('firebase.database_url'));

        $this->database = $factory->createDatabase();
        $this->auth = $factory->createAuth();
    }

    /**
     * Show the profile of the currently logged-in user.
     * This logic is now simpler and more direct.
     */
     public function show(Request $request)
{
    if (!Session::has('user_uid')) {
        return response()->json(['error' => 'User not authenticated.'], 401);
    }

    $userId = Session::get('user_uid');

    try {
        // Fetch the user profile
        $userProfile = $this->database->getReference('admins/' . $userId)->getValue();

        if (!$userProfile) {
            return response()->json(['error' => 'Profile not found in database.'], 404);
        }

        // ✅ Detect if user is staff or admin based on role and field type
        $role = $userProfile['role'] ?? 'staff';

        if ($role === 'admin') {
            $name = $userProfile['fullname'] ?? '';
        } else {
            $name = $userProfile['name'] ?? '';
        }

        return response()->json([
            'fullname' => $userProfile['fullname'] ?? null, // keep for admin compatibility
            'name'     => $userProfile['name'] ?? null,     // add for staff
            'email'    => $userProfile['email'] ?? 'N/A',
            'role'     => $role,
        ]);

    } catch (\Throwable $e) {
        return response()->json([
            'error' => 'Could not retrieve user profile.',
            'message' => $e->getMessage()
        ], 500);
    }
}


    /**
     * Update the user's name and email.
     */
    public function update(Request $request)
    {
        // MODIFICATION: Validate 'fullname' instead of firstname/lastname
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email'    => 'required|email',
        ]);

        if (!Session::has('user_uid')) {
            return response()->json(['error' => 'User not authenticated.'], 401);
        }

        $userId = Session::get('user_uid');
        $newEmail = $request->input('email');
        $newFullName = $request->input('fullname'); // Get the new full name

        try {
           // Determine if the user is an admin or staff
$userRef = $this->database->getReference('admins/' . $userId);
$currentProfile = $userRef->getValue();

if (!$currentProfile) {
    $userRef = $this->database->getReference('staff/' . $userId);
    $currentProfile = $userRef->getValue();
}


            // === UPDATE FIREBASE AUTHENTICATION ===
            // Update Auth email if it has changed
            if (strtolower($currentProfile['email']) !== strtolower($newEmail)) {
                $this->auth->changeUserEmail($userId, $newEmail);
            }
            // Also update the DisplayName in Auth to match
            $this->auth->updateUser($userId, ['displayName' => $newFullName]);


            // === UPDATE REALTIME DATABASE ===
            // MODIFICATION: Update the 'fullname' field
            $userRef->update([
                'fullname' => $newFullName,
                'email'    => $newEmail,
            ]);

            return response()->json(['success' => 'Profile updated successfully.']);

        } catch (\Throwable $e) {
            return response()->json(['error' => 'Failed to update profile.', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * ADD THIS NEW METHOD to handle password changes.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if (!Session::has('user_uid')) {
            return response()->json(['error' => 'User not authenticated.'], 401);
        }

        $userId = Session::get('user_uid');
        $newPassword = $request->input('new_password');

        try {
            // This command securely changes the user's password in Firebase Authentication
            $this->auth->changeUserPassword($userId, $newPassword);

            return response()->json(['success' => 'Password changed successfully.']);

        } catch (\Throwable $e) {
            return response()->json(['error' => 'Failed to change password.', 'message' => $e->getMessage()], 500);
        }
    }
}