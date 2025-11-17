<?php

namespace App\Http\Controllers\Api\Auth;

use App\Customes\Services\EmailVerificationService;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegistrationRequest;
use App\Http\Requests\ResendEmailVerificationLinkRequest;
use App\Http\Requests\VerifyEmailRequest;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{

    public function __construct(private EmailVerificationService $service)
    {
        // throw new \Exception('Not implemented');
    }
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
     * Resend verification link
     */
    public function resendEmailVerificationLink(ResendEmailVerificationLinkRequest $request) {
        return $this->service->resendLink($request->email);
    }

    /**
     * Verify user email
     */
    public function verifyUserEmail(VerifyEmailRequest $request) {
        return $this->service->verifyEmail($request->email, $request->token);
    }

    /**
     * Registration method
     */
    public function register(RegistrationRequest $request)
    {
        $user = User::create($request->validated()); // create the user
        if ($user) {
            // Send a verification link once a user registers
            $this->service->sendVerificationLink($user);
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
