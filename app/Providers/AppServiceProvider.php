<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Events\QueryExecuted;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Log slow queries (for debugging)
        if (env('LOG_SLOW_QUERIES', false)) {
            DB::listen(function (QueryExecuted $query) {
                if ($query->time > 100) { // More than 100ms
                    \Log::warning("Slow query: {$query->sql}", [
                        'time' => $query->time,
                        'bindings' => $query->bindings,
                    ]);
                }
            });
        }
    }
}