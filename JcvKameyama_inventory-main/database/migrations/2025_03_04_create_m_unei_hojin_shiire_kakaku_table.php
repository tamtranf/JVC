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
        Schema::create('m_unei_hojin_shiire_kakaku', function (Blueprint $table) {
            $table->string('unei_hojin_code', 6)->comment('運営法人コード');
            $table->string('shiiresaki_code', 6)->comment('仕入先コード');
            $table->string('shohin_code', 20)->comment('商品コード');
            $table->integer('yuko_kaishi_ymd')->comment('有効開始日');
            $table->integer('shiire_kakaku')->nullable()->comment('仕入価格');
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
            $table->primary(['unei_hojin_code', 'shiiresaki_code', 'shohin_code', 'yuko_kaishi_ymd']);

            // 外部キー制約
            $table->foreign('unei_hojin_code')
                  ->references('unei_hojin_code')
                  ->on('m_unei_houjin')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');

            $table->foreign(['unei_hojin_code', 'shohin_code'])
                  ->references(['unei_hojin_code', 'shohin_code'])
                  ->on('m_shohin')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');
        });

        // テーブルのコメントを追加
        DB::statement("ALTER TABLE `m_unei_hojin_shiire_kakaku` comment '運営法人仕入価格マスタ'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_unei_hojin_shiire_kakaku');
    }
}; 