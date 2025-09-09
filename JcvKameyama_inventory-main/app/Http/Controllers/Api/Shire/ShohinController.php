<?php

namespace App\Http\Controllers\Api\Shire;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ShohinController extends Controller
{
  private array $shohinList = [];
  private array $suppliersList = [];


  public function __construct()
  {


    // FIXME: データベースからのロードを実装する場合は、このコードを削除します。// Remove this code when implement the load from the database.
    $tanmatsu_handan = 0;
    for ($i = 1; $i <= 1000; $i++) {
      $tanmatsu_handan++;
      if ($tanmatsu_handan > 2) {
        $tanmatsu_handan = 0;
      }

      $arr = [
        config('constants.DEVICE_CLASSIFICATION_TERMINAL') => '端末',
        config('constants.DEVICE_CLASSIFICATION_SIM') => 'SIM',
        config('constants.DEVICE_CLASSIFICATION_OTHER') => 'それ以外'
      ];
      $this->shohinList[] = [
        "shohin_code" => 999 + $i,
        "shohin_name" => "商品サンプル " . $i . " (" . $arr[$tanmatsu_handan] . ")",
        "shiire_tanka" => 800 + ($i * 23),
        "tanmatsu_handan" => $tanmatsu_handan  // 1:端末　2:SIM　0:それ以外
      ];
    }

    // FIXME: データベースからのロードを実装する場合は、このコードを削除します。// Remove this code when implement the load from the database.
    $this->suppliersList = [
      ['id' => 1, 'code' => 'SUP001', 'name' => 'サプライヤー1'],
      ['id' => 2, 'code' => 'SUP002', 'name' => 'サプライヤー2'],
      ['id' => 3, 'code' => 'SUP003', 'name' => 'サプライヤー3'],
      ['id' => 4, 'code' => 'SUP004', 'name' => 'サプライヤー4'],
      ['id' => 5, 'code' => 'SUP005', 'name' => 'サプライヤー5'],
    ];
  }

  /**
   * @param \Illuminate\Http\Request $request
   * @return JsonResponse|mixed
   *
   * /api/shire/get-shohin-by-code
   *
   */
  public function getShohinByCode(Request $request): JsonResponse
  {
    Log::info('Received data (getShohinByCode):', $request->all());
    // 必要なすべてのパラメータを検証する // Validate all required parameters
    $request->validate([
      'page_id' => 'required',
      'process_code' => 'required',
      'operation_code' => 'required',
      'send_ymd' => 'required|integer',
      'keiyaku_id' => 'required',
      'unei_hojin_code' => 'required',
      'tenpo_code' => 'required',
      'user_id' => 'required',
      'shiiresaki_code' => 'required',
      'shohin_code' => 'required'
    ]);

    // 商品マスタから商品データを取得
    $shohin = \App\DB\DatabaseManager::findOne([
      'table' => 'm_shohin',
      'conditions' => [
        'unei_hojin_code' => ['=', $request->unei_hojin_code],
        'shohin_code' => ['=', $request->shohin_code],
        'yuko_flag' => ['=', 1]
      ],
      'cache' => 60 // 60分キャッシュ
    ]);

    if (!$shohin) {
      return response()->json([
        'success' => false,
        'message' => '商品マスタに存在しません。',
        'subMessage' => '入力をやり直してください。',
        'rowMessage' => 'この商品コードはマスタに登録されていません'
      ], 404);
    }

    // 仕入価格マスタから価格データを取得（最新の有効開始日のデータを取得）
    $shiireKakaku = \App\DB\DatabaseManager::findOne([
      'table' => 'm_unei_hojin_shiire_kakaku',
      'conditions' => [
        'unei_hojin_code' => ['=', $request->unei_hojin_code],
        'shiiresaki_code' => ['=', $request->shiiresaki_code],
        'shohin_code' => ['=', $request->shohin_code],
        'yuko_kaishi_ymd' => ['<=', (int)date('Ymd')]
      ],
      'orderBy' => [
        'yuko_kaishi_ymd' => 'desc'
      ],
      'cache' => 60 // 60分キャッシュ
    ]);

    return response()->json([
      'success' => true,
      'data' => [
        'page_id' => 'SHIIRE_TENYURYOKU_SHOHIN',
        'process_code' => 'SHIIRE',
        'operation_code' => 'REPLY_SHOHIN_CODE',
        'shohin_code' => $shohin->shohin_code,
        'shohin_name' => $shohin->shohin_mei,
        'shiire_tanka' => $shiireKakaku ? $shiireKakaku->shiire_kakaku : 0,
        'tanmatsu_handan' => $shohin->tanmatsu_handan
      ]
    ]);
  }

