<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
  public function authorize(): bool
  {
    return true;
  }

  public function rules(): array
  {
    $userId = $this->route('user') ? $this->route('user')->id : $this->id;
    return [
      'name' => 'required|string|max:255',
      'email' => ['required', 'email', Rule::unique('users')->ignore($userId)],
      'role' => 'required|in:admin,owner,renter',
      'phone' => 'nullable|string|max:20',
    ];
  }
}
