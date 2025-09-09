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
        Schema::create('m_unei_houjin', function (Blueprint $table) {
            $table->string('unei_hojin_code', 6)->primary()->comment('運営法人コード');
            $table->string('hojin_mei', 40)->nullable()->comment('法人名');
            $table->string('hojin_ryakusho')->nullable()->comment('法人略称');
            $table->string('hojin_kana_mei')->nullable()->comment('法人カナ名');
            $table->string('keiyaku_id', 20)->nullable()->comment('契約ID');
            $table->integer('donyu_kaishi_ymd')->nullable()->comment('導入開始日');
            $table->integer('tekiyo_kaishi_ymd')->nullable()->comment('運用開始日');
            $table->string('oya_unei_hojin_code', 6)->nullable()->comment('上位運営法人コード');
            $table->integer('keiyaku_keitai')->nullable()->comment('契約形態');
            $table->string('system_kannrisha')->nullable()->comment('システム管理者');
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
        });

        // テーブルのコメントを追加
        DB::statement("ALTER TABLE `m_unei_houjin` comment '運営法人マスタ'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_unei_houjin');
    }
}; 