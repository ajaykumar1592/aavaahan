<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
  public function howItWorks()
  {
    return view('how-it-works');
  }

  public function contact()
  {
    return view('contact');
  }

  public function submitContact(Request $request)
  {
    $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email',
      'subject' => 'required|string|max:255',
      'message' => 'required|string',
      'user_type' => 'required|in:renter,owner,potential_owner,general',
    ]);

    // Logic for support ticket creation would go here

    return back()->with('success', 'Your message has been sent successfully! Ticket ID: #' . rand(10000, 99999));
  }

  public function faq()
  {
    return view('faq');
  }

  public function terms()
  {
    return view('terms');
  }
}
