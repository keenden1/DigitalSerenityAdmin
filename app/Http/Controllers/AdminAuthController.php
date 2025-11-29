<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Kreait\Firebase\Factory;

class AdminAuthController extends Controller
{
    protected $auth;
    protected $database;

    public function __construct()
    {
        $firebaseJson = config('firebase.credentials.file');
        $firebaseUrl  = config('firebase.database_url');

        if (!file_exists($firebaseJson)) {
            abort(500, '❌ Firebase service account file not found.');
        }

        $factory = (new Factory)
            ->withServiceAccount($firebaseJson)
            ->withDatabaseUri($firebaseUrl);

        $this->auth = $factory->createAuth();
        $this->database = $factory->createDatabase();
    }

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login for Admin, Staff, and Manager.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        try {
            // 1️⃣ Authenticate with Firebase Auth
            $signInResult = $this->auth->signInWithEmailAndPassword(
                $request->email,
                $request->password
            );

            $uid = $signInResult->firebaseUserId();

            // 2️⃣ Retrieve account data from 'admins' node
            $userRef = $this->database->getReference('admins/' . $uid);
            $userRecord = $userRef->getValue();

            if (!$userRecord) {
                return back()->withErrors(['firebase' => '❌ Account not found in authorized users list.']);
            }

            $role = $userRecord['role'] ?? null;

            if (!$role) {
                return back()->withErrors(['firebase' => '❌ No role assigned to this account.']);
            }

            // 3️⃣ Store user info in session
            Session::put('user_uid', $uid);
            Session::put('user_role', $role);
            Session::put('user_name', $userRecord['fullname'] ?? 'User');
            Session::put('user_email', $userRecord['email']);
            Session::regenerate();

            // 4️⃣ Redirect everyone to the same dashboard
            return redirect()->route('admin.dashboard')->with('success', '✅ Welcome back, ' . ucfirst($role) . '!');

        } catch (\Throwable $e) {
            return back()->withErrors(['firebase' => '❌ Invalid credentials.']);
        }
    }
    public function showForgotPasswordForm()
{
    return view('auth.forgot_password');
}

    /**
     * Logout
     */
    public function logout()
    {
        Session::flush();
        return redirect()->route('login')->with('success', '👋 Logged out successfully.');
    }
}
