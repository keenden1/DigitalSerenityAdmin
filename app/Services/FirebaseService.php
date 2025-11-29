<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Exception\FirebaseException;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    protected $auth;
    protected $database;
    protected $storage;

    public function __construct()
    {
        $serviceAccountPath = storage_path('firebase/serviceAccountKey.json');

        if (!file_exists($serviceAccountPath)) {
            throw new \Exception("Firebase service account file not found at: $serviceAccountPath");
        }

        $factory = (new Factory)->withServiceAccount($serviceAccountPath);

        $this->auth = $factory->createAuth();
        $this->database = $factory->createDatabase();
        $this->storage = $factory->createStorage();
    }

    public function getAuth()
    {
        return $this->auth;
    }

    public function getDatabase()
    {
        return $this->database;
    }

    public function getStorage()
    {
        return $this->storage;
    }
}
