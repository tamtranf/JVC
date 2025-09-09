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
        Schema::create('m_kyoten_tempo', function (Blueprint $table) {
            $table->string('unei_hojin_code', 6)->comment('運営法人コード');
            $table->string('tenpo_code', 8)->comment('店舗コード');
            $table->string('tenpo_meisho', 40)->nullable()->comment('店舗名称');
            $table->integer('yubin_bango')->nullable()->comment('郵便番号');
            $table->string('tempo_juusho_1', 50)->nullable()->comment('拠点住所1');
            $table->string('tempo_juusho_2', 50)->nullable()->comment('拠点住所2');
            $table->integer('tenpo_kubun')->nullable()->comment('店舗区分');
            $table->integer('tempo_group_id')->nullable()->comment('グループID');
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
            $table->primary(['unei_hojin_code', 'tenpo_code']);

            // 外部キー制約
            $table->foreign('unei_hojin_code')
                  ->references('unei_hojin_code')
                  ->on('m_unei_houjin')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');
        });

        // テーブルのコメントを追加
        DB::statement("ALTER TABLE `m_kyoten_tempo` comment '拠点・店舗マスタ'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_kyoten_tempo');
    }
}; 