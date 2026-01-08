<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-login-basic');
  }

  public function authenticate(Request $request)
  {
    $validated = $request->validate([
      'email-username' => ['required', 'string'],
      'password' => ['required', 'string'],
    ]);

    $loginType = filter_var($validated['email-username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

    $user = \App\Models\User::where($loginType, $validated['email-username'])->first();

    if ($user && password_verify($validated['password'], $user->password)) {
      Auth::login($user, $request->boolean('remember'));
      $request->session()->regenerate();
      return redirect()->intended(route('dashboard-analytics'));
    }

    return back()->withErrors([
      'email-username' => 'The provided credentials do not match our records.',
    ])->onlyInput('email-username');
  }
}
