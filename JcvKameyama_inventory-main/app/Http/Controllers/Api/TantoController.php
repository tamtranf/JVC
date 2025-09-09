<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MTanto;
use Illuminate\Http\JsonResponse;

class TantoController extends Controller
{
  /**
   *
   * /api/tanto-list
   *
   *
   */
  public function index(): JsonResponse
  {
    $tantos = MTanto::select('tantosha_mei', 'user_id')->get();

    return response()->json($tantos);
  }
}
