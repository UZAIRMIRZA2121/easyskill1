<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('affiliate_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('affiliate_modules')->onDelete('cascade');
            $table->string('title');
            $table->string('url');
            $table->integer('duration')->nullable(); // seconds
            $table->integer('order')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('affiliate_videos');
    }
};
