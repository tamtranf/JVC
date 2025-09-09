<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MKyotenTempoSeeder extends Seeder
{
    /**
     * 拠点・店舗マスタのシーダー
     */
    public function run(): void
    {
        $now = Carbon::now();
        $today = (int)$now->format('Ymd');
        $time = (int)$now->format('His');
        
        $tempos = [
            // 運営法人コード000001の店舗
            [
                'unei_hojin_code' => '000001',
                'tenpo_code' => '1234',
                'tenpo_meisho' => 'ドコモショップ東京店',
                'yubin_bango' => 1000001,
                'tempo_juusho_1' => '東京都千代田区',
                'tempo_juusho_2' => '1-1-1',
                'tenpo_kubun' => 1,
                'tempo_group_id' => 1,
                'toroku_ymd' => $today,
                'toroku_hms' => $time,
                'toroku_user_id' => 'SYSTEM',
                'koshin_ymd' => $today,
                'koshin_hms' => $time,
                'koshin_user_id' => 'SYSTEM',
                'sakujo_ymd' => null,
                'sakujo_hms' => null,
                'sakujo_user_id' => null,
                'sakujo_flag' => 0,
            ],
            [
                'unei_hojin_code' => '000001',
                'tenpo_code' => '1235',
                'tenpo_meisho' => 'ドコモショップ大阪店',
                'yubin_bango' => 5300001,
                'tempo_juusho_1' => '大阪府大阪市北区',
                'tempo_juusho_2' => '2-2-2',
                'tenpo_kubun' => 1,
                'tempo_group_id' => 1,
                'toroku_ymd' => $today,
                'toroku_hms' => $time,
                'toroku_user_id' => 'SYSTEM',
                'koshin_ymd' => $today,
                'koshin_hms' => $time,
                'koshin_user_id' => 'SYSTEM',
                'sakujo_ymd' => null,
                'sakujo_hms' => null,
                'sakujo_user_id' => null,
                'sakujo_flag' => 0,
            ],
            
            // 運営法人コード000002の店舗
            [
                'unei_hojin_code' => '000002',
                'tenpo_code' => '12361',
                'tenpo_meisho' => 'テスト店1',
                'yubin_bango' => 2000001,
                'tempo_juusho_1' => '神奈川県横浜市',
                'tempo_juusho_2' => '3-3-3',
                'tenpo_kubun' => 2,
                'tempo_group_id' => 2,
                'toroku_ymd' => $today,
                'toroku_hms' => $time,
                'toroku_user_id' => 'SYSTEM',
                'koshin_ymd' => $today,
                'koshin_hms' => $time,
                'koshin_user_id' => 'SYSTEM',
                'sakujo_ymd' => null,
                'sakujo_hms' => null,
                'sakujo_user_id' => null,
                'sakujo_flag' => 0,
            ],
            [
                'unei_hojin_code' => '000002',
                'tenpo_code' => '12362',
                'tenpo_meisho' => 'テスト店2',
                'yubin_bango' => 2100001,
                'tempo_juusho_1' => '神奈川県川崎市',
                'tempo_juusho_2' => '4-4-4',
                'tenpo_kubun' => 2,
                'tempo_group_id' => 2,
                'toroku_ymd' => $today,
                'toroku_hms' => $time,
                'toroku_user_id' => 'SYSTEM',
                'koshin_ymd' => $today,
                'koshin_hms' => $time,
                'koshin_user_id' => 'SYSTEM',
                'sakujo_ymd' => null,
                'sakujo_hms' => null,
                'sakujo_user_id' => null,
                'sakujo_flag' => 0,
            ],
            [
                'unei_hojin_code' => '000002',
                'tenpo_code' => '12363',
                'tenpo_meisho' => 'テスト店3',
                'yubin_bango' => 2200001,
                'tempo_juusho_1' => '神奈川県相模原市',
                'tempo_juusho_2' => '5-5-5',
                'tenpo_kubun' => 2,
                'tempo_group_id' => 2,
                'toroku_ymd' => $today,
                'toroku_hms' => $time,
                'toroku_user_id' => 'SYSTEM',
                'koshin_ymd' => $today,
                'koshin_hms' => $time,
                'koshin_user_id' => 'SYSTEM',
                'sakujo_ymd' => null,
                'sakujo_hms' => null,
                'sakujo_user_id' => null,
                'sakujo_flag' => 0,
            ],
            [
                'unei_hojin_code' => '000002',
                'tenpo_code' => '12374',
                'tenpo_meisho' => 'テスト店4',
                'yubin_bango' => 2300001,
                'tempo_juusho_1' => '神奈川県藤沢市',
                'tempo_juusho_2' => '6-6-6',
                'tenpo_kubun' => 2,
                'tempo_group_id' => 2,
                'toroku_ymd' => $today,
                'toroku_hms' => $time,
                'toroku_user_id' => 'SYSTEM',
                'koshin_ymd' => $today,
                'koshin_hms' => $time,
                'koshin_user_id' => 'SYSTEM',
                'sakujo_ymd' => null,
                'sakujo_hms' => null,
                'sakujo_user_id' => null,
                'sakujo_flag' => 0,
            ],
        ];

        DB::table('m_kyoten_tempo')->insert($tempos);
    }
} 