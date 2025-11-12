<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegistrationRequest;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Login method
     */
    public function login(LoginRequest $request)
    {
        $token = auth()->attempt($request->validated());
        if($token) {
            return $this->responseWithToken($token, auth()->user());
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials'
            ], 401);
        }
    }

    /**
     * Registration method
     */
    public function register(RegistrationRequest $request)
    {
        $user = User::create($request->validated()); // create the user
        if ($user) {
            // check if the user exists and them in.
            $token = auth()->login($user); 
            return $this->responseWithToken($token, $user);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'An error occured while trying to create user'
            ], 500);
        }
    }

    /**
     * Return Jwt access token
     */
    public function responseWithToken($token, $user) {
        return response()->json([
            'status' => 'success',
            'user' => $user,
            'access_token' => $token,
            'type' => 'bearer'
        ]);
    }
}
