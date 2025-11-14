<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('affiliate_test_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');     // جس user نے attempt کیا
            $table->unsignedBigInteger('module_id');   // کس module کا test تھا
            $table->integer('total_questions');        // کل سوالات
            $table->integer('correct_answers');        // صحیح جواب
            $table->decimal('score', 5, 2);            // percentage
            $table->enum('status', ['Pass', 'Fail']);  // result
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
        Schema::dropIfExists('affiliate_test_reports');
    }
};
