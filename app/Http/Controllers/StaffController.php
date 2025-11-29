<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Auth as FirebaseAuth;
use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Str;
use Kreait\Firebase\Exception\Auth\EmailExists;
use Illuminate\Support\Facades\Mail;

class StaffController extends Controller
{
    protected $database;
    protected $firebaseAuth;

    public function __construct(Database $database, FirebaseAuth $firebaseAuth)
    {
        $this->database = $database;
        $this->firebaseAuth = $firebaseAuth;
    }

    public function create()
    {
        return view('admin.addstaff');
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:6',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');
        $firstname = $request->input('firstname');
        $lastname = $request->input('lastname');

        try {
            $createdUser = $this->firebaseAuth->createUser([
                'email' => $email,
                'password' => $password,
            ]);

            $uid = $createdUser->uid;

            $this->database->getReference('admins/' . $uid)->set([
                'firstname' => $firstname,
                'lastname' => $lastname,

                'email' => $email,
                'phone' => $request->input('phone'),
                'role' => 'staff',
                'status' => 'active',
                'first_login' => true,
                'created_at' => now()->toIso8601String(),
            ]);

            Mail::to($email)->send(new \App\Mail\StaffAccountCreated([
                'name' => $firstname . ' ' . $lastname,
                'email' => $email,
                'password' => $password,
                'login_url' => route('login')
            ]));

            return redirect()
                ->route('users.index')
                ->with('success', "✅ Staff account created successfully!");

        } catch (EmailExists $e) {
            return back()->with('error', '❌ This email address is already in use.');
        } catch (\Throwable $e) {
            return back()->with('error', '❌ Failed to create staff member: ' . $e->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        $staffRef = $this->database->getReference('admins/' . $id);
        $staff = $staffRef->getValue();

        if (!$staff) {
            return redirect()->route('users.index')->with('error', 'Staff member not found.');
        }

        $currentStatus = strtolower($staff['status'] ?? 'active');
        $newStatus = ($currentStatus === 'inactive') ? 'active' : 'inactive';

        try {
            // 1. Update Database Text
            $staffRef->update(['status' => $newStatus]);

            // 2. Disable/Enable Actual Login (Auth)
            if ($newStatus === 'inactive') {
                $this->firebaseAuth->disableUser($id); // Stop them from logging in
            } else {
                $this->firebaseAuth->enableUser($id); // Allow them to log in
            }

            $message = $newStatus === 'inactive'
                ? '🚫 Staff deactivated and login disabled.'
                : '✅ Staff reactivated and login enabled.';

            return redirect()->route('users.index')->with('success', $message);

        } catch (\Exception $e) {
            return redirect()->route('users.index')->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
