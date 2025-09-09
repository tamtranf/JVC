<?php

namespace Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('m_tanto', function (Blueprint $table) {
      $table->string('user_id', 8)->primary();
      $table->string('unei_hojin_cd', 2)->index();
      $table->string('kyoten_cd', 30)->index();
      $table->string('tantosha_sei', 30);
      $table->string('tantosha_mei', 8);
      $table->string('kengen_cd', 2);
      $table->string('password', 60);
      $table->date('password_settei_ymd');

      // Registration info
      $table->integer('toroku_ymd');  // YYYYMMDD
      $table->integer('toroku_hms');   // HHMMSS
      $table->string('toroku_user_id', 20);

      // Update info
      $table->integer('koshin_ymd');   // YYYYMMDD
      $table->integer('koshin_hms');    // HHMMSS
      $table->string('koshin_user_id', 20);

      // Deletion info
      $table->integer('sakujo_ymd')->nullable();   // YYYYMMDD
      $table->integer('sakujo_hms')->nullable();    // HHMMSS
      $table->string('sakujo_user_id', 20)->nullable();
      $table->tinyInteger('sakujo_flag')->default(0);  // 0: not deleted, 1: deleted

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('m_tanto');
  }
};
