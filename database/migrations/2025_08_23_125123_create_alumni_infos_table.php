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
        Schema::create('alumni_infos', function (Blueprint $table) {
            $table->id();
            $table->string('batch');
            $table->string('ssc_roll')->nullable();
            $table->string('ssc_reg')->nullable();
            $table->year('passing_year')->nullable();
            $table->string('nid_birth')->unique();
            $table->string('member_id')->unique()->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_infos');
    }
};
