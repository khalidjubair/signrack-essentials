<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CorsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        try{
            $response = $next($request);

            $response->headers->set('Access-Control-Allow-Origin', '*');
            // $response->headers->set('Access-Control-Allow-Methods', 'POST, GET, OPTIONS');
            // $response->headers->set('Access-Control-Allow-Headers', 'Content-Type');

            // if ($request->getMethod() == "OPTIONS") {
            //     return response('', 200)
            //         ->header('Access-Control-Allow-Origin', '*')
            //         ->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS')
            //         ->header('Access-Control-Allow-Headers', 'Content-Type');
            // }

            return $response;
        }catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }
}
