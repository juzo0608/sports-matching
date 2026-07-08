【usersテーブル】※既存の書き換え
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();

            $table->string('icon')->nullable()->comment('プロフィール画像');
            $table->tinyInteger('role')->default(0)->comment('0:一般ユーザー 1:管理ユーザー');
            $table->tinyInteger('del_flg')->default(0)->comment('0:有効 1:退会済み');
            $table->tinyInteger('stop_flg')->default(0)->comment('0:利用可能 1:利用停止');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};