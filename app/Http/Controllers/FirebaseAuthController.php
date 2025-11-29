<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\FirebaseService;

class FirebaseAuthController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function verifyToken(Request $request)
    {
        $idToken = $request->input('idToken');

        try {
            $verified = $this->firebase->getAuth()->verifyIdToken($idToken);
            $uid = $verified->claims()->get('sub');

            return response()->json(['uid' => $uid, 'status' => 'verified']);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Invalid token'], 401);
        }
    }
}
