<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TShiireMeisaiSeeder extends Seeder
{
    /**
     * 仕入明細データのシーダー
     */
    public function run(): void
    {
        $now = Carbon::now();
        $today = (int)$now->format('Ymd');
        $time = (int)$now->format('His');
        
        $meisais = [];
        
        // 仕入伝票データを取得
        $dempyos = DB::table('t_shiire_dempyo')->get();
        
        foreach ($dempyos as $dempyo) {
            // 各伝票に対して5-15件のランダムな明細を生成
            $meisaiCount = rand(5, 15);
            
            for ($i = 1; $i <= $meisaiCount; $i++) {
                $shohinCode = str_pad(rand(1000, 1100), 4, '0', STR_PAD_LEFT);
                $suryo = rand(1, 10);
                $tanka = rand(1000, 10000);
                
                $meisais[] = [
                    'sequence_bango' => $dempyo->sequence_bango,
                    'unei_hojin_code' => $dempyo->unei_hojin_code,
                    'dempyo_bango' => $dempyo->dempyo_bango,
                    'kyoten_code' => $dempyo->tenpo_code,
                    'dempyo_kubun' => $dempyo->dempyo_kubun,
                    'nyuka_ymd' => $dempyo->nyuka_ymd,
                    'shukka_ymd' => $dempyo->shukka_ymd,
                    'shiiresaki_code' => $dempyo->shiiresaki_code,
                    'nohinsho_bango' => $dempyo->nohinsho_bango,
                    'akakuro_kubun' => $dempyo->akakuro_kubun,
                    'gyo_bango' => $i,
                    'shohin_code' => $shohinCode,
                    'kotai_shikibetsu' => 'ID' . str_pad($i, 28, '0', STR_PAD_LEFT),
                    'suryo' => $suryo,
                    'shiire_tanka' => $tanka,
                    'kingaku' => $suryo * $tanka,
                    'kazei_kubun' => 1, // 1: 課税
                    'zeiritsu' => 10, // 10%
                    'jigyosha_code' => '01',
                    'meisai_biko' => '明細' . $i,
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
        foreach (array_chunk($meisais, 20) as $chunk) {
            DB::table('t_shiire_meisai')->insert($chunk);
        }
    }
} 