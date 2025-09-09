<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MShiiresakiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $today = (int)$now->format('Ymd');
        $time = (int)$now->format('His');

        $shiiresaki = [
            [
                'unei_hojin_code' => '000001',
                'shiiresaki_code' => '1',
                'shiiresaki_meisho' => '株式会社テレマスモバイル',
                'hyoji_ryakusho' => 'テレマス'
            ],
            [
                'unei_hojin_code' => '000001',
                'shiiresaki_code' => '2',
                'shiiresaki_meisho' => '株式会社携帯ショップ',
                'hyoji_ryakusho' => '携帯屋'
            ],
            [
                'unei_hojin_code' => '000001',
                'shiiresaki_code' => '3',
                'shiiresaki_meisho' => 'スマートフォン販売株式会社',
                'hyoji_ryakusho' => 'スマ販'
            ],
            [
                'unei_hojin_code' => '000001',
                'shiiresaki_code' => '4',
                'shiiresaki_meisho' => '通信機器販売株式会社',
                'hyoji_ryakusho' => '通信機器'
            ],
            [
                'unei_hojin_code' => '000001',
                'shiiresaki_code' => '5',
                'shiiresaki_meisho' => 'モバイルアクセサリー株式会社',
                'hyoji_ryakusho' => 'モバアク'
            ],
            [
                'unei_hojin_code' => '000002',
                'shiiresaki_code' => '1',
                'shiiresaki_meisho' => '株式会社スマートライフ',
                'hyoji_ryakusho' => 'スマライフ'
            ],
            [
                'unei_hojin_code' => '000002',
                'shiiresaki_code' => '2',
                'shiiresaki_meisho' => 'デジタルデバイス株式会社',
                'hyoji_ryakusho' => 'デジデバ'
            ]
        ];

        foreach ($shiiresaki as $data) {
            DB::table('m_shiiresaki')->insert([
                'unei_hojin_code' => $data['unei_hojin_code'],
                'shiiresaki_code' => $data['shiiresaki_code'],
                'shiiresaki_meisho' => $data['shiiresaki_meisho'],
                'hyoji_ryakusho' => $data['hyoji_ryakusho'],
                'toroku_ymd' => $today,
                'toroku_hms' => $time,
                'toroku_user_id' => 'SYSTEM',
                'koshin_ymd' => $today,
                'koshin_hms' => $time,
                'koshin_user_id' => 'SYSTEM',
                'sakujo_flag' => 0
            ]);
        }
    }
} 