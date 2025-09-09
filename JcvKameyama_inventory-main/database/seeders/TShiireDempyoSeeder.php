<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TShiireDempyoSeeder extends Seeder
{
    /**
     * 仕入伝票データのシーダー
     */
    public function run(): void
    {
        $now = Carbon::now();
        $today = (int)$now->format('Ymd');
        $time = (int)$now->format('His');
        
        $dempyos = [];
        
        // 10件のテストデータを生成
        for ($i = 1; $i <= 10; $i++) {
            $sequenceBango = 'SD' . str_pad($i, 11, '0', STR_PAD_LEFT);
            $nyukaYmd = (int)$now->subDays(rand(0, 30))->format('Ymd');
            $shukkaYmd = (int)Carbon::createFromFormat('Ymd', (string)$nyukaYmd)->subDays(1)->format('Ymd');
            
            $dempyos[] = [
                'sequence_bango' => $sequenceBango,
                'unei_hojin_code' => '000001',
                'dempyo_bango' => 'D' . str_pad($i, 11, '0', STR_PAD_LEFT),
                'tenpo_code' => 'STORE001',
                'dempyo_kubun' => 1, // 1: 通常
                'nyuka_ymd' => $nyukaYmd,
                'shukka_ymd' => $shukkaYmd,
                'shiiresaki_code' => str_pad($i % 3 + 1, 6, '0', STR_PAD_LEFT),
                'nohinsho_bango' => 'NO' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'akakuro_kubun' => 0, // 0: 黒
                'tantosha_code' => 'STAFF' . $i,
                'tantosha_mei' => '担当者' . $i,
                'suryo_gokei' => rand(1, 100),
                'kingaku_gokei' => rand(10000, 1000000),
                'shohizei_kingaku' => rand(1000, 100000),
                'zeikomi_kingaku_gokei' => rand(11000, 1100000),
                'moto_kosya_dempyo_bango' => null,
                'dempyo_status' => 1, // 1: 登録済
                'shire_syori' => 1, // 1: 手入力
                'biko' => 'テストデータ' . $i,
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
        foreach (array_chunk($dempyos, 5) as $chunk) {
            DB::table('t_shiire_dempyo')->insert($chunk);
        }
    }
} 