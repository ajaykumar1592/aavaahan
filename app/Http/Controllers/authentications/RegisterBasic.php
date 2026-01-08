<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-register-basic');
  }

  public function store(Request $request)
  {
    $request->validate([
      'username' => ['required', 'string', 'max:255', 'unique:users,name'],
      'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
      'password' => ['required', 'string', 'min:8'],
      'terms' => ['required'],
    ], [
      'terms.required' => 'You must agree to privacy policy & terms.',
    ]);

    $hashed = password_hash($request->password, PASSWORD_DEFAULT);

    $user = User::create([
      'name' => $request->username,
      'email' => $request->email,
      'password' => $hashed,
    ]);

    // Assign default role if exists, otherwise nullable
    // Assuming 'user' role exists or null is fine.
    // Based on previous turn, we have roles but maybe not 'user'.
    // We'll leave it simple for now or fetch 'user' role if needed.
    // For now, let's just log them in.

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard-analytics')->with('status', 'Registration successful');
  }
}
