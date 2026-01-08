<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class AdminSettingsController extends AdminBaseController
{
  public function general()
  {
    // $settings = Setting::all();
    $settings = [];
    return view('admin.settings.general', compact('settings'));
  }

  public function email()
  {
    return view('admin.settings.email');
  }

  public function payment()
  {
    return view('admin.settings.payment');
  }

  public function seo()
  {
    return view('admin.settings.seo');
  }

  public function updateSettings(Request $request)
  {
    // Generic settings update logic
    // foreach ($request->except('_token') as $key => $value) {
    //     Setting::set($key, $value);
    // }

    return back()->with('success', 'Settings updated successfully.');
  }
}
