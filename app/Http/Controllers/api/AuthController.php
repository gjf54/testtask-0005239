<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if(Auth::attempt($credentials)) {
            
            $user = User::where('login', $credentials['login'])->first();

            $token = $user->createToken('auth_token', ['*'], env('AUTH_COOKIE_TLL'))->plainTextToken;

            $authCookie = $this->getAuthCookie($token);

            return response()->json([
                'token' => $token,
                'login'=> Auth::user()->login,
                'ttl' => env('AUTH_COOKIE_TTL') * 24 * 60 * 60,   // returns in seconds
            ])->cookie($authCookie);
        }

        return response()->json([
            'message' => 'Incorrect login or password.',
        ], 403);
    }


    public function logout(Request $request) {
        
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Successful logout.',
        ])->withoutCookie(env('AUTH_COOKIE_NAME'));
    }


    private function getAuthCookie($token) {
        return cookie(
            env('AUTH_COOKIE_NAME'),
            $token,
            env('AUTH_COOKIE_TTL') * 24 * 60,
            null,
            null,
            env('APP_DEBUG') ? false : true,
            true,
            false,
            'Strict',
        );
    }
    
}
