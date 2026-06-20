<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('document_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');          // attestation_inscription, releve_notes, etc.
            $table->string('purpose')->nullable();     // reason for the request
            $table->string('delivery_mode')->default('pickup'); // pickup | email | post
            $table->integer('copies')->default(1);
            $table->string('status')->default('pending'); // pending | processing | ready | delivered
            $table->text('admin_notes')->nullable();
            $table->timestamp('ready_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_requests');
    }
};