  /**
   * Summary of getSuppliersList
   * @param \Illuminate\Http\Request $request
   * @return JsonResponse|mixed
   *
   * /api/shire/suppliers-list
   *
   * Used at field 仕入先 at ManualInputStep1.vue
   */
  public function getSuppliersList(Request $request): JsonResponse
  {
    return response()->json([
      'status' => 'success',
      'data' => $this->suppliersList
    ]);
  }

  /**
   * Handle serial number input submission
   *
   * @param Request $request
   * @return JsonResponse
   *
   * /api/shire/check-serial-numbers
   */
  public function checkSerialNumbers(Request $request): JsonResponse
  {
    Log::info('Received data (checkSerialNumbers):', $request->all());
    // Validate all required parameters
    $request->validate([
      'page_id' => 'required|string',
      'process_code' => 'required|string',
      'operation_code' => 'required|string',
      'send_ymd' => 'required|integer',
      'keiyaku_id' => 'required|string',
      'unei_hojin_code' => 'required|string',
      'tenpo_code' => 'required|string',
      'user_id' => 'required|string',
      'shohin_cd' => 'required|string',
      'kotai_shikibetsu_id' => 'required|array',
      'kotai_shikibetsu_id.*' => 'string',
      'tanmatsu_handan' => 'required|integer'
    ]);



    // Note, the user is validated at the middleware, so don't need to validate it here.
    // But if you want to get the user from session, you can get it with method like this:
    // ユーザーはミドルウェアで検証されているため、ここでは検証する必要はありません。
    // ただし、セッションからユーザーを取得したい場合は、次のようなメソッドを使用して取得できます。
    //  $user = session('shire_user');


    // TODO: Implement actual serial number saving logic



    // 11111111111111111111  はテスト用の番号です。
    // 111111111111111111111111111111 はテスト用の番号です。
    $error_kotai_shikibetsu_id = [];
    if (in_array('11111111111111111111', $request->kotai_shikibetsu_id)) {
      $error_kotai_shikibetsu_id[] = "11111111111111111111";
    }
    if (in_array('111111111111111111111111111111', $request->kotai_shikibetsu_id)) {
      $error_kotai_shikibetsu_id[] = "111111111111111111111111111111";
    }

    return response()->json([
      'status' => 'success',
      'data' => [
        'page_id' => "SHIIRE_TENYURYOKU_SHOHIN",
        'process_code' => "SHIIRE",
        'operation_code' => "REPLY_KOTAI_SHIKIBETSU_ID",
        'send_ymd' => (int) date('Ymd'),
        "error_kotai_shikibetsu_id" => $error_kotai_shikibetsu_id
      ]
    ]);
  }

