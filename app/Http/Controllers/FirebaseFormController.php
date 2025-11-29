<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class FirebaseFormController extends Controller
{
    protected $database;

    public function __construct()
    {
        $firebaseJson = config('firebase.credentials.file');
        $firebaseUrl  = config('firebase.database_url');

        if (!file_exists($firebaseJson)) {
            abort(500, '❌ Firebase JSON not found at: ' . $firebaseJson);
        }

        $this->database = (new Factory)
            ->withServiceAccount($firebaseJson)
            ->withDatabaseUri($firebaseUrl)
            ->createDatabase();
    }

    public function index()
    {
        return view('firebase_form'); // Must match the blade filename
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $this->database
            ->getReference('submissions')
            ->push([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'submitted_at' => now()->toDateTimeString(),
            ]);

        return redirect()->back()->with('success', '✅ Data saved to Firebase!');
    }
}
