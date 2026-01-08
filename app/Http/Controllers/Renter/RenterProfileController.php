<?php

namespace App\Http\Controllers\Renter;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RenterProfileController extends RenterBaseController
{
  public function index()
  {
    return view('renter.profile.index');
  }

  public function uploadDocuments(Request $request)
  {
    $request->validate([
      'type' => 'required|string',
      'document' => 'required|file|mimes:pdf,jpg,png|max:2048'
    ]);

    // Save document logic here
    return back()->with('success', 'Document uploaded successfully.');
  }

  public function documents()
  {
    return view('renter.profile.documents');
  }

  public function license(Request $request)
  {
    if ($request->isMethod('post')) {
      $request->validate(['license' => 'required|file']);
      // Save license
      return back()->with('success', 'License uploaded.');
    }
    return view('renter.profile.license');
  }

  public function preferences(Request $request)
  {
    if ($request->isMethod('post')) {
      // Save preferences
      return back()->with('success', 'Preferences saved.');
    }
    return view('renter.profile.preferences');
  }

  public function emergency(Request $request)
  {
    if ($request->isMethod('post')) {
      // Save contacts
      return back()->with('success', 'Emergency contact saved.');
    }
    return view('renter.profile.emergency');
  }

  public function deleteAccount()
  {
    // Deletion logic
    // Auth::user()->delete();
    return redirect('/')->with('success', 'Account deleted.');
  }
}
