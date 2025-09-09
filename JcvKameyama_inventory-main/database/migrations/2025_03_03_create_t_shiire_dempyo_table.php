<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('t_shiire_dempyo', function (Blueprint $table) {
            $table->string('sequence_bango', 20)->comment('シーケンス番号');
            $table->string('unei_hojin_code', 6)->comment('運営法人コード');
            $table->string('dempyo_bango', 20)->nullable()->comment('伝票番号');
            $table->string('tenpo_code', 8)->nullable()->comment('店舗コード');
            $table->integer('dempyo_kubun')->nullable()->comment('伝票区分');
            $table->integer('nyuka_ymd')->nullable()->comment('入荷日付');
            $table->integer('shukka_ymd')->nullable()->comment('出荷日付');
            $table->string('shiiresaki_code', 6)->nullable()->comment('仕入先コード');
            $table->string('nohinsho_bango', 20)->nullable()->comment('納品書番号');
            $table->integer('akakuro_kubun')->nullable()->comment('赤黒区分');
            $table->string('tantosha_code', 8)->nullable()->comment('担当者コード');
            $table->string('tantosha_mei', 8)->nullable()->comment('担当者名');
            $table->integer('suryo_gokei')->nullable()->comment('数量合計');
            $table->integer('kingaku_gokei')->nullable()->comment('金額合計');
            $table->integer('shohizei_kingaku')->nullable()->comment('消費税金額');
            $table->integer('zeikomi_kingaku_gokei')->nullable()->comment('税込金額合計');
            $table->string('moto_kosya_dempyo_bango', 20)->nullable()->comment('元伝票番号');
            $table->integer('dempyo_status')->nullable()->comment('伝票ステータス');
            $table->integer('shire_syori')->nullable()->comment('仕入処理方法');
            $table->string('biko', 255)->nullable()->comment('備考');
            $table->integer('toroku_ymd')->nullable()->comment('登録日');
            $table->integer('toroku_hms')->nullable()->comment('登録時間');
            $table->string('toroku_user_id', 20)->nullable()->comment('登録ユーザーID');
            $table->integer('koshin_ymd')->nullable()->comment('更新日');
            $table->integer('koshin_hms')->nullable()->comment('更新時間');
            $table->string('koshin_user_id', 20)->nullable()->comment('更新ユーザーID');
            $table->integer('sakujo_ymd')->nullable()->comment('削除日');
            $table->integer('sakujo_hms')->nullable()->comment('削除時間');
            $table->string('sakujo_user_id', 20)->nullable()->comment('削除ユーザーID');
            $table->integer('sakujo_flag')->nullable()->comment('削除フラグ');

            // 複合主キーの設定
            $table->primary(['sequence_bango', 'unei_hojin_code']);

            // 外部キー制約
            $table->foreign('unei_hojin_code')
                  ->references('unei_hojin_code')
                  ->on('m_unei_houjin')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');
        });

        // テーブルのコメントを追加
        DB::statement("ALTER TABLE `t_shiire_dempyo` comment '仕入伝票データ'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_shiire_dempyo');
    }
}; 