<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        if ($referrer = $request->headers->get('referer')) {
            $referrerPath = parse_url($referrer, PHP_URL_PATH);
            if ($referrerPath && $referrerPath !== '/login') {
                session(['url.intended' => $referrer]);
            }
        }

        return view('login.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function verify(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $intendedUrl = session()->pull('url.intended', '/');

            return response()->json([
                'status' => 'success',
                'redirect_url' => $intendedUrl
            ]);
        }

        return response('invalid username or password!', 401);
    }
}
