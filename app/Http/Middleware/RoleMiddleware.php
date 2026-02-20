<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): mixed
    {
    //     if(!$request->user()){
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthanticated',
    //             'data'    => null
    //         ], 401);
    //     }

        if($request->user()->role !== $role){
            return response()->json([
                'success' => true,
                'message' => 'Kamu tidak punya akses ke resource ini',
                'data'    => null
            ], 403);
        }

        return $next($request);

    }
}
