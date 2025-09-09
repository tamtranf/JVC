<?php

namespace App\Http\Controllers\Api\Shire;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\DB\DatabaseManager;

class HistoryListController extends Controller
{
  /**
   * 伝票区分を日本語に変換
   *
   * @param int|null $kubun
   * @return string
   */
  private function convertDempyoKubun(?int $kubun): string
  {
    return match($kubun) {
      1 => '入荷',
      2 => '返品',
      default => 'その他'
    };
  }

  /**
   * 伝票ステータスを日本語に変換
   *
   * @param int|null $status
   * @return string
   */
  private function convertDempyoStatus(?int $status): string
  {
    return match($status) {
      1 => '登録済',
      2 => '登録（修正あり）',
      default => '未登録'
    };
  }

  /**
   * 仕入処理方法を日本語に変換
   *
   * @param int|null $syori
   * @return string
   */
  private function convertShireSyori(?int $syori): string
  {
    return match($syori) {
      1 => '手入力',
      2 => '写真自動取込',
      default => 'その他'
    };
  }

  /**
   * Get the history list data
   *
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function index(Request $request)
  {
    // バリデーション
    $validator = Validator::make($request->all(), [
      'page_id' => 'required|string',
      'process_code' => 'required|string',
      'operation_code' => 'required|string',
      'send_ymd' => 'required|numeric',
      'keiyaku_id' => 'required',
      'unei_hojin_code' => 'required|string',
      'tenpo_code' => 'required|string',
      'user_id' => 'required',
      'kensaku_zyouken' => 'required|numeric',
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => 'error',
        'message' => 'Required parameters are missing',
        'errors' => $validator->errors()
      ], 400);
    }

    try {
      // 仕入伝票データを取得
      $shiireDempyoList = DatabaseManager::findWithRaw([
        'table' => 't_shiire_dempyo as d',
        'rawColumns' => [
          'd.sequence_bango',
          'd.nohinsho_bango',
          'd.nyuka_ymd',
          'd.shukka_ymd',
          'd.shiiresaki_code',
          's.shiiresaki_meisho',
          'd.tenpo_code',
          't.tenpo_meisho',
          'COUNT(DISTINCT m.gyo_bango) as syurui_su',
          'd.suryo_gokei',
          'd.kingaku_gokei',
          'd.tantosha_mei as torikomi_tantosha_mei',
          'd.tantosha_mei',
          'd.dempyo_kubun',
          'd.dempyo_status',
          'd.shire_syori'
        ],
        'joins' => [
          [
            'table' => 'm_shiiresaki as s',
            'conditions' => [
              'd.shiiresaki_code' => ['=', 's.shiiresaki_code'],
              'd.unei_hojin_code' => ['=', 's.unei_hojin_code']
            ]
          ],
          [
            'table' => 'm_kyoten_tempo as t',
            'conditions' => [
              'd.tenpo_code' => ['=', 't.tenpo_code'],
              'd.unei_hojin_code' => ['=', 't.unei_hojin_code']
            ]
          ],
          [
            'table' => 't_shiire_meisai as m',
            'conditions' => [
              'd.sequence_bango' => ['=', 'm.sequence_bango'],
              'd.unei_hojin_code' => ['=', 'm.unei_hojin_code']
            ]
          ]
        ],
        'conditions' => [
          'd.unei_hojin_code' => ['=', $request->unei_hojin_code],
          'd.tenpo_code' => ['=', $request->tenpo_code]
        ],
        'groupBy' => [
          'd.sequence_bango',
          'd.nohinsho_bango',
          'd.nyuka_ymd',
          'd.shukka_ymd',
          'd.shiiresaki_code',
          's.shiiresaki_meisho',
          'd.tenpo_code',
          't.tenpo_meisho',
          'd.suryo_gokei',
          'd.kingaku_gokei',
          'd.tantosha_mei',
          'd.dempyo_kubun',
          'd.dempyo_status',
          'd.shire_syori'
        ],
        'orderBy' => [
          'd.nyuka_ymd' => 'desc',
          'd.sequence_bango' => 'desc'
        ],
        'cache' => 5 // 5分キャッシュ
      ]);

      // 取得したデータの日本語変換処理
      foreach ($shiireDempyoList as $dempyo) {
        $dempyo->dempyo_kubun = $this->convertDempyoKubun($dempyo->dempyo_kubun);
        $dempyo->tenpo_stats = $this->convertDempyoStatus($dempyo->dempyo_status);
        $dempyo->shiire_syori = $this->convertShireSyori($dempyo->shire_syori);
        unset($dempyo->dempyo_status);
      }

      // 各伝票の明細データを取得
      foreach ($shiireDempyoList as &$dempyo) {
        $shiire_meisai = DatabaseManager::find([
          'table' => 't_shiire_meisai as m',
          'joins' => [
            [
              'table' => 'm_shohin as s',
              'conditions' => [
                'm.shohin_code' => ['=', 's.shohin_code'],
                'm.unei_hojin_code' => ['=', 's.unei_hojin_code']
              ]
            ]
          ],
          'conditions' => [
            'm.sequence_bango' => ['=', $dempyo->sequence_bango],
            'm.unei_hojin_code' => ['=', $request->unei_hojin_code]
          ],
          'select' => [
            'm.shohin_code',
            's.shohin_mei',
            's.tanmatsu_handan',
            'm.suryo',
            'm.shiire_tanka',
            'm.kotai_shikibetsu'
          ],
          'orderBy' => [
            'm.gyo_bango' => 'asc'
          ],
          'cache' => 5 // 5分キャッシュ
        ]);

        // 個体識別番号を配列に変換
        foreach ($shiire_meisai as &$meisai) {
          if ($meisai->kotai_shikibetsu) {
            $meisai->kotai_shikibetsu_id = [$meisai->kotai_shikibetsu];
          } else {
            $meisai->kotai_shikibetsu_id = [];
          }
          unset($meisai->kotai_shikibetsu);
        }

        $dempyo->shiire_meisai = $shiire_meisai;
      }

      // レスポンスデータの作成
      $responseData = [
        'page_id' => 'SHIIRE_TENYURYOKU_SHOHIN',
        'process_code' => 'SHIIRE',
        'operation_code' => 'REPLAY_SHIRE_ICHIRAN',
        'send_ymd' => intval(date('Ymd')),
        'shiire_dempyo' => $shiireDempyoList
      ];

      return response()->json([
        'status' => 'success',
        'data' => $responseData
      ]);

    } catch (\Exception $e) {
      return response()->json([
        'status' => 'error',
        'message' => 'データの取得に失敗しました。',
        'error' => $e->getMessage()
      ], 500);
    }
  }
}