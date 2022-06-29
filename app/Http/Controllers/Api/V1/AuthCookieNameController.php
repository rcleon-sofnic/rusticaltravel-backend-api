<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AuthCookieName;
use Illuminate\Http\JsonResponse;

class AuthCookieNameController extends Controller
{
    /**
     * Retrieve the auth cookie name defined on Joomla
     *
     * @return JsonResponse|string
     */
    public function get()
    {
        if (! $res = AuthCookieName::getCookie()){
            return response()->json([
                'message' => 'Cookie name not found'], 403);
        }
        return $res;
    }
}
