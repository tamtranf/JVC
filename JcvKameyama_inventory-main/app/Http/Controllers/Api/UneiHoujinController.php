<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class UneiHoujinController extends Controller
{
  /**
   * Load companies list
   *
   * @param Request $request
   * @return JsonResponse
   *
   * /api/company-name-list
   *
   */
  public function loadCompanies(Request $request): JsonResponse
  {
    $validator = Validator::make($request->all(), [
      'page_id' => 'required|string',
      'process_code' => 'required|string',
      'operation_code' => 'required|string',
      'send_ymd' => 'required|integer'
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => 'error',
        'message' => 'Invalid parameters',
        'errors' => $validator->errors()
      ], 422);
    }

    // m_unei_houjinテーブルからデータを取得
    $uneiHoujinList = DB::table('m_unei_houjin')
      ->select('unei_hojin_code', 'hojin_mei', 'keiyaku_id')
      ->where('sakujo_flag', 0)
      ->orderBy('unei_hojin_code')
      ->get()
      ->toArray();

    // Collectionをネイティブな配列に変換
    $uneiHojinArray = [];
    foreach ($uneiHoujinList as $item) {
      $uneiHojinArray[] = [
        'unei_hojin_code' => $item->unei_hojin_code,
        'hojin_mei' => $item->hojin_mei,
        'keiyaku_id' => $item->keiyaku_id
      ];
    }

    // レスポンスデータを構築
    $responseData = [
      'status' => 'success',
      'data' => [
        'page_id' => "SHIIRE_TENYURYOKU_SHOHIN",
        'process_code' => "SHIIRE",
        'operation_code' => "REPLAY_UNEI_HOJIN_CODE",
        'send_ymd' => (int) date('Ymd'),
        'unei_hojin' => $uneiHojinArray
      ]
    ];

    return response()->json($responseData);
  }

  /**
   * Load stores for a specific company
   *
   * @param Request $request
   * @return JsonResponse
   *
   * /api/store-name-list
   */
  public function loadStores(Request $request): JsonResponse
  {
    $validator = Validator::make($request->all(), [
      'page_id' => 'required|string',
      'process_code' => 'required|string',
      'operation_code' => 'required|string',
      'send_ymd' => 'required|integer',
      'keiyaku_id' => 'required|string',
      'unei_hojin_code' => 'required|string'
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => 'error',
        'message' => 'Invalid parameters',
        'errors' => $validator->errors()
      ], 422);
    }

    $uneiHojinCode = $request->input('unei_hojin_code');

    // m_kyoten_tempoテーブルからデータを取得
    $storesList = DB::table('m_kyoten_tempo')
      ->select('tenpo_code', 'tenpo_meisho')
      ->where('unei_hojin_code', $uneiHojinCode)
      ->where('sakujo_flag', 0) // 削除フラグが0のレコードのみ
      ->orderBy('tenpo_code')
      ->get();

    // Collectionをネイティブな配列に変換
    $stores = [];
    foreach ($storesList as $store) {
      $stores[] = [
        'tenpo_code' => $store->tenpo_code,
        'tenpo_meisho' => $store->tenpo_meisho
      ];
    }

    return response()->json([
      'status' => 'success',
      'data' => [
        'page_id' => "SHIIRE_TENYURYOKU_SHOHIN",
        'process_code' => "SHIIRE",
        'operation_code' => "REPLAY_TENPO_CODE",
        'send_ymd' => (int) date('Ymd'),
        'tenpo' => $stores
      ]
    ]);
  }
}
