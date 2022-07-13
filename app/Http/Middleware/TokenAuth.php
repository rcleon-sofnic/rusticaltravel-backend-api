<?php

namespace App\Http\Middleware;

use App\Models\AuthCookieName;
use Closure;
use Illuminate\Http\Request;

class TokenAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        /*if ($request->token != AuthCookieName::getCookie()) {
            return response()->json('You do not have access!!');
        }*/

        return $next($request);
    }
}
