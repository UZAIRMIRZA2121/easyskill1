<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;

class AdminTwoFactorController extends Controller
{
    public function showForm()
    {

        return view('auth.google2fa');
    }

    public function enable2FA(Request $request)
    {
        $request->validate([
            '2fa_code' => 'required|string',
        ]);

        $user = Auth::user();

        // Check if the entered code matches the stored one
        if ($request->input('2fa_code') === $user->google2fa_secret) {
            // Optionally, you can clear the secret now or mark 2FA as verified
            $user->google2fa_secret = null;
            $user->google2fa_enabled = 1;
            $user->save();

            return redirect()->route('students.management.index')->with('success', '2FA enabled successfully');
        } else {
            return back()->withErrors(['2fa_code' => 'Invalid 2FA code. Please try again.']);
        }
    }
    public function disableGoogle2FA(Request $request)
    {
        $user = auth()->user();
        $user->google2fa_enabled = 0;
        $user->save();

        return response()->json(['message' => '2FA disabled successfully']);
    }

}
