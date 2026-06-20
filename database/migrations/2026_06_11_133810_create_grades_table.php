<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('semestre');          // S1-2024, S2-2024 …
            $table->integer('annee');            // 2024
            $table->integer('numero_module');    // 1, 2 …  (# = semestre header)
            $table->string('element_pedagogique');
            $table->decimal('note_ss1', 5, 3)->nullable();
            $table->decimal('note_ss2', 5, 3)->nullable();
            $table->string('resultat')->nullable(); // VAR, MV, AC, V, NV …
            $table->decimal('note_finale', 5, 3)->nullable();
            $table->decimal('pts_jury', 5, 2)->nullable();
            $table->boolean('is_header')->default(false); // true = semestre summary row
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};