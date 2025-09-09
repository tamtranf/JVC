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
        Schema::create('t_shiire_meisai', function (Blueprint $table) {
            $table->string('sequence_bango', 20)->comment('シーケンス番号');
            $table->string('unei_hojin_code', 6)->comment('運営法人コード');
            $table->integer('gyo_bango')->comment('行番号');
            $table->string('dempyo_bango', 20)->nullable()->comment('伝票番号');
            $table->string('kyoten_code', 8)->nullable()->comment('拠点コード');
            $table->integer('dempyo_kubun')->nullable()->comment('伝票区分');
            $table->integer('nyuka_ymd')->nullable()->comment('入荷日付');
            $table->integer('shukka_ymd')->nullable()->comment('出荷日付');
            $table->string('shiiresaki_code', 6)->nullable()->comment('仕入先コード');
            $table->string('nohinsho_bango', 20)->nullable()->comment('納品書番号');
            $table->integer('akakuro_kubun')->nullable()->comment('赤黒区分');
            $table->string('shohin_code', 20)->nullable()->comment('商品コード');
            $table->string('kotai_shikibetsu', 30)->nullable()->comment('個体識別番号');
            $table->integer('suryo')->nullable()->comment('数量');
            $table->integer('shiire_tanka')->nullable()->comment('仕入単価');
            $table->integer('kingaku')->nullable()->comment('金額');
            $table->integer('kazei_kubun')->nullable()->comment('課税区分');
            $table->integer('zeiritsu')->nullable()->comment('税率');
            $table->string('jigyosha_code', 2)->nullable()->comment('事業者コード');
            $table->string('meisai_biko', 255)->nullable()->comment('明細備考');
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

            // 複合主キーの設定（gyo_bangoを追加）
            $table->primary(['sequence_bango', 'unei_hojin_code', 'gyo_bango']);

            // 外部キー制約
            $table->foreign('unei_hojin_code')
                  ->references('unei_hojin_code')
                  ->on('m_unei_houjin')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');

            // 仕入伝票データとの関連付け
            $table->foreign(['sequence_bango', 'unei_hojin_code'])
                  ->references(['sequence_bango', 'unei_hojin_code'])
                  ->on('t_shiire_dempyo')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');

            // 商品マスタとの関連付け
            $table->foreign(['unei_hojin_code', 'shohin_code'])
                  ->references(['unei_hojin_code', 'shohin_code'])
                  ->on('m_shohin')
                  ->onDelete('restrict')
                  ->onUpdate('restrict');
        });

        // テーブルのコメントを追加
        DB::statement("ALTER TABLE `t_shiire_meisai` comment '仕入明細データ'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_shiire_meisai');
    }
}; 