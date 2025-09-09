<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MUneiHoujinSeeder extends Seeder
{
    /**
     * 運営法人マスタのシーダー
     */
    public function run(): void
    {
        $now = Carbon::now();
        $today = (int)$now->format('Ymd');
        $time = (int)$now->format('His');
        
        $houjins = [
            [
                'unei_hojin_code' => '000001',
                'hojin_mei' => 'テスト運営法人1',
                'hojin_ryakusho' => 'テスト1',
                'hojin_kana_mei' => 'テストウンエイホウジン1',
                'keiyaku_id' => 'K0001',
                'donyu_kaishi_ymd' => $today,
                'tekiyo_kaishi_ymd' => $today,
                'oya_unei_hojin_code' => null,
                'keiyaku_keitai' => 1,
                'system_kannrisha' => 'admin',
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
                'hojin_mei' => 'テスト運営法人2',
                'hojin_ryakusho' => 'テスト2',
                'hojin_kana_mei' => 'テストウンエイホウジン2',
                'keiyaku_id' => 'K0002',
                'donyu_kaishi_ymd' => $today,
                'tekiyo_kaishi_ymd' => $today,
                'oya_unei_hojin_code' => '000001',
                'keiyaku_keitai' => 2,
                'system_kannrisha' => 'admin',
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

        DB::table('m_unei_houjin')->insert($houjins);
    }
} 