  /**
   * Handle saving shire data
   *
   * @param Request $request
   * @return JsonResponse
   *
   * /api/shire/save-shire
   */
  public function saveShire(Request $request): JsonResponse
  {
    // log all received data
    Log::info('Received data (saveShire):', $request->all());

    $dempyo_status = 1; // 登録済
    $shire_syori = 1; // 手入力

    // Validate all required parameters
    $request->validate([
      'page_id' => 'required|string',
      'process_code' => 'required|string',
      'operation_code' => 'required|string',
      'send_ymd' => 'required|integer',
      'keiyaku_id' => 'required|string',
      'unei_hojin_code' => 'required|string',
      'tenpo_code' => 'required|string',
      'user_id' => 'required|string',

      'nohinsho_bango' => 'required|string',
      'nyuka_ymd' => 'required|integer',
      'shukka_ymd' => 'required|integer',
      'shiiresaki_code' => 'required|string',

      'shohin' => 'required|array',
      'shohin.*.shohin_code' => 'required|string',
      'shohin.*.suryo' => 'required|integer',
      'shohin.*.shiire_tanka' => 'required|integer',
      'shohin.*.kotai_shikibetsu' => 'array'
    ]);

    try {
      $self = $this; // $thisをローカル変数に保存
      return \App\DB\DatabaseManager::transaction(function () use ($request, $self, $dempyo_status, $shire_syori) {
        // シーケンス番号の生成処理は変更なし
        $sequenceBango = $self->generateSequenceBango();

        // 合計金額と消費税の計算
        list($suryoGokei, $kingakuGokei, $shohizeiKingaku) = $self->calculateTotals($request->shohin, $request);
        $zeikomiKingakuGokei = $kingakuGokei + $shohizeiKingaku;

        // 担当者名の取得
        $tanto = \App\DB\DatabaseManager::findOne([
          'table' => 'm_tanto',
          'conditions' => [
            'user_id' => $request->user_id
          ]
        ]);

        // 仕入伝票データの保存
        $dempyoData = [
          'sequence_bango' => $sequenceBango,
          'unei_hojin_code' => $request->unei_hojin_code,
          'dempyo_bango' => $sequenceBango,
          'tenpo_code' => $request->tenpo_code,
          'dempyo_kubun' => 1,
          'nyuka_ymd' => $request->nyuka_ymd,
          'shukka_ymd' => $request->shukka_ymd,
          'shiiresaki_code' => $request->shiiresaki_code,
          'nohinsho_bango' => $request->nohinsho_bango,
          'akakuro_kubun' => 0,
          'tantosha_code' => $request->user_id,
          'tantosha_mei' => $tanto ? $tanto->tantosha_mei : $request->user_id,
          'suryo_gokei' => $suryoGokei,
          'kingaku_gokei' => $kingakuGokei,
          'shohizei_kingaku' => $shohizeiKingaku,
          'zeikomi_kingaku_gokei' => $zeikomiKingakuGokei,
          'dempyo_status' => $dempyo_status,
          'shire_syori' => $shire_syori,
          'sakujo_flag' => 0
        ];

        \App\DB\DatabaseManager::save([
          'table' => 't_shiire_dempyo',
          'data' => $dempyoData,
          'conditions' => [
            'sequence_bango' => $sequenceBango,
            'unei_hojin_code' => $request->unei_hojin_code
          ],
          'userId' => $request->user_id
        ]);

        // 仕入明細データの作成と保存
        $meisaiDataList = $self->createMeisaiDataList($request, $sequenceBango);
        \App\DB\DatabaseManager::save([
          'table' => 't_shiire_meisai',
          'data' => $meisaiDataList,
          'userId' => $request->user_id
        ]);

        return response()->json([
          'status' => 'success',
          'data' => [
            'sequence_bango' => $sequenceBango,
            'message' => '仕入データを保存しました。'
          ]
        ]);
      });

    } catch (\Exception $e) {
      Log::error('Error in saveShire: ' . $e->getMessage());
      return response()->json([
        'status' => 'error',
        'message' => '仕入データの保存に失敗しました。',
        'error' => $e->getMessage()
      ], 500);
    }
  }

  /**
   * シーケンス番号を生成する
   *
   * @return string
   * @throws \Exception
   */
  private function generateSequenceBango(): string
  {
    $maxRetries = 5;
    $today = (int)date('Ymd');
    
    for ($attempt = 0; $attempt < $maxRetries; $attempt++) {
      // 当日の最大シーケンス番号を取得
      $result = \App\DB\DatabaseManager::findWithRaw([
        'table' => 't_shiire_dempyo',
        'rawColumns' => [
          'max_sequence' => 'MAX(CAST(SUBSTRING(sequence_bango, -4) AS UNSIGNED))'
        ],
        'conditions' => [
          'toroku_ymd' => ['=', $today]
        ]
      ]);

      $maxSequence = $result[0]->max_sequence ?? 0;
      $nextSequence = $maxSequence + 1;
      $sequenceBango = 'SD' . $today . str_pad($nextSequence, 4, '0', STR_PAD_LEFT);

      // 生成したシーケンス番号の重複チェック
      $exists = \App\DB\DatabaseManager::findOne([
        'table' => 't_shiire_dempyo',
        'conditions' => [
          'sequence_bango' => ['=', $sequenceBango]
        ]
      ]);

      if (!$exists) {
        return $sequenceBango;
      }

      if ($attempt === $maxRetries - 1) {
        throw new \Exception('シーケンス番号の生成に失敗しました。システム管理者に連絡してください。');
      }
    }
  }

