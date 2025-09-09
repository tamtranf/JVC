<?php

namespace App\Http\Controllers\Api\Shire;

use App\Http\Controllers\Controller;
use App\Models\MTanto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

  /**
   *
   * /api/shire/login
   *
   *
   *
   */
  public function login(Request $request): JsonResponse
  {
    $request->validate([
      'tantosha_code' => 'required',
      'password' => 'required',
    ]);

    $tanto = MTanto::where('user_id', $request->tantosha_code)
      ->where('sakujo_flag', 0)
      ->first();

    if (!$tanto || !Hash::check($request->password, $tanto->password)) {
      return response()->json([
        'success' => false,
        'message' => '担当者コードまたはパスワードが正しくありません。'
      ], 401);
    }

    // Store in session with shire prefix
    session(['shire_user' => $tanto]);


    return response()->json([
      'success' => true,
      'user' => [
        'tantosha_mei' => $tanto->tantosha_mei,
        'user_id' => $tanto->user_id,
        'kyoten_cd' => $tanto->kyoten_cd,
        'keiyaku_id' => "test", // FIXME: It is temporary, need to load it from the database
      ]
    ]);
  }

  /**
   *
   * /api/shire/logout
   *
   *
   */
  public function logout(): JsonResponse
  {
    session()->forget('shire_user');

    return response()->json([
      'success' => true
    ]);
  }

  /**
   *
   * /api/shire/check-auth
   *
   *
   *
   */
  public function checkAuth(): JsonResponse
  {
    if (!session()->has('shire_user')) {
      return response()->json(['authenticated' => false], 401);
    }

    $user = session('shire_user');
    return response()->json([
      'authenticated' => true,
      'user' => [
        'tantosha_mei' => $user->tantosha_mei,
        'user_id' => $user->user_id,
        'kyoten_cd' => $user->kyoten_cd,
        'keiyaku_id' => "test", // FIXME: It is temporary, need to load it from the database
      ]
    ]);
  }
}
