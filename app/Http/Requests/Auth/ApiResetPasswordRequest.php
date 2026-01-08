<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ApiResetPasswordRequest extends FormRequest
{
  public function authorize()
  {
    return true;
  }

  public function rules()
  {
    return [
      'token' => 'required',
      'email' => 'required|email|exists:users,email',
      'password' => 'required|confirmed|min:8',
    ];
  }
}
