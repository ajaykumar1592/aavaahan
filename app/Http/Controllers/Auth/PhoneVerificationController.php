<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PhoneVerificationController extends Controller
{
  public function show()
  {
    return view('auth.verify-phone');
  }

  public function send()
  {
    $user = Auth::user();

    // Cooldown check (60 seconds)
    if ($user->otp_expires_at && Carbon::now()->lt($user->otp_expires_at->subMinutes(4))) {
      return back()->with('error', 'Please wait before requesting a new code.');
    }

    // Generate dummy OTP
    $otp = rand(100000, 999999);
    $user->update([
      'otp_code' => $otp,
      'otp_expires_at' => Carbon::now()->addMinutes(5)
    ]);

    // In a real app, send SMS via Twilio/Nexmo here
    session()->flash('status', 'OTP sent to your phone: ' . $otp . ' (Demo)');

    return back();
  }

  public function verify(Request $request)
  {
    $request->validate([
      'otp' => 'required|string|size:6'
    ]);

    $user = Auth::user();

    if ($user->otp_code === $request->otp && Carbon::now()->lt($user->otp_expires_at)) {
      $user->update([
        'phone_verified_at' => Carbon::now(),
        'otp_code' => null,
        'otp_expires_at' => null
      ]);

      if ($user->isAdmin()) {
        $redirect = route('admin.dashboard');
      } elseif ($user->isOwner()) {
        $redirect = route('owner.dashboard');
      } else {
        $redirect = route('renter.dashboard');
      }

      return redirect($redirect)->with('success', 'Phone verified successfully! Welcome to Aavahan.');
    }

    return back()->withErrors(['otp' => 'The OTP is invalid or has expired.']);
  }
}
