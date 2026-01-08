<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *      schema="ApiRegisterRequest",
 *      title="Register Request",
 *      description="Register request body data",
 *      required={"name", "email", "password", "password_confirmation", "role", "phone"},
 *      @OA\Property(property="name", type="string", example="John Doe"),
 *      @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *      @OA\Property(property="phone", type="string", example="1234567890"),
 *      @OA\Property(property="password", type="string", format="password", example="password123"),
 *      @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
 *      @OA\Property(property="role", type="string", enum={"renter", "owner"}, example="renter")
 * )
 */
class ApiRegisterRequest extends FormRequest
{
  public function authorize()
  {
    return true;
  }

  public function rules()
  {
    return [
      'name' => 'required|string|max:255',
      'email' => 'required|string|email|max:255|unique:users',
      'phone' => 'required|string|max:20|unique:users',
      'password' => 'required|string|min:8|confirmed',
      'role' => 'required|string|in:renter,owner', // Simplified role selection
    ];
  }
}
