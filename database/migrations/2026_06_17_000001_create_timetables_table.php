<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();
            $table->string('class_name');           // e.g. "1ère Bac - Groupe A"
            $table->string('academic_year');        // e.g. "2026/2027"
            $table->string('day_of_week');          // Lundi … Samedi
            $table->time('start_time');
            $table->time('end_time');
            $table->string('subject');
            $table->string('teacher_name')->nullable();
            $table->string('room')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};
