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
        Schema::create('posts', function (Blueprint $table) {
             $table->id();
            $table->unsignedBigInteger('user_id')->comment('ユーザーID');
            $table->string('title', 100)->comment('タイトル');
            $table->integer('amount')->nullable()->comment('金額');
            $table->text('contents')->comment('内容');
            $table->string('image')->nullable()->comment('画像');
            $table->text('feeling')->comment('想い');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
