<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kyc_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('id_card_name');
            $table->string('id_card_number');
            $table->date('dob');
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('city');
            $table->string('pin_code');
            $table->string('state');
            $table->text('address');

            $table->string('id_card_front')->nullable();
            $table->string('id_card_back')->nullable();

            $table->enum('status', ['pending', 'active', 'suspended'])->default('pending');
            $table->text('note')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kyc_verifications');
    }
};
