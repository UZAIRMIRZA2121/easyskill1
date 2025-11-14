<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
   public function dashboard()
   {
      return view('admin.dashboard');
   }
   public function leaderboard()
   {
      return view('admin.leaderboard');
   }
   public function team()
   {
      return view('admin.team');
   }
   public function certificate()
   {
      return view('admin.certificate');
   }
   public function affilate_training()
   {
      return view('admin.affilate_training');
   }
   public function faq()
   {
      return view('admin.faq');
   }
   public function community()
   {
      return view('admin.community');
   }


   public function login($userId, $token)
   {
      $user = User::find($userId);
      echo $user->token;
      echo '<br>';
      echo '<br>';
      echo $token;
  
      if (!$user) {
         abort(404, 'User not found.');
      }

      // Check if token matches stored remember_token
      if ($user->token != $token) {
         // Optionally log out current user
         Auth::guard('web')->logout(); // Use explicit guard
         return redirect('login')->with('admin_login_mail', 'Mail has be send to your email. Please check your email to login as admin.');

      }


      // Login user
      Auth::loginUsingId($user->id);

      $user->refresh_token = $token; // Clear the refresh token after login
      $user->token = null; // Clear the refresh token after login
      $user->save();
      // Store the token in session for validation later (optional)
      session()->put('direct_login_token', $token);

      return redirect()->route('dashboard'); // Change this to your intended route
   }

}
