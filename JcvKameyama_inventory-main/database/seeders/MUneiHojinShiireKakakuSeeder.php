<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MUneiHojinShiireKakakuSeeder extends Seeder
{
    /**
     * 運営法人仕入価格マスタのシーダー
     */
    public function run(): void
    {
        $now = Carbon::now();
        $today = (int)$now->format('Ymd');
        $time = (int)$now->format('His');
        
        $shiireKakakus = [];
        
        // 商品コード1000から1100までのテストデータを生成
        for ($i = 1000; $i <= 1100; $i++) {
            $shohinCode = str_pad($i, 4, '0', STR_PAD_LEFT);
            
            // 各商品に対して3つの仕入先のデータを生成
            for ($j = 1; $j <= 1; $j++) {
                
                $shiireKakakus[] = [
                    'unei_hojin_code' => '000001',
                    'shiiresaki_code' => '0',
                    'shohin_code' => $shohinCode,
                    'yuko_kaishi_ymd' => $today,
                    'shiire_kakaku' => rand(1000, 10000), // 1,000円から10,000円のランダムな価格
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
        }

        // チャンクに分けて挿入（メモリ効率化）
        foreach (array_chunk($shiireKakakus, 20) as $chunk) {
            DB::table('m_unei_hojin_shiire_kakaku')->insert($chunk);
        }
    }
} 