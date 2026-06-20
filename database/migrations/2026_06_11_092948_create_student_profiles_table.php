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
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('first_name_ar')->nullable();
            $table->string('last_name_ar')->nullable();
            $table->string('cin')->nullable();
            $table->string('massar_code');
            $table->date('birth_date');
            $table->string('birth_place');
            $table->string('phone');
            $table->string('address');
            $table->string('city');
            $table->string('guardian_name');
            $table->string('guardian_cin');
            $table->string('guardian_phone');
            $table->string('guardian_relation');
            $table->string('previous_school');
            $table->integer('bac_year');
            $table->decimal('bac_grade', 4, 2);
            $table->string('chosen_track');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
    }
};
