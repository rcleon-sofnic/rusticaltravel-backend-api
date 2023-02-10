<?php

namespace App\Http\Middleware;

use App\Models\AuthCookieName;
use Closure;
use Illuminate\Http\Request;
use Config;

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
        $token = $request->header('token')??$request->cookie(AuthCookieName::getCookie());
        /* $pathDoc = Config::get("l5-swagger.documentations");
        $pathDoc = $pathDoc['default']['routes']['api'];
        $pathInfo = substr($request->getPathInfo(), -(strlen($pathDoc)));
        if ($pathInfo == $pathDoc) {
            $token = $request->cookie(AuthCookieName::getCookie());
        } */
        if (!$token || !AuthCookieName::checkTokenAccess($token)) {
            return response()->json(['message' => 'You do not have access'], 403);
        }

        return $next($request);
    }
}
