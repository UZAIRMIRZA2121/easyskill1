<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('freelancers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Auth user ID
            $table->string('name'); // Freelancer name
            $table->string('email')->unique();
            $table->string('contact_no');
            $table->string('highest_qualification');
            $table->string('resume_link')->nullable();
            $table->string('project_link')->nullable();
            $table->text('skills');
   
            $table->text('favorite_course');
            $table->text('reason_for_favorite_course');
            $table->text('status')->default('pending'); // Status of the application
            $table->longText('note')->nullable(); // Admin notes
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('freelancers');
    }
};
