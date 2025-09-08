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
       Schema::create('user_profiles', function (Blueprint $table) {
    $table->id();
    $table->string('full_name')->nullable();
    $table->string('father_name')->nullable();
    $table->string('mother_name')->nullable();
    $table->date('date_of_birth')->nullable();
    $table->string('gender', 20)->nullable(); 
    $table->string('blood_group', 20)->nullable(); 
    $table->string('religion', 100)->nullable();
    $table->string('marital_status', 20)->nullable(); // instead of enum
    $table->text('bio')->nullable();
    $table->string('profile_image')->nullable();

    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->timestamps();
});
    }

    /**
     * 

     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
