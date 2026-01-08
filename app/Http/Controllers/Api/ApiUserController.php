<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ApiUserController extends ApiBaseController
{
  public function profile()
  {
    return response()->json(Auth::user()->load('profile')); // Assuming 'profile' relation
  }

  public function update(Request $request)
  {
    $user = Auth::user();

    $validated = $request->validate([
      'name' => 'sometimes|string',
      'phone' => 'sometimes|string',
      // Profile fields
    ]);

    $user->update($validated);

    return response()->json([
      'message' => 'Profile updated',
      'user' => $user
    ]);
  }

  public function documents(Request $request)
  {
    if ($request->isMethod('post')) {
      // Upload logic
      return response()->json(['message' => 'Document uploaded']);
    }

    // List documents
    return response()->json(['documents' => []]);
  }

  public function notifications()
  {
    // $user->notifications
    return response()->json(['notifications' => []]);
  }

  public function markRead($id)
  {
    // Mark notification read
    return response()->json(['message' => 'Marked as read']);
  }
}
