<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateWithToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        
        if (!$token) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        
        $tokenRecord = DB::table('api_tokens')
            ->where('token', hash('sha256', $token))
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })
            ->first();
            
        if (!$tokenRecord) {
            return response()->json(['message' => 'Invalid token'], 401);
        }
        
        // Update last used at
        DB::table('api_tokens')
            ->where('id', $tokenRecord->id)
            ->update(['last_used_at' => now()]);
        
        return $next($request);
    }
}