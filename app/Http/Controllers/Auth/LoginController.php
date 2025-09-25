<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $user = \App\Models\User::where('email', $credentials['email'])->first();

            if (!$user) {
                return redirect()->back()->with('error', 'Wrong credentials');
            }

            if (!$token = JWTAuth::attempt($credentials)) {
                return redirect()->back()->with('error', 'Wrong credentials');
            }

            if ($user->status !== 'active') {
                JWTAuth::invalidate($token);
                return redirect()->back()->with('error', 'Approval is pending by admin');
            }

            $cookie = cookie('jwt_token', $token, 60 * 24); // 1 day
            return redirect('/dashboard')->withCookie($cookie)->with('success', 'Logged in!');
        } catch (JWTException $e) {
            \Log::error('JWT Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Could not create token. Please try again.');
        }
    }

    public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
        } catch (JWTException $e) {
            // Token might be invalid
        }
        return redirect('/login')->with('success', 'Logged out!')->withCookie(cookie()->forget('jwt_token'));
    }
}