  /**
   * 合計金額と消費税を計算する
   *
   * @param array $shohinList
   * @param Request $request
   * @return array
   */
  private function calculateTotals(array $shohinList, Request $request): array
  {
    $suryoGokei = 0;
    $kingakuGokei = 0;
    $shohizeiKingaku = 0;

    foreach ($shohinList as $item) {
      $suryoGokei += $item['suryo'];
      $kingaku = $item['suryo'] * $item['shiire_tanka'];
      $kingakuGokei += $kingaku;

      $shohinInfo = \App\DB\DatabaseManager::findOne([
        'table' => 'm_shohin',
        'conditions' => [
          'unei_hojin_code' => ['=', $request->unei_hojin_code],
          'shohin_code' => ['=', $item['shohin_code']]
        ]
      ]);

      if ($shohinInfo && $shohinInfo->shohizei_kubun === 1) {
        $zeiritsu = $shohinInfo->keigen_zeiritsu_taiou === 1 ? 0.08 : 0.10;
        $shohizeiKingaku += (int)($kingaku * $zeiritsu);
      }
    }

    return [$suryoGokei, $kingakuGokei, $shohizeiKingaku];
  }

  /**
   * 明細データリストを作成する
   *
   * @param Request $request
   * @param string $sequenceBango
   * @return array
   */
  private function createMeisaiDataList(Request $request, string $sequenceBango): array
  {
    $gyoBango = 1;
    $meisaiDataList = [];

    foreach ($request->shohin as $item) {
      $shohinInfo = \App\DB\DatabaseManager::findOne([
        'table' => 'm_shohin',
        'conditions' => [
          'unei_hojin_code' => ['=', $request->unei_hojin_code],
          'shohin_code' => ['=', $item['shohin_code']]
        ]
      ]);

      $zeiritsu = 0;
      $kazei_kubun = 0;
      if ($shohinInfo && $shohinInfo->shohizei_kubun === 1) {
        $kazei_kubun = 1;
        $zeiritsu = $shohinInfo->keigen_zeiritsu_taiou === 1 ? 8 : 10;
      }

      if (!empty($item['kotai_shikibetsu'])) {
        foreach ($item['kotai_shikibetsu'] as $kotaiId) {
          $meisaiDataList[] = [
            'sequence_bango' => $sequenceBango,
            'unei_hojin_code' => $request->unei_hojin_code,
            'gyo_bango' => $gyoBango++,
            'dempyo_bango' => $sequenceBango,
            'kyoten_code' => $request->tenpo_code,
            'dempyo_kubun' => 1,
            'nyuka_ymd' => $request->nyuka_ymd,
            'shukka_ymd' => $request->shukka_ymd,
            'shiiresaki_code' => $request->shiiresaki_code,
            'nohinsho_bango' => $request->nohinsho_bango,
            'akakuro_kubun' => 0,
            'shohin_code' => $item['shohin_code'],
            'suryo' => 1,
            'shiire_tanka' => $item['shiire_tanka'],
            'kingaku' => $item['shiire_tanka'],
            'kotai_shikibetsu' => $kotaiId,
            'kazei_kubun' => $kazei_kubun,
            'zeiritsu' => $zeiritsu,
            'sakujo_flag' => 0
          ];
        }
      } else {
        $meisaiDataList[] = [
          'sequence_bango' => $sequenceBango,
          'unei_hojin_code' => $request->unei_hojin_code,
          'gyo_bango' => $gyoBango++,
          'dempyo_bango' => $sequenceBango,
          'kyoten_code' => $request->tenpo_code,
          'dempyo_kubun' => 1,
          'nyuka_ymd' => $request->nyuka_ymd,
          'shukka_ymd' => $request->shukka_ymd,
          'shiiresaki_code' => $request->shiiresaki_code,
          'nohinsho_bango' => $request->nohinsho_bango,
          'akakuro_kubun' => 0,
          'shohin_code' => $item['shohin_code'],
          'suryo' => $item['suryo'],
          'shiire_tanka' => $item['shiire_tanka'],
          'kingaku' => $item['suryo'] * $item['shiire_tanka'],
          'kotai_shikibetsu' => null,
          'kazei_kubun' => $kazei_kubun,
          'zeiritsu' => $zeiritsu,
          'sakujo_flag' => 0
        ];
      }
    }

    return $meisaiDataList;
  }
}
