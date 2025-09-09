<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class ShireAuth
{
  public function handle(Request $request, Closure $next)
  {
    if (!session()->has('shire_user')) {
      Log::info('ShireAuth middleware rejected');
      return response()->json(['authenticated' => false], 401);
    }
    // Log::info('ShireAuth middleware accepted');
    return $next($request);
  }
}
