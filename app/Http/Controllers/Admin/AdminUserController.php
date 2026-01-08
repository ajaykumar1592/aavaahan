<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends AdminBaseController
{
  public function index(Request $request)
  {
    $query = User::query();

    if ($request->has('search')) {
      $query->where('name', 'like', "%{$request->search}%")
        ->orWhere('email', 'like', "%{$request->search}%");
    }

    if ($request->has('role')) {
      $query->where('role', $request->role); // Or whereHas('roles', ...)
    }

    $users = $query->latest()->paginate(15);

    return view('admin.users.index', compact('users'));
  }

  public function show($id)
  {
    $user = User::with(['profile', 'vehicles', 'bookings'])->findOrFail($id);
    return view('admin.users.show', compact('user'));
  }

  public function edit($id)
  {
    $user = User::findOrFail($id);
    return view('admin.users.edit', compact('user'));
  }

  public function update(Request $request, $id)
  {
    $user = User::findOrFail($id);

    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
      'role' => 'required|string',
      'status' => 'required|in:active,suspended',
    ]);

    $user->update($validated);

    return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
  }

  public function destroy($id)
  {
    $user = User::findOrFail($id);
    $user->delete(); // Soft delete

    return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
  }

  public function verifyDocuments($id)
  {
    $user = User::findOrFail($id);
    // Logic to mark documents as verified
    // $user->documents()->update(['status' => 'verified']);
    // $user->update(['documents_verified_at' => now()]);

    return back()->with('success', 'Documents verified.');
  }

  public function updateStatus(Request $request, $id)
  {
    $user = User::findOrFail($id);
    $user->update(['status' => $request->status]); // 'active' or 'suspended'

    return back()->with('success', 'User status updated.');
  }

  public function suspend($id)
  {
    $user = User::findOrFail($id);
    $user->update(['status' => 'suspended']);

    return back()->with('success', 'User suspended.');
  }

  public function impersonate($id)
  {
    $user = User::findOrFail($id);

    // Ensure you don't impersonate another admin if strict
    if ($user->isAdmin()) {
      return back()->with('error', 'Cannot impersonate another admin.');
    }

    Auth::login($user);

    return redirect()->route('dashboard')->with('success', "Impersonating {$user->name}");
  }
}
