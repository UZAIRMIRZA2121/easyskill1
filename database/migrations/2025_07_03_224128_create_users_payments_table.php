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
        Schema::create('users_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('current_package_id')->nullable();
            $table->unsignedBigInteger('new_package_id')->nullable();
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->boolean('is_update')->default(false);
            $table->unsignedBigInteger('coupub_id')->nullable(); // typo fixed to 'coupon_id' below
            $table->text('note')->nullable();
            $table->timestamps();

            // Foreign keys (optional, if you have related tables)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            // You can add other foreign keys as needed
        });
    }

    public function down()
    {
        Schema::dropIfExists('users_payments');
    }
};
