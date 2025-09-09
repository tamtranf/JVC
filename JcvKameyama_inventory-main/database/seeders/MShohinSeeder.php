<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MShohinSeeder extends Seeder
{
    /**
     * 商品マスタのシーダー
     */
    public function run(): void
    {
        $now = Carbon::now();
        $today = (int)$now->format('Ymd');
        $time = (int)$now->format('His');
        
        // 過去日付の範囲を設定（1年前から今日まで）
        $startDate = Carbon::now()->subYear();
        $endDate = Carbon::now()->subDay(); // 昨日まで
        
        $shohins = [];
        
        // 1000から1100までの連番でテストデータを生成
        for ($i = 1000; $i <= 1100; $i++) {
            // ランダムな過去日付を生成
            $randomDate = Carbon::createFromTimestamp(
                rand($startDate->timestamp, $endDate->timestamp)
            );
            $hatsubaiDate = (int)$randomDate->format('Ymd');
            
            $shohins[] = [
                'unei_hojin_code' => '000001',
                'shohin_code' => str_pad($i, 4, '0', STR_PAD_LEFT), // 000001形式
                'shohin_mei' => "テスト商品{$i}",
                'pos_hyoji_shohin_mei' => "商品{$i}",
                'receipt_hyoji_shohin_mei' => "テスト商品{$i}",
                'jan_code' => '49' . str_pad($i, 11, '0', STR_PAD_LEFT), // JANコード13桁
                'kishu_code' => 'MACHINE' . str_pad($i - 999, 3, '0', STR_PAD_LEFT),
                'daibunrui_code' => str_pad(($i % 5) + 1, 3, '0', STR_PAD_LEFT), // 001-005の循環
                'chubunrui_code' => str_pad(($i % 5) + 1, 3, '0', STR_PAD_LEFT) . '001', // 001001-005001の循環
                'hatsubai_ymd' => $hatsubaiDate, // ランダムな過去日付
                'tekiyo_kaishi_ymd' => $hatsubaiDate, // 発売日と同じ日付
                'tanmatsu_handan' => $i % 3, // 0,1の循環
                'yuko_flag' => 1,
                'shohizei_kubun' => ($i % 2) + 1, // 1,2の循環
                'keigen_zeiritsu_taiou' => $i % 2, // 0,1の循環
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
            ];
        }

        // チャンクに分けて挿入（メモリ効率化）
        foreach (array_chunk($shohins, 20) as $chunk) {
            DB::table('m_shohin')->insert($chunk);
        }
    }
}