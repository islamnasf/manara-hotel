<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ResetDemoData
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('hotel.demo_reset')) {
            return $next($request);
        }

        $last = (int) Cache::get('demo:last-reset', 0);

        if ($last === 0 || now()->timestamp - $last >= 86400) {
            Cache::forever('demo:last-reset', now()->timestamp);

            if ($last !== 0) {
                try {
                    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
                } catch (\Throwable $e) {
                    Cache::forever('demo:last-reset', now()->timestamp - 85800);
                    Log::error('Demo reset failed: '.$e->getMessage());
                }
            }
        }

        return $next($request);
    }
}
