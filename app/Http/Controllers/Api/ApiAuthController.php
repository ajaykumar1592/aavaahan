<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ApiRegisterRequest;
use App\Http\Requests\Auth\ApiLoginRequest;
use App\Http\Requests\Auth\ApiForgotPasswordRequest;
use App\Http\Requests\Auth\ApiResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\Registered;
use App\Events\UserRegistered;
use Illuminate\Validation\ValidationException;

class ApiAuthController extends Controller
{
  /**
   * Register a new user.
   */
  /**
   * @OA\Post(
   *      path="/api/register",
   *      operationId="registerUser",
   *      tags={"Authentication"},
   *      summary="Register a new user",
   *      description="Registers a new user and returns an access token",
   *      @OA\RequestBody(
   *          required=true,
   *          @OA\JsonContent(ref="#/components/schemas/ApiRegisterRequest")
   *      ),
   *      @OA\Response(
   *          response=201,
   *          description="Successful registration",
   *          @OA\JsonContent(
   *              @OA\Property(property="message", type="string", example="User registered successfully"),
   *              @OA\Property(property="access_token", type="string", example="eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9..."),
   *              @OA\Property(property="token_type", type="string", example="Bearer"),
   *              @OA\Property(property="data", ref="#/components/schemas/User")
   *          )
   *      ),
   *      @OA\Response(response=422, description="Validation Error")
   * )
   */
  public function register(ApiRegisterRequest $request)
  {
    $roleName = $request->role; // 'renter' or 'owner'

    // Mapped to ID or slug logic. Assuming roles table seeding:
    // 1=admin, 2=owner, 3=renter.
    $roleId = $roleName === 'owner' ? 2 : 3;

    $user = User::create([
      'name' => $request->name,
      'email' => $request->email,
      'phone' => $request->phone,
      'password' => Hash::make($request->password),
    ]);

    $user->roles()->attach($roleId);

    // Dispatch events
    event(new Registered($user));
    event(new UserRegistered($user));

    // Create Token
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'message' => 'User registered successfully',
      'data' => new UserResource($user),
      'access_token' => $token,
      'token_type' => 'Bearer',
    ], 201);
  }

  /**
   * @OA\Post(
   *      path="/api/login",
   *      operationId="loginUser",
   *      tags={"Authentication"},
   *      summary="Login user",
   *      description="Authenticate user and return access token",
   *      @OA\RequestBody(
   *          required=true,
   *          @OA\JsonContent(
   *              required={"email","password"},
   *              @OA\Property(property="email", type="string", format="email", example="user@example.com"),
   *              @OA\Property(property="password", type="string", format="password", example="password")
   *          )
   *      ),
   *      @OA\Response(
   *          response=200,
   *          description="Successful login",
   *          @OA\JsonContent(
   *              @OA\Property(property="message", type="string", example="Login successful"),
   *              @OA\Property(property="access_token", type="string", example="..."),
   *              @OA\Property(property="token_type", type="string", example="Bearer"),
   *              @OA\Property(property="data", ref="#/components/schemas/User")
   *          )
   *      ),
   *      @OA\Response(response=401, description="Invalid credentials")
   * )
   */
  public function login(ApiLoginRequest $request)
  {
    if (!Auth::attempt($request->only('email', 'password'))) {
      return response()->json([
        'message' => 'Invalid login credentials'
      ], 401);
    }

    $user = User::where('email', $request->email)->firstOrFail();

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'message' => 'Login successful',
      'data' => new UserResource($user),
      'access_token' => $token,
      'token_type' => 'Bearer',
    ]);
  }

  /**
   * @OA\Post(
   *      path="/api/logout",
   *      operationId="logoutUser",
   *      tags={"Authentication"},
   *      summary="Logout user",
   *      security={{"bearerAuth":{}}},
   *      description="Revoke current access token",
   *      @OA\Response(
   *          response=200,
   *          description="Successful logout",
   *          @OA\JsonContent(@OA\Property(property="message", type="string", example="Successfully logged out"))
   *      )
   * )
   */
  public function logout(Request $request)
  {
    // Revoke the token that was used to authenticate the current request
    $request->user()->currentAccessToken()->delete();

    return response()->json([
      'message' => 'Successfully logged out'
    ]);
  }

  /**
   * @OA\Get(
   *      path="/api/me",
   *      operationId="getAuthenticatedUser",
   *      tags={"Authentication"},
   *      summary="Get authenticated user profile",
   *      security={{"bearerAuth":{}}},
   *      @OA\Response(
   *          response=200,
   *          description="User profile data",
   *          @OA\JsonContent(ref="#/components/schemas/User")
   *      )
   * )
   */
  public function me(Request $request)
  {
    return new UserResource($request->user());
  }

  /**
   * Send reset password link.
   */
  public function forgotPassword(ApiForgotPasswordRequest $request)
  {
    $status = Password::sendResetLink($request->only('email'));

    if ($status === Password::RESET_LINK_SENT) {
      return response()->json(['message' => __($status)]);
    }

    throw ValidationException::withMessages([
      'email' => [__($status)],
    ]);
  }

  /**
   * Reset user password.
   */
  public function resetPassword(ApiResetPasswordRequest $request)
  {
    $status = Password::reset(
      $request->only('email', 'password', 'password_confirmation', 'token'),
      function ($user, $password) {
        $user->forceFill([
          'password' => Hash::make($password)
        ])->setRememberToken(Str::random(60));

        $user->save();

        event(new \Illuminate\Auth\Events\PasswordReset($user));
      }
    );

    if ($status === Password::PASSWORD_RESET) {
      return response()->json(['message' => __($status)]);
    }

    throw ValidationException::withMessages([
      'email' => [__($status)],
    ]);
  }
}
