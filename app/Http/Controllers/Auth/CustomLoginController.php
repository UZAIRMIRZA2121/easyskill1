<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AdminTokenMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\App;
class CustomLoginController extends Controller
{
    public function login_admin_view($hash)
    {
        $allowed = '827ccb0eea8a706c';

        if ($hash === $allowed) {
            // Allow access
            $isAdmin = 1;
            return view('auth.login', compact('isAdmin'));
        }

        return redirect()->route('login');
    }

    public function login_admin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // 🔎 Validate credentials
        $validator = Validator::make($credentials, [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // 🔐 Attempt login
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // ✅ Check if user has admin role (1 or 2 or 3 or 4)
            if ($user->role == 1 || $user->role == 2 || $user->role == 3 || $user->role == 4) {
                // ✅ Local login allowed
                return redirect()->route('dashboard')->with('success', 'Logged in successfully (local mode).');
            } else {
                // ❌ Not allowed — proceed with token-based login (optional production fallback)

                // Optional: Send admin login token
                $token = Str::upper(Str::random(60));
                $user->token = $token;
                $user->save();

                Mail::to($user->email)->send(new AdminTokenMail($token, $user->id));

                Auth::logout(); // logout after sending token

                return back()->with('admin_login_mail', 'A login token has been sent to your email.');
            }
        }

        // ❌ Invalid credentials
        return back()->with('error', 'Invalid email or password')->withInput();
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        // Validate credentials
        $validator = Validator::make($credentials, [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // ✅ Only allow users with role = 0
            if ($user->role != 0) {
                Auth::logout();
                return back()->with('error', 'Access denied. Admins cannot login.');
            }

            // ✅ Regular user login
            return redirect()->intended('/dashboard');
        }

        // Invalid credentials
        return back()->with('error', 'Invalid email or password')->withInput();
    }



}
