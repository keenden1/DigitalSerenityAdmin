<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Contract\Database;

class FirebaseServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Database::class, function ($app) {
            $factory = (new Factory)
                ->withServiceAccount(config('firebase.credentials.file'))
                  ->withDatabaseUri(config('firebase.database_url'));
        

            return $factory->createDatabase();
        });
    }

    public function boot()
    {
        //
    }
}
