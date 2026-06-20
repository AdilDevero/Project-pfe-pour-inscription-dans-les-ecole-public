<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // student
            $table->string('class_name');       // e.g. "1ère Bac - Groupe A"
            $table->string('academic_year');    // e.g. "2026/2027"
            $table->string('track')->nullable();
            $table->string('room')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'academic_year']); // one class per student per year
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_assignments');
    }
};
