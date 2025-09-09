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
        Schema::create('m_shohin', function (Blueprint $table) {
            $table->string('unei_hojin_code', 6)->comment('運営法人コード');
            $table->string('shohin_code', 20)->comment('商品コード');
            $table->string('shohin_mei', 100)->nullable()->comment('商品名称');
            $table->string('pos_hyoji_shohin_mei', 40)->nullable()->comment('POS表示商品名');
            $table->string('receipt_hyoji_shohin_mei', 100)->nullable()->comment('レシート表示商品名');
            $table->string('jan_code', 15)->nullable()->comment('JANコード');
            $table->string('kishu_code', 20)->nullable()->comment('機種コード');
            $table->string('daibunrui_code', 3)->nullable()->comment('大分類コード');
            $table->string('chubunrui_code', 6)->nullable()->comment('中分類コード');
            $table->integer('hatsubai_ymd')->nullable()->comment('発売日');
            $table->integer('tekiyo_kaishi_ymd')->nullable()->comment('適用開始日');
            $table->integer('tanmatsu_handan')->nullable()->comment('端末判断');
            $table->integer('yuko_flag')->nullable()->comment('有効フラグ');
            $table->integer('shohizei_kubun')->nullable()->comment('消費税区分');
            $table->integer('keigen_zeiritsu_taiou')->nullable()->comment('軽減税率対応');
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
            $table->primary(['unei_hojin_code', 'shohin_code']);

            // 外部キー制約
            $table->foreign('unei_hojin_code')
                  ->references('unei_hojin_code')
                  ->on('m_unei_houjin')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');
        });

        // テーブルのコメントを追加
        DB::statement("ALTER TABLE `m_shohin` comment '商品マスタ'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_shohin');
    }
}; 