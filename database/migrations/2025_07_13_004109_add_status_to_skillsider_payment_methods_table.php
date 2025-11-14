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
    public function up(): void
    {
        Schema::table('skillsider_payment_methods', function (Blueprint $table) {
            $table->enum('status', ['active', 'old'])->default('active');
        });
    }

    public function down(): void
    {
        Schema::table('skillsider_payment_methods', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
