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
        Schema::create('solicitations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->comment('ユーザーID');
            $table->unsignedBigInteger('post_id')->comment('投稿ID');
            $table->text('content')->comment('内容');
            $table->string('tel', 20)->comment('電話番号');
            $table->string('email', 100)->nullable()->comment('メールアドレス');
            $table->date('deadline')->nullable()->comment('希望納期');
            $table->tinyInteger('approval_flg')->default(0)->comment('0:承認待ち 1:拒否 2:承認');
            $table->tinyInteger('status')->default(0)->comment('0:掲載中 1:進行中 2:完了 3:キャンセル');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitations');
    }
};
